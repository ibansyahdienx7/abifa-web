<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\InvalidStateException;

class AuthController extends Controller
{
    public function modalLogin(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'login' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string', 'max:255'],
            'redirect' => ['nullable', 'string', 'max:2048'],
        ]);

        $login = trim((string) $validated['login']);
        $password = (string) $validated['password'];
        $redirect = (string) ($validated['redirect'] ?? url('/'));

        $hasUsername = Schema::hasColumn('users', 'username');
        $hasPzn = Schema::hasColumn('users', 'pzn');
        $hasStatus = Schema::hasColumn('users', 'status');

        $user = User::query()
            ->when($hasUsername, function ($q) use ($login) {
                $q->where(function ($qq) use ($login) {
                    $qq->where('email', $login)->orWhere('username', $login);
                });
            }, function ($q) use ($login) {
                $q->where('email', $login);
            })
            ->first();

        if (! $user) {
            return redirect()->back()->withErrors([
                'login' => 'User not found.',
            ])->withInput($request->except('password'));
        }

        if ($hasStatus) {
            $status = (string) ($user->status ?? '');
            if ($status !== '' && ! in_array(strtolower($status), ['1', 'true', 'active', 'yes'], true)) {
                return redirect()->back()->withErrors([
                    'login' => 'Account is inactive.',
                ])->withInput($request->except('password'));
            }
        }

        $hashCandidates = [];
        if (! empty($user->password)) {
            $hashCandidates[] = (string) $user->password;
        }
        if ($hasPzn && ! empty($user->pzn)) {
            $hashCandidates[] = (string) $user->pzn;
        }
        $validPassword = false;
        foreach ($hashCandidates as $hash) {
            if (Hash::check($password, $hash)) {
                $validPassword = true;
                break;
            }
        }

        if (! $validPassword) {
            return redirect()->back()->withErrors([
                'login' => 'Invalid credentials.',
            ])->withInput($request->except('password'));
        }

        // Update login tracking if columns exist
        $updateData = [];
        if (Schema::hasColumn('users', 'login_at')) {
            $updateData['login_at'] = now();
        }
        if (Schema::hasColumn('users', 'is_login')) {
            $updateData['is_login'] = 1;
        }
        if (Schema::hasColumn('users', 'last_login_at')) {
            $updateData['last_login_at'] = now();
        }
        if (Schema::hasColumn('users', 'last_login_ip')) {
            $updateData['last_login_ip'] = $request->ip();
        }

        if (!empty($updateData)) {
            $user->update($updateData);
        }

        Auth::login($user, true);

        return redirect()->to($redirect)->with('success', 'Welcome back, ' . $user->name . '!');
    }

    public function googleRedirect(Request $request): RedirectResponse
    {
        $redirect = (string) $request->query('redirect', url('/'));

        // Store redirect URL in session for callback
        $request->session()->put('auth.google.redirect', $redirect);

        if (! config('services.google.client_id') || ! config('services.google.client_secret')) {
            return redirect()->to($redirect)->withErrors(['login' => 'Google login is not configured.']);
        }

        return Socialite::driver('google')->redirect();
    }

    public function googleCallback(Request $request): RedirectResponse
    {
        // Get redirect URL from session or use default
        $redirect = (string) $request->session()->get('auth.google.redirect', url('/'));

        // Clear redirect from session to prevent reuse
        $request->session()->forget('auth.google.redirect');

        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (InvalidStateException $e) {
            Log::error('Google login InvalidStateException', [
                'message' => $e->getMessage(),
                'redirect' => $redirect
            ]);
            return redirect()->to($redirect)->withErrors(['login' => 'Google login session expired. Please try again.']);
        } catch (\Exception $e) {
            Log::error('Google login error', [
                'message' => $e->getMessage(),
                'exception' => $e,
                'redirect' => $redirect
            ]);

            if (strpos($e->getMessage(), 'Invalid state') !== false) {
                return redirect()->to($redirect)->withErrors(['login' => 'Google login session expired. Please try again.']);
            } elseif (strpos($e->getMessage(), 'client') !== false) {
                return redirect()->to($redirect)->withErrors(['login' => 'Google login configuration error. Please contact admin.']);
            } else {
                return redirect()->to($redirect)->withErrors(['login' => 'Google login failed: ' . $e->getMessage()]);
            }
        }

        $email = (string) ($googleUser->getEmail() ?? '');
        if ($email === '') {
            return redirect()->to($redirect)->withErrors(['login' => 'Google account has no email.']);
        }

        // Check if user exists in database (must be pre-registered)
        $finduser = User::query()->where('email', $email)->first();
        if (! $finduser) {
            return redirect()->to($redirect)->withErrors(['login' => 'Access denied. Your account is not registered.']);
        }

        // Update profile image if empty
        $current_photo = $finduser->profile_image;
        if (empty($current_photo) && !empty($googleUser->getAvatar())) {
            $finduser->update([
                'profile_image' => $googleUser->getAvatar(),
                'updated_at' => now(),
                'login_at' => now(),
                'is_login' => 1,
            ]);
        }

        // Format name based on username
        if ($finduser->username == 'superadmin') {
            $gantiNama = 'SUPER ADMIN';
            $slug = Str::lower(str_replace(' ', '-', $gantiNama));
        } else {
            $gantiNama = Str::upper($googleUser->getName());
            $slug = Str::lower(str_replace(' ', '-', $gantiNama));
        }

        // Update user profile
        $finduser->update([
            'name' => $gantiNama,
            'slug' => $slug,
            'profile_image' => $googleUser->getAvatar(),
        ]);

        // Always require OTP verification for Google login
        // Generate OTP and send verification
        date_default_timezone_set('Asia/Jakarta');

        $hour = now()->format('G');
        if ($hour >= 0 && $hour <= 11) {
            $greet = 'Selamat Pagi';
        } elseif ($hour >= 12 && $hour <= 14) {
            $greet = 'Selamat Siang';
        } elseif ($hour >= 15 && $hour <= 18) {
            $greet = 'Selamat Sore';
        } else {
            $greet = 'Selamat Malam';
        }

        $ip_address = $request->ip();
        $kodeOtp = (string) $this->randomNumber();
        $token = Str::random(60);
        $expiredAt = now()->addMinutes(1);

        // Clear any existing OTP session to prevent conflicts
        $request->session()->forget(['google_user_data', 'otp_token', 'otp_code', 'otp_expires']);

        // Store user data in session for OTP verification
        $request->session()->put([
            'google_user_data' => [
                'email' => $email,
                'name' => $gantiNama,
                'avatar' => $googleUser->getAvatar(),
                'redirect' => $redirect
            ],
            'otp_token' => $token,
            'otp_code' => $kodeOtp,
            'otp_expires' => $expiredAt
        ]);

        // Send OTP email
        try {
            Mail::send([], [], function ($message) use ($finduser, $kodeOtp, $greet, $ip_address) {
                $message->to($finduser->email)
                    ->subject($kodeOtp . ' | Verifikasi Akun')
                    ->html("
                        <h2>Verifikasi Akun " . Str::upper($finduser->name) . "</h2>
                        <p>{$greet},</p>
                        <p>Berikut adalah kode verifikasi Anda:</p>
                        <h3 style='font-size: 24px; color: #2596be; background: #f0f8ff; padding: 10px; text-align: center; border-radius: 5px;'>{$kodeOtp}</h3>
                        <p>Kode ini berlaku selama 1 menit.</p>
                        <p>IP Address: {$ip_address}</p>
                        <p>ABIFA Teknik Indonesia</p>
                    ");
            });

            Log::info('OTP email sent successfully', [
                'email' => $finduser->email,
                'token' => $token,
                'expires_at' => $expiredAt
            ]);

            // Redirect to OTP verification page
            return redirect()->route('otp.verification', ['token' => $token])
                ->with('info', 'Masukkan Kode Verif Yang Telah Dikirimkan Melalui Inbox/Spam Email Anda ' . substr($finduser->email, 0, 6) . '*****' . substr($finduser->email, 9));

        } catch (\Exception $e) {
            Log::error('Failed to send OTP email: ' . $e->getMessage(), [
                'email' => $finduser->email,
                'exception' => $e
            ]);

            // Clear session on error
            $request->session()->forget(['google_user_data', 'otp_token', 'otp_code', 'otp_expires']);

            return redirect()->to($redirect)->withErrors(['login' => 'Gagal mengirim kode verifikasi. Silakan coba lagi.']);
        }
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->back()->with('success', 'You have been logged out successfully.');
    }

    /**
     * Generate random 6-digit number for OTP
     */
    public function randomNumber(): string
    {
        return str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
    }

    /**
     * Show OTP verification page
     */
    public function otpVerification(string $token): View|RedirectResponse
    {
        // Validate token
        if (session('otp_token') !== $token || !session('otp_expires') || now()->isAfter(session('otp_expires'))) {
            return redirect()->route('home')->withErrors(['login' => 'Token tidak valid atau kadaluarsa.']);
        }

        return view('auth.otp-verification', [
            'token' => $token,
            'email' => session('google_user_data.email') ?? '',
            'expires_at' => session('otp_expires')
        ]);
    }

    /**
     * Verify OTP and complete login
     */
    public function verifyOtp(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'otp_code' => ['required', 'string', 'size:6'],
            'token' => ['required', 'string']
        ]);

        // Validate OTP
        if ($validated['otp_code'] !== session('otp_code')) {
            return back()->withErrors(['otp_code' => 'Kode OTP tidak salah.']);
        }

        // Check expiration
        if (!session('otp_expires') || now()->isAfter(session('otp_expires'))) {
            return back()->withErrors(['otp_code' => 'Kode OTP sudah kadaluarsa.']);
        }

        // Get user data from session
        $userData = session('google_user_data');
        if (!$userData) {
            return redirect()->route('home')->withErrors(['login' => 'Sesi login tidak valid.']);
        }

        // Find user and complete login
        $user = User::where('email', $userData['email'])->first();
        if (!$user) {
            return redirect()->route('home')->withErrors(['login' => 'User tidak ditemukan.']);
        }

        // Update login tracking
        $updateData = [];
        if (Schema::hasColumn('users', 'login_at')) {
            $updateData['login_at'] = now();
        }
        if (Schema::hasColumn('users', 'is_login')) {
            $updateData['is_login'] = 1;
        }
        if (Schema::hasColumn('users', 'last_login_at')) {
            $updateData['last_login_at'] = now();
        }
        if (Schema::hasColumn('users', 'last_login_ip')) {
            $updateData['last_login_ip'] = $request->ip();
        }

        if (!empty($updateData)) {
            $user->update($updateData);
        }

        // Clear OTP session
        session()->forget(['otp_token', 'otp_code', 'otp_expires', 'google_user_data']);

        // Login user
        Auth::login($user, true);

        $redirect = $userData['redirect'] ?? url('/');

        return redirect()->to($redirect)->with('success', 'Selamat Datang Kembali - ' . $user->name);
    }
}
