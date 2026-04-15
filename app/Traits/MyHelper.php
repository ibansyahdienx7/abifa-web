<?php

namespace App\Traits;

use App\Models\Api\SmMTran;
use Illuminate\Support\Facades\Log;
use App\Jobs\ProcessNotificationJob;
use App\Jobs\ProcessPDAMUserDataJob;
use Illuminate\Support\Facades\Http;
use App\Models\Api\MasterBranch;
use App\Models\User;
use DateTime;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Intervention\Image\Laravel\Facades\Image as ImgCompress;
use Stichoza\GoogleTranslate\GoogleTranslate;
use Kreait\Firebase\Factory;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use App\TokenAbility;
use App\Models\Api\SmMNotification;

use Kreait\Firebase\Contract\Messaging;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;
use Kreait\Firebase\Exception\MessagingException;
use Kreait\Firebase\Exception\Messaging\NotFound;
use Kreait\Firebase\Exception\Messaging\InvalidMessage;
use Kreait\Firebase\Exception\Messaging\ServerUnavailable;
use Kreait\Firebase\Exception\Messaging\ServerError;

use GuzzleHttp\Client;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Exception\RequestException;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

use App\Models\Api\SmSPrefrensi as SmSPreferensi;
use App\Models\Api\LsMDocument;

trait MyHelper
{

    // Transaction Index - Mengambil dari table sm_m_tran
    // Cache untuk menyimpan hasil query dari sm_m_tran
    protected static $tranIndexCache = [];

    /**
     * Create a standardized API response.
     *
     * @param bool $status
     * @param int $code
     * @param string $message
     * @param mixed $data
     * @param array $extra
     * @return \Illuminate\Http\JsonResponse
     */
    /**
     * Create a standardized API response.
     *
     * @param bool $status
     * @param int $code
     * @param string $message
     * @param mixed $data
     * @param array $extra
     * @return \Illuminate\Http\JsonResponse
     */
    public function createApiResponse($status, $code, $message, $data = null, $extra = [])
    {
        $response = [
            'status' => $status,
            'code' => $code,
            'message' => $message,
            'messages' => $extra['messages'] ?? [$message],
            'error_detail' => $extra['errors'] ?? $extra['error_detail'] ?? null,
            'data' => $data,
        ];

        return response()->json($response, $code);
    }

    /**
     * Get transaction index from sm_m_tran table by transaction name
     *
     * @param string $tranName Transaction name (e.g., 'DEPARTMENT', 'EQUIPMENT')
     * @return int|null Transaction index (tranidx) or null if not found
     */
    protected static function getTranIndex($tranName)
    {
        // Check cache first
        if (isset(static::$tranIndexCache[$tranName])) {
            return static::$tranIndexCache[$tranName];
        }

        // Query from sm_m_tran table - cari exact match terlebih dahulu
        $tran = SmMTran::where('tranname', $tranName)->first();

        // Jika tidak ditemukan, cari dengan LIKE
        if (!$tran) {
            $tran = SmMTran::where('tranname', 'LIKE', '%' . $tranName . '%')->first();
        }

        if ($tran) {
            // Convert tranidx (varchar) to int untuk kompatibilitas
            $tranidx = (int) $tran->tranidx;
            static::$tranIndexCache[$tranName] = $tranidx;
            return $tranidx;
        }

        return null;
    }

    /**
     * Kirim notifikasi ketika ada ticketing baru masuk.
     *
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Api\MasterTicketing $ticketing
     * @return void
     */
    public function sendTicketingNotification($request, $ticketing)
    {
        try {
            $tranidx = $ticketing->tranidx ?? 'TICKETING';
            $refnumber = $ticketing->number_master_ticketing;
            $title = 'Ticketing Baru #' . $refnumber;
            $message = $ticketing->subject ?? 'Ticketing baru telah dibuat';
            $type = 'ticketing';

            // Ambil approver dari users + role_user (role dengan canapprove untuk TICKETING)
            $approverRolecodes = DB::table('role_user')
                ->where('tranidx', $tranidx)
                ->where('canapprove', true)
                ->pluck('rolecode')
                ->unique();

            $approvers = User::whereIn('rolecode', $approverRolecodes)
                ->where('branchcode', $ticketing->branchcode)
                ->where('status', 'true')
                ->pluck('username')
                ->unique();

            $sender = $request && $request->user()
                ? ($request->user()->username ?? 'System')
                : ($ticketing->usercreated ?? 'System');

            if ($approvers->isNotEmpty()) {
                foreach ($approvers as $receiver) {
                    SmMNotification::create([
                        'receiverusername' => $receiver,
                        'senderusername' => $sender,
                        'apps' => 'web',
                        'tranidx' => $tranidx,
                        'refnumber' => $refnumber,
                        'type' => $type,
                        'title' => $title,
                        'message' => $message,
                        'isread' => false,
                        'createdat' => now(),
                        'branchcode' => $ticketing->branchcode,
                    ]);
                }
                Log::info('Ticketing notification sent to approvers', ['refnumber' => $refnumber]);
            } else {
                Log::info('No approvers for TICKETING - notification skipped', ['branchcode' => $ticketing->branchcode]);
            }
        } catch (\Exception $e) {
            Log::error('Failed to send ticketing notification: ' . $e->getMessage());
        }
    }

    protected $messaging;
    protected static $firebaseInitialized = false;
    protected static $firebaseInitializationInProgress = false;
    protected static $firebaseMessagingInstance = null; // Static instance to share across all trait instances

    public function __construct()
    {

    }



    // ==========================================
    // ENCRYPTION & SECURITY METHODS
    // ==========================================

    /**
     * Encrypt or decrypt string using AES-256-CBC
     */
    public function encrypt_decrypt($action, $string)
    {
        $timestamp = (int)round(microtime(true) * 1000000);
        $encrypt_method = "AES-256-CBC";
        $secret_key = "899669c2f645e43c0f4ff732b265fe38";
        $secret_iv = $timestamp;

        if ($action == 'encrypt') {
            return openssl_encrypt($string, $encrypt_method, $secret_key, 0, (int)$secret_iv);
        } elseif ($action == 'decrypt') {
            return openssl_decrypt(base64_decode($string), $encrypt_method, $secret_key, 0, $secret_iv);
        }

        return false;
    }

    /**
     * Encrypt PIN using AES-256-CBC
     */
    public function encryptPin($data)
    {
        $key = 'qkwjdiw239&&jdafweihbrhnan&^%$ggdnawhd4njshjwuuO';
        $encryption_key = base64_decode($key);
        $iv = openssl_random_pseudo_bytes(openssl_cipher_iv_length('aes-256-cbc'));
        $encrypted = openssl_encrypt($data, 'aes-256-cbc', $encryption_key, 0, $iv);
        return base64_encode($encrypted . '::' . $iv);
    }

    /**
     * Decrypt PIN using AES-256-CBC
     */
    public function decryptPin($data)
    {
        $key = 'qkwjdiw239&&jdafweihbrhnan&^%$ggdnawhd4njshjwuuO';
        $encryption_key = base64_decode($key);
        list($encrypted_data, $iv) = array_pad(explode('::', base64_decode($data), 2), 2, null);
        return openssl_decrypt($encrypted_data, 'aes-256-cbc', $encryption_key, 0, $iv);
    }

    public function decryptPinPDAM($data)
    {
        $key = 'qkwjdiw239&&jdafweihbrhnan&^%$ggdnawhd4njshjwuuO';
        $encryption_key = base64_decode($key);
        list($encrypted_data, $iv) = array_pad(explode('::', base64_decode($data), 2), 2, null);
        return openssl_decrypt($encrypted_data, 'aes-256-cbc', $encryption_key, 0, $iv);
    }

    // ==========================================
    // URL & CONFIGURATION METHODS
    // ==========================================

    /**
     * Get application URL
     */
    public function url_app()
    {
        return "http://127.0.0.1:8000";
    }

    /**
     * Get API URL from environment
     */
    public function url_api()
    {
        return env('API_URL');
    }

    /**
     * Get base URL
     */
    public function base_url()
    {
        return url('');
    }

    /**
     * Get full URL for uploaded file with v1 prefix
     * Example: assets/upload/document_file/filename.jpg -> https://domain.com/v1/file/assets/upload/document_file/filename.jpg
     */
    public function getFileUrl(string $path): string
    {
        $path = ltrim(str_replace('\\', '/', $path), '/');
        return url('v1/file/' . $path);
    }

    // ==========================================
    // RANDOM GENERATION METHODS
    // ==========================================

    /**
     * Generate random OTP number
     */
    public function randomNumberOTP()
    {
        return $this->generateRandomString('0123456789', 6);
    }

    public function randomNumberCodes()
    {
        return $this->generateRandomString('0123456789', 4);
    }

    /**
     * Generate random 4-digit code for email subjects
     */
    public function randomEmailSubjectCode(): string
    {
        return (string) random_int(1000, 9999);
    }

    /**
     * Generate random number
     */
    public function randomNumber()
    {
        return $this->generateRandomString('0123456789', 5);
    }

    /**
     * Generate random ticket
     */
    public function randomTicket()
    {
        return $this->generateRandomString('ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789', 8);
    }

    /**
     * Generate random string helper
     */
    private function generateRandomString($chars, $length)
    {
        $result = '';
        $charLength = strlen($chars);
        for ($i = 0; $i < $length; $i++) {
            $result .= $chars[mt_rand(0, $charLength - 1)];
        }
        return $result;
    }

    // ==========================================
    // FORMATTING & UTILITY METHODS
    // ==========================================

    /**
     * Format number to Rupiah currency
     */
    public function rupiah($angka)
    {
        return "Rp " . number_format($angka, 2, ',', '.');
    }

    /**
     * Format number with Indonesian abbreviations
     */
    public function singkat_angka($n, $presisi = 1)
    {
        $simbol = '';
        $format_angka = $n;

        if ($n < 900) {
            $format_angka = number_format($n, $presisi);
        } elseif ($n < 900000) {
            $format_angka = number_format($n / 1000, $presisi);
            $simbol = ' Ribu';
        } elseif ($n < 900000000) {
            $format_angka = number_format($n / 1000000, $presisi);
            $simbol = ' Juta';
        } elseif ($n < 900000000000) {
            $format_angka = number_format($n / 1000000000, $presisi);
            $simbol = ' Milyar';
        } else {
            $format_angka = number_format($n / 1000000000000, $presisi);
            $simbol = ' Triliun';
        }

        if ($presisi > 0) {
            $pisah = '.' . str_repeat('0', $presisi);
            $format_angka = str_replace($pisah, '', $format_angka);
        }

        return $format_angka . $simbol;
    }

    /**
     * Format Indonesian phone number
     */
    public function hpFormat($nohps)
    {
        // Remove common separators
        $nohps = str_replace([' ', '(', ')', '.', '-'], '', $nohps);
        $nohps = trim($nohps);

        // Validate phone number format
        if (!preg_match('/[^+0-9]/', $nohps)) {
            if (substr($nohps, 0, 3) == '+62') {
                return substr($nohps, 3);
            } elseif (substr($nohps, 0, 2) == '62') {
                return substr($nohps, 2);
            } elseif (substr($nohps, 0, 1) == '0') {
                return substr($nohps, 1);
            }
        }

        return '62' . $nohps;
    }

    /**
     * Format phone number with Indonesian formatting
     */
    public function formatting($handphone)
    {
        $jumlah_digit_handphone = strlen(substr($handphone, 3));

        // Validate input
        if (!preg_match("/^[0-9|(\+|)]*$/", $handphone) || strlen(strpos($handphone, "+", 1)) > 0) {
            return '## INVALID NUMBER ##';
        }
        if (substr($handphone, 0, 3) != "+62") {
            return '## INVALID NUMBER ##';
        }
        if (substr($handphone, 3, 1) == "0") {
            return '## INVALID NUMBER ##';
        }

        // Format based on digit count
        $tampil_handphone = match ($jumlah_digit_handphone) {
            9 => "+62 " . substr($handphone, 3, 3) . "-" . substr($handphone, 6, 3) . "-" . substr($handphone, 9, 3),
            10 => "+62 " . substr($handphone, 3, 3) . "-" . substr($handphone, 6, 4) . "-" . substr($handphone, 10, 3),
            11 => "+62 " . substr($handphone, 3, 3) . "-" . substr($handphone, 6, 4) . "-" . substr($handphone, 10, 4),
            12 => "+62 " . substr($handphone, 3, 3) . "-" . substr($handphone, 6, 4) . "-" . substr($handphone, 10, 5),
            default => '## INVALID NUMBER ##'
        };

        return $tampil_handphone;
    }

    /**
     * Count characters in string
     */
    public function hitung_karakter($input)
    {
        return strlen($input);
    }

    // ==========================================
    // SYSTEM & USER DETECTION METHODS
    // ==========================================

    /**
     * Detect user's operating system from user agent
     */
    public function userDetected()
    {
        $u_agent = $_SERVER['HTTP_USER_AGENT'] ?? '';
        $platform = 'Unknown';

        $os_array = [
            '/windows nt 10.0/i' => 'Windows 10',
            '/windows nt 6.2/i' => 'Windows 8',
            '/windows nt 6.1/i' => 'Windows 7',
            '/windows nt 6.0/i' => 'Windows Vista',
            '/windows nt 5.2/i' => 'Windows Server 2003/XP x64',
            '/windows nt 5.1/i' => 'Windows XP',
            '/windows xp/i' => 'Windows XP',
            '/windows nt 5.0/i' => 'Windows 2000',
            '/windows me/i' => 'Windows ME',
            '/win98/i' => 'Windows 98',
            '/win95/i' => 'Windows 95',
            '/win16/i' => 'Windows 3.11',
            '/macintosh|mac os x/i' => 'Mac OS X',
            '/mac_powerpc/i' => 'Mac OS 9',
            '/linux/i' => 'Linux',
            '/ubuntu/i' => 'Ubuntu',
            '/iphone/i' => 'iPhone',
            '/ipod/i' => 'iPod',
            '/ipad/i' => 'iPad',
            '/android/i' => 'Android',
            '/blackberry/i' => 'BlackBerry',
            '/webos/i' => 'Mobile'
        ];

        foreach ($os_array as $regex => $value) {
            if (preg_match($regex, $u_agent)) {
                $platform = $value;
                break;
            }
        }

        return $platform;
    }

    /**
     * Get user's IP address
     */
    public function userAgentIp()
    {
        if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
            return $_SERVER['HTTP_CLIENT_IP'];
        } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            return $_SERVER['HTTP_X_FORWARDED_FOR'];
        } else {
            return $_SERVER['REMOTE_ADDR'] ?? '';
        }
    }

    // ==========================================
    // TIME & DATE METHODS
    // ==========================================

    /**
     * Get time ago in Indonesian/English
     */
    public function timeAgo($timestamp)
    {
        $translate = new GoogleTranslate();
        $time_ago = strtotime($timestamp);
        $current_time = time();
        $time_difference = $current_time - $time_ago;
        $seconds = $time_difference;
        $minutes = round($seconds / 60);
        $hours = round($seconds / 3600);
        $days = round($seconds / 86400);
        $weeks = round($seconds / 604800);
        $months = round($seconds / 2629440);
        $years = round($seconds / 31553280);

        $isIndonesian = str_replace('_', '-', app()->getLocale()) == 'id';

        if ($seconds <= 60) {
            return $isIndonesian ? 'Sekarang' : $translate->setTarget('en')->translate('Sekarang');
        } elseif ($minutes <= 60) {
            $text = $isIndonesian ? 'Menit lalu' : $translate->setTarget('en')->translate('Menit lalu');
            return $minutes == 1 ? "1 " . $text : "$minutes " . $text;
        } elseif ($hours <= 24) {
            $text = $isIndonesian ? 'Jam lalu' : $translate->setTarget('en')->translate('Jam lalu');
            return $hours == 1 ? "1 " . $text : "$hours " . $text;
        } elseif ($days <= 7) {
            if ($days == 1) {
                return $isIndonesian ? 'Kemarin' : $translate->setTarget('en')->translate('Kemarin');
            }
            $text = $isIndonesian ? 'Hari lalu' : $translate->setTarget('en')->translate('Hari lalu');
            return "$days " . $text;
        } elseif ($weeks <= 4.3) {
            $text = $isIndonesian ? 'Minggu lalu' : $translate->setTarget('en')->translate('Minggu lalu');
            return $weeks == 1 ? "1 " . $text : "$weeks " . $text;
        } elseif ($months <= 12) {
            $text = $isIndonesian ? 'Bulan lalu' : $translate->setTarget('en')->translate('Bulan lalu');
            return $months == 1 ? "1 " . $text : "$months " . $text;
        } else {
            $text = $isIndonesian ? 'Tahun lalu' : $translate->setTarget('en')->translate('Tahun lalu');
            return $years == 1 ? "1 " . $text : "$years " . $text;
        }
    }

    /**
     * Get current time signal
     */
    public function timeSignal($index = null)
    {
        $carbon_time = Carbon::now();
        $date = Carbon::createFromFormat('Y-m-d', $carbon_time->toDateString())->setTimezone('Asia/Jakarta')->format('Y-m-d');
        $time = $carbon_time->format('H:i:s');
        $timestamps = $carbon_time->format('Y-m-d\TH:i:s.uP');

        $array = [
            'date' => $date,
            'time' => $time,
            'timestamp' => $timestamps
        ];

        return $array[$index] ?? $array;
    }

    /**
     * Get current day in Indonesian
     */
    public function hari_ini($hari_ini = null)
    {
        $hari = $hari_ini ?: date("D");

        $hari_map = [
            'Sun' => 'Minggu',
            'Mon' => 'Senin',
            'Tue' => 'Selasa',
            'Wed' => 'Rabu',
            'Thu' => 'Kamis',
            'Fri' => 'Jumat',
            'Sat' => 'Sabtu'
        ];

        $hari_ini = $hari_map[$hari] ?? 'Tidak di ketahui';
        return "<b>" . $hari_ini . "</b>";
    }

    /**
     * Calculate age from birth date
     */
    public function hitung_umur($tanggal_lahir)
    {
        $birthDate = new DateTime($tanggal_lahir);
        $today = new DateTime("today");

        if ($birthDate > $today) {
            return "0 Tahun";
        }

        $y = $today->diff($birthDate)->y;
        return $y . " Tahun";
    }

    /**
     * Get Unix timestamp
     */
    public function unix_time()
    {
        return strtotime(date('Y-m-d H:i:s'));
    }

    /**
     * Get random time
     */
    public function timeRand()
    {
        return time();
    }

    // ==========================================
    // IMAGE HANDLING METHODS
    // ==========================================

    /**
     * Get image MIME type from binary data
     */
    public function getImageMimeType($imagedata)
    {
        $imagemimetypes = [
            "jpeg" => "FFD8",
            "png" => "89504E470D0A1A0A",
            "gif" => "474946",
            "bmp" => "424D",
            "tiff" => "4949",
            "tiff_big" => "4D4D"
        ];

        foreach ($imagemimetypes as $mime => $hexbytes) {
            $bytes = $this->getBytesFromHexString($hexbytes);
            if (substr($imagedata, 0, strlen($bytes)) == $bytes) {
                return $mime;
            }
        }

        return null;
    }

    /**
     * Convert hex string to bytes
     */
    public function getBytesFromHexString($hexdata)
    {
        $bytes = [];
        for ($count = 0; $count < strlen($hexdata); $count += 2) {
            $bytes[] = chr(hexdec(substr($hexdata, $count, 2)));
        }
        return implode($bytes);
    }

    // ==========================================
    // DATABASE & API METHODS
    // ==========================================

    /**
     * Get posting status by approval status
     */
    public function getPostStatusByAppStatus($sAppStatus)
    {
        try {
            $query = DB::table('sm_m_tranappstatus')
                ->where('statusname', $sAppStatus)
                ->first();

            return $query ? ($query->posting ?? null) : '';
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }

    /**
     * Check if URL is accessible
     */
    public function CheckUrl($url)
    {
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_NOBODY, true);
        curl_exec($ch);
        $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        return $code == 200;
    }



    // ==========================================
    // PHOTO & IMAGE UPLOAD METHODS
    // ==========================================

    /**
     * Upload and process photo from base64
     */
    public function uploadPhoto($img64, $ids = null, $directory, $type = null)
    {
        $width = 1000;
        $height = 1000;

        if ($ids == null) {
            return $this->uploadNewPhoto($img64, $directory, $width, $height);
        } else {
            return $this->updateUserPhoto($img64, $ids, $directory, $width, $height);
        }
    }

    /**
     * Upload new photo
     */
    private function uploadNewPhoto($img64, $directory, $width, $height)
    {
        $bin = base64_decode($img64);
        $decoded = base64_decode($img64, true);

        if (!is_string($img64) || false === $decoded) {
            return false;
        }

        $im = imageCreateFromString($bin);
        if (!$im) {
            return false;
        }

        $img_name = Str::random(6) . '-' . time() . '.png';
        $this->ensureDirectoryExists('assets/upload/' . $directory);
        $img_file = public_path('assets/upload/' . $directory . '/' . $img_name);

        $this->processImage($im, $img_file, $width, $height);
        return url('assets/upload/' . $directory . '/' . $img_name);
    }

    /**
     * Compress file data using gzip compression
     * @param string $data Raw file data
     * @return string Compressed data
     */
    private function compressFileData($data)
    {
        $compressed = gzcompress($data, 9); // Maximum compression level
        if ($compressed === false) {
            throw new \RuntimeException('Failed to compress file data');
        }
        return $compressed;
    }

    /**
     * Decompress file data from gzip compression
     * @param string $compressedData Compressed data
     * @return string Original file data
     */
    private function decompressFileData($compressedData)
    {
        // Try gzuncompress first (for zlib format from gzcompress)
        $decompressed = gzuncompress($compressedData);
        if ($decompressed === false) {
            // If gzuncompress fails, try gzdecode (for gzip format)
            $decompressed = gzdecode($compressedData);
            if ($decompressed === false) {
                throw new \RuntimeException('Failed to decompress file data - data may be corrupted or in unsupported format');
            }
        }
        return $decompressed;
    }

    /**
     * Check if base64 string is too long and suggest compression
     * @param string $base64Data
     * @return array [isTooLong: bool, size: int, suggestion: string]
     */
    private function checkBase64Size($base64Data)
    {
        $size = strlen($base64Data);
        $maxRecommendedSize = 5 * 1024 * 1024; // 5MB base64 string

        return [
            'isTooLong' => $size > $maxRecommendedSize,
            'size' => $size,
            'sizeMB' => round($size / 1024 / 1024, 2),
            'suggestion' => $size > $maxRecommendedSize
                ? 'Base64 string terlalu panjang. Pertimbangkan kompresi file sebelum encoding.'
                : 'Ukuran base64 string normal.'
        ];
    }

    /**
     * Save large file using streaming to avoid memory issues
     * @param string $filePath
     * @param string $data
     * @return bool
     */
    private function saveLargeFile($filePath, $data)
    {
        $handle = fopen($filePath, 'wb');
        if (!$handle) {
            return false;
        }

        $chunkSize = 8192; // 8KB chunks
        $length = strlen($data);

        for ($offset = 0; $offset < $length; $offset += $chunkSize) {
            $chunk = substr($data, $offset, $chunkSize);
            if (fwrite($handle, $chunk) === false) {
                fclose($handle);
                return false;
            }
        }

        fclose($handle);
        return true;
    }

    /**
     * Create compressed base64 from file data
     * @param string $fileData
     * @return string Compressed base64 string
     */
    private function createCompressedBase64($fileData)
    {
        $compressed = $this->compressFileData($fileData);
        return base64_encode($compressed);
    }

    /**
     * Handle compressed base64 file upload
     * @param string $compressedBase64
     * @param string $tsnumber
     * @return string URL publik file yang tersimpan
     * @throws \RuntimeException jika gagal
     */
    private function handleCompressedBase64FileUpload($compressedBase64, $tsnumber, $fileTypePrefix = null)
    {
        try {
            // Ensure upload directories exist before processing
            $this->ensureUploadDirectoriesExist();

            // Validate input
            if (empty($compressedBase64)) {
                throw new \RuntimeException('Compressed base64 data is empty');
            }

            // Decode compressed base64
            $compressedData = base64_decode($compressedBase64, true);
            if ($compressedData === false) {
                throw new \RuntimeException('Failed to decode compressed base64 data - invalid base64 format');
            }

            // Validate compressed data
            if (empty($compressedData)) {
                throw new \RuntimeException('Decoded compressed data is empty');
            }

            // Decompress file data
            $fileData = $this->decompressFileData($compressedData);

            // Continue with normal file processing
            return $this->processDecodedFileData($fileData, $tsnumber, $fileTypePrefix);

        } catch (\Throwable $e) {
            Log::error('Failed to handle compressed base64 file', [
                'message' => $e->getMessage(),
                'tsnumber' => $tsnumber,
                'base64_length' => strlen($compressedBase64),
                'compressed_length' => isset($compressedData) ? strlen($compressedData) : 0
            ]);
            throw new \RuntimeException('Failed to process compressed base64 file | ' . $e->getMessage());
        }
    }

    /**
     * Process decoded file data (extracted from handleBase64FileUpload)
     * @param string $decoded
     * @param string $tsnumber
     * @param string|null $fileTypePrefix Optional prefix for filename (e.g., "Sample", "Verifikasi")
     * @return string URL publik file yang tersimpan
     */
    private function processDecodedFileData($decoded, $tsnumber, $fileTypePrefix = null)
    {
        // Batas ukuran 10MB
        $maxBytes = 10 * 1024 * 1024;
        $size = strlen($decoded);
        if ($size === 0) {
            throw new \RuntimeException('File kosong.');
        }
        if ($size > $maxBytes) {
            throw new \RuntimeException('Ukuran file melebihi batas 10MB.');
        }

        // Deteksi MIME & ekstensi
        [$mime, $ext] = $this->detectMimeAndExt($decoded, null);

        // Convert PNG to JPG if needed
        [$decoded, $mime, $ext] = $this->convertPngToJpgIfNeeded($decoded, $mime, $ext);

        // Whitelist
        $allowed = ['jpg','jpeg','png','webp','gif','pdf','svg','txt'];
        if (!in_array($ext, $allowed, true)) {
            throw new \RuntimeException('Tipe file tidak diizinkan.');
        }

        // Nama file
        $timestamp = now()->format('Ymd_His');
        $safeTs = preg_replace('/[^A-Za-z0-9_\-]/', '_', (string) $tsnumber);
        $rand = Str::random(6);
        if ($ext === 'jpeg') $ext = 'jpg';

        // Add file type prefix if provided
        $prefix = '';
        if (!empty($fileTypePrefix)) {
            $safePrefix = preg_replace('/[^A-Za-z0-9_\-]/', '_', (string) $fileTypePrefix);
            $prefix = $safePrefix . '_';
        }

        $filename = "document_{$prefix}{$safeTs}_{$timestamp}_{$rand}.{$ext}";

        $relativeDir = 'assets/upload/document_file';
        $publicDir   = public_path($relativeDir);

        // Ensure directory exists with better error handling
        try {
            $this->ensureDirectoryExists($publicDir);
        } catch (\Exception $e) {
            throw new \RuntimeException('Failed to create upload directory: ' . $e->getMessage());
        }

        $filePath = $publicDir . DIRECTORY_SEPARATOR . $filename;

        // Optimasi penyimpanan: gunakan streaming untuk file besar
        $isLargeFile = $size > (2 * 1024 * 1024); // 2MB threshold
        if ($isLargeFile) {
            $result = $this->saveLargeFile($filePath, $decoded);
            if (!$result) {
                throw new \RuntimeException('Gagal menyimpan file besar ke disk.');
            }
        } else {
            if (file_put_contents($filePath, $decoded, LOCK_EX) === false) {
                throw new \RuntimeException('Gagal menyimpan file ke disk.');
            }
        }

        @chmod($filePath, 0644);

        return $this->getFileUrl($relativeDir . '/' . $filename);
    }

    /**
     * Public method to handle base64 file upload with compression support
     * @param string $base64Data Base64 encoded file data
     * @param string $tsnumber Transaction number
     * @param bool $isCompressed Whether the base64 data is compressed
     * @param string|null $fileTypePrefix Optional prefix for filename (e.g., "Sample", "Verifikasi")
     * @return string URL publik file yang tersimpan
     * @throws \RuntimeException jika gagal
     */
    public function uploadBase64File($base64Data, $tsnumber, $isCompressed = false, $fileTypePrefix = null)
    {
        if ($isCompressed) {
            return $this->handleCompressedBase64FileUpload($base64Data, $tsnumber, $fileTypePrefix);
        } else {
            return $this->handleBase64FileUpload($base64Data, $tsnumber, $fileTypePrefix);
        }
    }

    /**
     * Public method to create compressed base64 from file
     * @param string $filePath Path to file
     * @return string Compressed base64 string
     * @throws \RuntimeException jika gagal
     */
    public function createCompressedBase64FromFile($filePath)
    {
        if (!file_exists($filePath)) {
            throw new \RuntimeException('File tidak ditemukan: ' . $filePath);
        }

        $fileData = file_get_contents($filePath);
        if ($fileData === false) {
            throw new \RuntimeException('Gagal membaca file: ' . $filePath);
        }

        return $this->createCompressedBase64($fileData);
    }

    /**
     * Get compression ratio information
     * @param string $originalData
     * @param string $compressedData
     * @return array Compression statistics
     */
    public function getCompressionStats($originalData, $compressedData)
    {
        $originalSize = strlen($originalData);
        $compressedSize = strlen($compressedData);
        $ratio = $originalSize > 0 ? round(($compressedSize / $originalSize) * 100, 2) : 0;
        $savings = $originalSize - $compressedSize;
        $savingsPercent = $originalSize > 0 ? round(($savings / $originalSize) * 100, 2) : 0;

        return [
            'original_size' => $originalSize,
            'compressed_size' => $compressedSize,
            'compression_ratio' => $ratio,
            'savings_bytes' => $savings,
            'savings_percent' => $savingsPercent,
            'original_size_mb' => round($originalSize / 1024 / 1024, 2),
            'compressed_size_mb' => round($compressedSize / 1024 / 1024, 2)
        ];
    }

    /**
     * Handle base64 file upload and save to storage (public/assets/upload/document_file)
     * @param string $base64Data Base64 encoded file data
     * @param string $tsnumber Transaction number
     * @param string|null $fileTypePrefix Optional prefix for filename (e.g., "Sample", "Verifikasi")
     * @return string URL publik file yang tersimpan
     * @throws \RuntimeException jika gagal
     */
    private function handleBase64FileUpload($base64Data, $tsnumber, $fileTypePrefix = null)
    {
        try {
            // Ensure upload directories exist before processing
            $this->ensureUploadDirectoriesExist();

            if (!is_string($base64Data) || $base64Data === '') {
                throw new \InvalidArgumentException('Base64 kosong atau bukan string.');
            }

            // Check base64 size and warn if too long
            $sizeInfo = $this->checkBase64Size($base64Data);
            if ($sizeInfo['isTooLong']) {
                Log::warning('Large base64 string detected', [
                    'size' => $sizeInfo['size'],
                    'sizeMB' => $sizeInfo['sizeMB'],
                    'suggestion' => $sizeInfo['suggestion'],
                    'tsnumber' => $tsnumber
                ]);
            }

            // Normalisasi super kebal
            [$cleanBase64, $mimeFromPrefix, $strategy] = $this->normalizeBase64Robust($base64Data);

            // Decode: strict -> (fallback) non-strict + verifikasi magic
            $decoded = base64_decode($cleanBase64, true);
            if ($decoded === false) {
                $decoded = base64_decode($cleanBase64, false);
                if ($decoded === false || !$this->looksLikeFile($decoded)) {
                    throw new \RuntimeException('Failed to decode base64 data');
                }
            }

            // Batas ukuran 10MB
            $maxBytes = 10 * 1024 * 1024;
            $size = strlen($decoded);
            if ($size === 0) {
                throw new \RuntimeException('File kosong.');
            }
            if ($size > $maxBytes) {
                throw new \RuntimeException('Ukuran file melebihi batas 10MB.');
            }

            // Optimasi memory: jika file besar, gunakan streaming
            $isLargeFile = $size > (2 * 1024 * 1024); // 2MB threshold
            if ($isLargeFile) {
                // Free memory untuk base64 string yang sudah tidak digunakan
                unset($base64Data, $cleanBase64);

                // Log memory usage untuk monitoring
                Log::info('Processing large file', [
                    'size' => $size,
                    'sizeMB' => round($size / 1024 / 1024, 2),
                    'memory_usage' => memory_get_usage(true),
                    'memory_peak' => memory_get_peak_usage(true)
                ]);
            }

            // Deteksi MIME & ekstensi
            [$mime, $ext] = $this->detectMimeAndExt($decoded, $mimeFromPrefix);

            // Convert PNG to JPG if needed
            [$decoded, $mime, $ext] = $this->convertPngToJpgIfNeeded($decoded, $mime, $ext);

            // Whitelist
            $allowed = ['jpg','jpeg','png','webp','gif','pdf','svg','txt'];
            if (!in_array($ext, $allowed, true)) {
                throw new \RuntimeException('Tipe file tidak diizinkan.');
            }

            // Nama file
            $timestamp = now()->format('Ymd_His');
            $safeTs = preg_replace('/[^A-Za-z0-9_\-]/', '_', (string) $tsnumber);
            $rand = Str::random(6);
            if ($ext === 'jpeg') $ext = 'jpg';

            // Add file type prefix if provided
            $prefix = '';
            if (!empty($fileTypePrefix)) {
                $safePrefix = preg_replace('/[^A-Za-z0-9_\-]/', '_', (string) $fileTypePrefix);
                $prefix = $safePrefix . '_';
            }

            $filename = "document_{$prefix}{$safeTs}_{$timestamp}_{$rand}.{$ext}";

            // Simpan ke public/assets/upload/document_file
            $relativeDir = 'assets/upload/document_file';
            $publicDir   = public_path($relativeDir);

            // Ensure directory exists with better error handling
            try {
                $this->ensureDirectoryExists($publicDir);
            } catch (\Exception $e) {
                throw new \RuntimeException('Failed to create upload directory: ' . $e->getMessage());
            }

            $filePath = $publicDir . DIRECTORY_SEPARATOR . $filename;

            // Optimasi penyimpanan: gunakan streaming untuk file besar
            if ($isLargeFile) {
                $result = $this->saveLargeFile($filePath, $decoded);
                if (!$result) {
                    throw new \RuntimeException('Gagal menyimpan file besar ke disk.');
                }
            } else {
                if (file_put_contents($filePath, $decoded, LOCK_EX) === false) {
                    throw new \RuntimeException('Gagal menyimpan file ke disk.');
                }
            }

            @chmod($filePath, 0644);

            // Free memory untuk decoded data
            unset($decoded);

            return $this->getFileUrl($relativeDir . '/' . $filename);

        } catch (\Throwable $e) {
            $in = (string) $base64Data;
            $len = strlen($in);
            $isTruncated = $len % 4 === 1;

            Log::error('Failed to upload base64 file', [
                'message' => $e->getMessage(),
                'len_raw' => $len,
                'is_truncated' => $isTruncated,
                'head_raw'=> substr($in, 0, 80),
                'tail_raw'=> substr($in, -80),
                'suggestion' => $isTruncated ? 'Increase server limits: post_max_size, upload_max_filesize, max_input_vars' : 'Check base64 format'
            ]);

            if ($isTruncated) {
                throw new \RuntimeException('Base64 data terpotong. Perbesar limit server: post_max_size, upload_max_filesize, max_input_vars. Saat ini: post_max_size=8M, upload_max_filesize=2M');
            }

            throw new \RuntimeException('Failed to upload base64 file | ' . $e->getMessage());
        }
    }

    /**
     * Normalisasi base64 sangat robust:
     * - potong data:...;base64,
     * - rawurldecode %2B/%2F/%3D,
     * - ganti \u003d \u002b \u002f,
     * - bersihkan zero-width/invisible chars,
     * - tangani kasus '+' jadi spasi,
     * - map URL-safe -_ -> +/, benahi padding.
     * @return array{0:string,1:?string,2:string}
     */
    private function normalizeBase64Robust(string $input): array
    {
        $strategyUsed   = 'none';
        $mimeFromPrefix = null;
        $original       = trim($input);

        // Lepas quotes, rawurldecode, unicode-escape -> =+/ (seperti versi kamu)
        if ((str_starts_with($original, '"') && str_ends_with($original, '"')) ||
            (str_starts_with($original, "'") && str_ends_with($original, "'"))) {
            $original = substr($original, 1, -1);
        }
        if (strpos($original, '%') !== false) {
            $original = rawurldecode($original);
        }
        $original = preg_replace_callback('/\\\u00(3[dDfF]|2[bBfF])/i', function ($m) {
            return ['3d'=>'=','3D'=>'=','2b'=>'+','2B'=>'+','2f'=>'/','2F'=>'/'][strtolower(substr($m[0], -2))] ?? $m[0];
        }, $original) ?? $original;

        // Ambil MIME dari data:...;base64,
        if (str_starts_with($original, 'data:')) {
            if (preg_match('#^data:([^;]+);base64,#i', $original, $m)) {
                $mimeFromPrefix = strtolower($m[1]);
            }
            $pos = strpos($original, ',');
            if ($pos !== false) $original = substr($original, $pos + 1);
        }

        // Bersihkan invisibles dan whitespace
        $original = $this->stripInvisible($original);
        $baseCleaner = function (string $s): string {
            $s = str_replace(["\r", "\n", "\t"], '', $s);
            return strtr($s, '-_', '+/'); // URL-safe -> normal
        };
        $s = $baseCleaner($original);
        $s = preg_replace('/\s+/', '', $s) ?? '';

        // >>> DETEKSI TRUNCATION: mod 4 == 1 (tidak pernah valid)
        $rem = strlen($s) % 4;
        if ($rem === 1) {
            Log::warning('Base64 truncated (len%4==1)', [
                'len'  => strlen($s),
                'need' => 3, // minimal tambahan char agar kelipatan 4
                'head' => substr($s, 0, 80),
                'tail' => substr($s, -80),
            ]);

            // Coba perbaiki dengan menambahkan padding yang mungkin
            $attempts = [
                $s . '===',  // Tambah 3 padding
                $s . '==',   // Tambah 2 padding
                $s . '=',    // Tambah 1 padding
            ];

            foreach ($attempts as $attempt) {
                if (base64_decode($attempt, true) !== false) {
                    Log::info('Base64 truncation fixed with padding', [
                        'original_len' => strlen($s),
                        'fixed_len' => strlen($attempt),
                        'strategy' => 'padding_fix'
                    ]);
                    return [$attempt, $mimeFromPrefix, 'A-truncation_fixed'];
                }
            }

            throw new \InvalidArgumentException('Payload base64 terpotong (len%4==1). Perbesar limit server atau pastikan data tidak dipangkas.');
        }

        // Baru benahi padding (0,2,3 saja yang mungkin)
        if ($rem) $s .= str_repeat('=', 4 - $rem);

        // Coba strict decode
        if (base64_decode($s, true) !== false) {
            return [$s, $mimeFromPrefix, 'A-normal'];
        }

        // Cadangan: spasi->plus
        if (strpos($original, ' ') !== false && strpos($original, '+') === false) {
            $b = str_replace(' ', '+', $original);
            $b = $baseCleaner($b);
            $b = preg_replace('/\s+/', '', $b) ?? '';
            $remB = strlen($b) % 4;
            if ($remB === 1) {
                throw new \InvalidArgumentException('Payload base64 terpotong (len%4==1 setelah normalisasi).');
            }
            if ($remB) $b .= str_repeat('=', 4 - $remB);
            if (base64_decode($b, true) !== false) {
                return [$b, $mimeFromPrefix, 'B-space_to_plus'];
            }
        }

        // Strip karakter liar (terakhir)
        $c = preg_replace('/[^A-Za-z0-9\/\+\=]/', '', $s) ?? '';
        if ($c !== '') {
            if (strlen($c) % 4 === 1) {
                throw new \InvalidArgumentException('Payload base64 terpotong (len%4==1 setelah strip).');
            }
            $remC = strlen($c) % 4;
            if ($remC) $c .= str_repeat('=', 4 - $remC);
            if (base64_decode($c, true) !== false) {
                return [$c, $mimeFromPrefix, 'C-strip_non_b64'];
            }
        }

        throw new \InvalidArgumentException('Format base64 tidak valid.');
    }

    /**
     * Convert PNG to JPG if the file is PNG format
     * @param string $decodedData The decoded file data
     * @param string $mime The detected MIME type
     * @param string $ext The detected file extension
     * @return array{0:string,1:string,2:string} [converted_data, mime, ext]
     */
    private function convertPngToJpgIfNeeded($decodedData, $mime, $ext)
    {
        // Check if it's PNG format
        if ($mime === 'image/png' || $ext === 'png') {
            try {
                // Create image resource from PNG data
                $image = imagecreatefromstring($decodedData);
                if ($image === false) {
                    throw new \RuntimeException('Gagal memproses data PNG');
                }

                // Create a white background for JPG (since PNG can have transparency)
                $width = imagesx($image);
                $height = imagesy($image);
                $jpgImage = imagecreatetruecolor($width, $height);

                // Fill with white background
                $white = imagecolorallocate($jpgImage, 255, 255, 255);
                imagefill($jpgImage, 0, 0, $white);

                // Copy PNG onto white background
                imagecopy($jpgImage, $image, 0, 0, 0, 0, $width, $height);

                // Start output buffering to capture JPG data
                ob_start();
                imagejpeg($jpgImage, null, 90); // 90% quality
                $jpgData = ob_get_contents();
                ob_end_clean();

                // Clean up memory
                imagedestroy($image);
                imagedestroy($jpgImage);

                if ($jpgData === false) {
                    throw new \RuntimeException('Gagal mengkonversi PNG ke JPG');
                }

                return [$jpgData, 'image/jpeg', 'jpg'];

            } catch (\Throwable $e) {
                // If conversion fails, log the error and return original data
                Log::warning('PNG to JPG conversion failed', [
                    'error' => $e->getMessage(),
                    'original_mime' => $mime,
                    'original_ext' => $ext
                ]);

                // Return original data if conversion fails
                return [$decodedData, $mime, $ext];
            }
        }

        // Return original data if not PNG
        return [$decodedData, $mime, $ext];
    }

    /**
     * Deteksi MIME & ekstensi (prefix > finfo > magic number; sniff SVG).
     * @return array{0:string,1:string}
     */
    private function detectMimeAndExt(string $bytes, ?string $mimeFromPrefix = null): array
    {
        // Magic number override
        if ($sniff = $this->sniffMagic($bytes)) {
            return [$sniff[0], $sniff[1]];
        }

        $finfo   = new \finfo(FILEINFO_MIME_TYPE);
        $detMime = $finfo->buffer($bytes) ?: null;

        // Sniff SVG (karena kadang terdeteksi text/plain)
        $head = strtolower(ltrim(substr($bytes, 0, 1024)));
        if (str_starts_with($head, '<') && (str_contains($head, '<svg') || str_contains($head, 'svg '))) {
            return ['image/svg+xml', 'svg'];
        }

        $mime = $mimeFromPrefix ?: ($detMime ?: 'application/octet-stream');
        $map = [
            'image/jpeg'      => 'jpg',
            'image/png'       => 'png',
            'image/gif'       => 'gif',
            'image/webp'      => 'webp',
            'application/pdf' => 'pdf',
            'text/plain'      => 'txt',
        ];
        $ext = $map[$mime] ?? null;
        if (!$ext && $detMime && isset($map[$detMime])) {
            $mime = $detMime;
            $ext  = $map[$detMime];
        }
        if (!$ext) {
            throw new \RuntimeException('Gagal mendeteksi tipe file.');
        }
        return [$mime, strtolower($ext)];
    }

    /** Strip karakter “tak kasat mata” yang sering bikin base64 gagal. */
    private function stripInvisible(string $s): string
    {
        // ZWSP, ZWNJ, ZWJ, WJ, NBSP, FEFF
        return preg_replace('/[\x{200B}\x{200C}\x{200D}\x{2060}\x{00A0}\x{FEFF}]/u', '', $s) ?? $s;
    }

    /** Verifikasi cepat apakah bytes terlihat seperti file beneran (magic bytes umum). */
    private function looksLikeFile(string $b): bool
    {
        return ($this->sniffMagic($b) !== null);
    }

    /** Sniffer magic number -> [mime, ext] atau null jika tidak dikenali. */
    private function sniffMagic(string $b): ?array
    {
        $h = substr($b, 0, 12);

        // PNG: 89 50 4E 47 0D 0A 1A 0A
        if (strncmp($h, "\x89PNG\r\n\x1A\n", 8) === 0) return ['image/png', 'png'];

        // JPEG: FF D8 FF
        if (strncmp($h, "\xFF\xD8\xFF", 3) === 0) return ['image/jpeg', 'jpg'];

        // GIF: GIF87a/GIF89a
        if (strncmp($h, "GIF87a", 6) === 0 || strncmp($h, "GIF89a", 6) === 0) return ['image/gif', 'gif'];

        // WEBP: RIFF....WEBP
        if (strncmp($h, "RIFF", 4) === 0 && substr($h, 8, 4) === "WEBP") return ['image/webp', 'webp'];

        // PDF: %PDF-
        if (strncmp($h, "%PDF-", 5) === 0) return ['application/pdf', 'pdf'];

        return null;
    }

    /** Pastikan direktori ada (rekursif). */
    private function ensureDirectoryExists(string $absoluteDir): void
    {
        if (!is_dir($absoluteDir)) {
            try {
                // Try Laravel's File helper first
                File::ensureDirectoryExists($absoluteDir, 0755, true);

                // Verify directory was created successfully
                if (!is_dir($absoluteDir)) {
                    // Fallback: try manual creation
                    $this->createDirectoryManually($absoluteDir);
                }

                // Set proper permissions
                chmod($absoluteDir, 0755);

            } catch (\Exception $e) {
                // Fallback: try manual creation
                try {
                    $this->createDirectoryManually($absoluteDir);
                } catch (\Exception $fallbackException) {
                    throw new \RuntimeException("Directory creation failed: {$absoluteDir} - " . $e->getMessage() . " | Fallback failed: " . $fallbackException->getMessage());
                }
            }
        }
    }

    /**
     * Manually create directory structure
     */
    private function createDirectoryManually(string $absoluteDir): void
    {
        $dirs = explode(DIRECTORY_SEPARATOR, $absoluteDir);
        $currentPath = '';

        foreach ($dirs as $dir) {
            if (empty($dir)) continue;

            $currentPath .= ($currentPath ? DIRECTORY_SEPARATOR : '') . $dir;

            if (!is_dir($currentPath)) {
                if (!mkdir($currentPath, 0755, true)) {
                    throw new \RuntimeException("Failed to create directory: {$currentPath}");
                }
            }
        }
    }

    /**
     * Ensure upload directories exist
     * Call this method to create necessary upload directories
     */
    public function ensureUploadDirectoriesExist(): void
    {
        $uploadDirs = [
            public_path('assets/upload'),
            public_path('assets/upload/document_file'),
            public_path('assets/upload/profile'),
            public_path('assets/upload/temp')
        ];

        foreach ($uploadDirs as $dir) {
            try {
                $this->ensureDirectoryExists($dir);
            } catch (\Exception $e) {
                Log::error("Failed to create upload directory: {$dir} - " . $e->getMessage());
                // Don't throw exception here, just log the error
            }
        }
    }


    /**
     * Clean and validate base64 data
     */
    private function cleanBase64Data($base64Data)
    {
        try {
            if (empty($base64Data) || !is_string($base64Data)) {
                throw new \RuntimeException('Base64 data is empty or not a string');
            }

            // Remove data URL prefix if present (e.g., "data:image/jpeg;base64,")
            if (strpos($base64Data, 'data:') === 0) {
                $commaPos = strpos($base64Data, ',');
                if ($commaPos !== false) {
                    $base64Data = substr($base64Data, $commaPos + 1);
                }
            }

            // Remove any whitespace and newlines
            $base64Data = preg_replace('/\s+/', '', $base64Data);

            // Validate base64 format
            if (!preg_match('/^[A-Za-z0-9+\/]*={0,2}$/', $base64Data)) {
                throw new \RuntimeException('Failed to validate base64 format');
            }

            // Check if the string length is valid for base64
            if (strlen($base64Data) % 4 !== 0) {
                throw new \RuntimeException('Failed to validate base64 format');
            }

            return $base64Data;

        } catch (\Throwable $e) {
            Log::error('Failed to clean base64 data', [
                'err' => $e->getMessage(),
            ]);
            throw new \RuntimeException('Failed to clean base64 data | ' . $e->getMessage());
        }
    }

    /**
     * Detect file type from binary data
     */
    private function detectFileType($binaryData)
    {
        // Check file signatures (magic numbers)
        $signatures = [
            'jpg' => ["\xFF\xD8\xFF"],
            'jpeg' => ["\xFF\xD8\xFF"],
            'png' => ["\x89\x50\x4E\x47\x0D\x0A\x1A\x0A"],
            'gif' => ["\x47\x49\x46\x38\x37\x61", "\x47\x49\x46\x38\x39\x61"],
            'bmp' => ["\x42\x4D"],
            'webp' => ["\x52\x49\x46\x46", "\x57\x45\x42\x50"],
            'pdf' => ["\x25\x50\x44\x46"],
            'doc' => ["\xD0\xCF\x11\xE0\xA1\xB1\x1A\xE1"],
            'docx' => ["\x50\x4B\x03\x04", "\x50\x4B\x05\x06", "\x50\x4B\x07\x08"],
            'xls' => ["\xD0\xCF\x11\xE0\xA1\xB1\x1A\xE1"],
            'xlsx' => ["\x50\x4B\x03\x04", "\x50\x4B\x05\x06", "\x50\x4B\x07\x08"],
            'txt' => ["\xEF\xBB\xBF", "\xFF\xFE", "\xFE\xFF"]
        ];

        foreach ($signatures as $extension => $patterns) {
            foreach ($patterns as $pattern) {
                if (strpos($binaryData, $pattern) === 0) {
                    return $extension;
                }
            }
        }

        // Default to jpg if no signature matches
        return 'jpg';
    }

    /**
     * Get the next document number (docno) for a given accountid and refno combination
     *
     * @param string $accountid Account ID
     * @param string $refno Reference number
     * @return int Next document number
     */
    protected function getNextDocno($accountid, $refno)
    {
        // Get the maximum docno for this accountid and refno combination
        $maxDocno = LsMDocument::where('accountid', $accountid)
            ->where('refno', $refno)
            ->max('docno');

        // If no document exists, start from 1
        if ($maxDocno === null) {
            return 1;
        }

        // Convert to integer if it's numeric, otherwise treat as 0
        $lastDocno = is_numeric($maxDocno) ? (int)$maxDocno : 0;

        // Increment by 1
        return $lastDocno + 1;
    }

    /**
     * Insert or update document record into ls_m_document table
     * If document exists (by accountid + refno), update it. Otherwise, insert new.
     * For multiple photos, the first photo will insert, subsequent photos will update the same document.
     */
    protected function insertDocumentRecord($accountid, $refno, $doccode, $signtype, $doctype, $filename, $pathname, $issuspend, $usercreated, $filetypeVerifikasi = null, $filenameVerifikasi = null, $pathnameVerifikasi = null)
    {
        try {
            // Check if document already exists for this accountid and refno
            $existingDocument = LsMDocument::where('accountid', $accountid)
                ->where('refno', $refno)
                ->first();

            // If document exists, update it. Otherwise, insert new.
            if ($existingDocument) {

                // Update existing document
                $updateData = [
                    'doccode' => $doccode,
                    'signtype' => $signtype,
                    'doctype' => $doctype,
                    'issuspend' => $issuspend,
                    'usercreated' => $usercreated,
                    'datecreated' => now()
                ];

                // Update sample fields if provided
                if ($filename !== null) {
                    $updateData['filename'] = $filename;
                }
                if ($pathname !== null) {
                    $updateData['pathname'] = $pathname;
                }

                // Update verifikasi fields if provided
                if ($filetypeVerifikasi !== null) {
                    $updateData['filetype_verifikasi'] = $filetypeVerifikasi;
                }
                if ($filenameVerifikasi !== null) {
                    $updateData['filename_verifikasi'] = $filenameVerifikasi;
                }
                if ($pathnameVerifikasi !== null) {
                    $updateData['pathname_verifikasi'] = $pathnameVerifikasi;
                }

                // Update using DB::table() for composite primary key
                $updated = DB::table('ls_m_document')
                    ->where('accountid', $accountid)
                    ->where('refno', $refno)
                    ->where('docno', $existingDocument->docno)
                    ->update($updateData);

                if (!$updated) {
                    Log::error('Failed to update document record: Update returned false', [
                        'accountid' => $accountid,
                        'refno' => $refno,
                        'docno' => $existingDocument->docno,
                        'updateData' => $updateData
                    ]);
                    return 'Failed to update document record | Update returned false';
                }

                // Retrieve the updated document
                $document = LsMDocument::where('accountid', $accountid)
                    ->where('refno', $refno)
                    ->where('docno', $existingDocument->docno)
                    ->first();

                Log::info('Document record updated successfully', [
                    'accountid' => $accountid,
                    'refno' => $refno,
                    'docno' => $existingDocument->docno,
                    'filename' => $filename
                ]);

                return $document;
            } else {
                // Insert new document
                // Get the next docno for this accountid and refno combination
                $nextDocno = $this->getNextDocno($accountid, $refno);

                // Create document record
                $documentData = [
                    'accountid' => $accountid,
                    'refno' => $refno,
                    'docno' => $nextDocno,
                    'doccode' => $doccode,
                    'signtype' => $signtype,
                    'doctype' => $doctype,
                    'filename' => $filename,
                    'pathname' => $pathname,
                    'issuspend' => $issuspend,
                    'usercreated' => $usercreated,
                    'datecreated' => now()
                ];

                // Add verifikasi fields if provided
                if ($filetypeVerifikasi !== null) {
                    $documentData['filetype_verifikasi'] = $filetypeVerifikasi;
                }
                if ($filenameVerifikasi !== null) {
                    $documentData['filename_verifikasi'] = $filenameVerifikasi;
                }
                if ($pathnameVerifikasi !== null) {
                    $documentData['pathname_verifikasi'] = $pathnameVerifikasi;
                }

                // Use DB::table() for more reliable insert with composite primary key
                $inserted = DB::table('ls_m_document')->insert($documentData);

                if (!$inserted) {
                    Log::error('Failed to insert document record: Insert returned false', [
                        'accountid' => $accountid,
                        'refno' => $refno,
                        'docno' => $nextDocno,
                        'documentData' => $documentData
                    ]);
                    return 'Failed to insert document record | Insert returned false';
                }

                // Retrieve the inserted document
                $document = LsMDocument::where('accountid', $accountid)
                    ->where('refno', $refno)
                    ->where('docno', $nextDocno)
                    ->first();

                if (!$document) {
                    Log::warning('Document inserted but could not be retrieved', [
                        'accountid' => $accountid,
                        'refno' => $refno,
                        'docno' => $nextDocno
                    ]);
                    // Return a mock object with the data if retrieval fails
                    return (object) $documentData;
                }

                Log::info('Document record inserted successfully', [
                    'accountid' => $accountid,
                    'refno' => $refno,
                    'docno' => $nextDocno,
                    'filename' => $filename
                ]);

                return $document;
            }

        } catch (\Exception $e) {
            Log::error('Exception in insertDocumentRecord', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'accountid' => $accountid ?? null,
                'refno' => $refno ?? null,
                'filename' => $filename ?? null
            ]);
            return 'Failed to insert/update document record | ' . $e->getMessage();
        }
    }

    /**
     * Update document record in ls_m_document table
     */
    private function updateDocumentRecord($accountid, $refno, $doccode, $signtype, $doctype, $filename, $pathname, $issuspend, $usercreated)
    {
        try {
            // Find existing document record
            $existingDocument = LsMDocument::where('accountid', $accountid)
                ->where('refno', $refno)
                ->where('signtype', $signtype)
                ->where('doctype', $doctype)
                ->first();

            if ($existingDocument) {
                // Update existing document using where clause for composite key
                LsMDocument::where('accountid', $accountid)
                    ->where('refno', $refno)
                    ->where('docno', $existingDocument->docno)
                    ->update([
                        'doccode' => $doccode,
                        'filename' => $filename,
                        'pathname' => $pathname,
                        'issuspend' => $issuspend,
                        'usercreated' => $usercreated,
                        'datecreated' => now()
                    ]);

                // Return the updated document
                return LsMDocument::where('accountid', $accountid)
                    ->where('refno', $refno)
                    ->where('docno', $existingDocument->docno)
                    ->first();
            } else {
                // If no existing document found, create new one
                return $this->insertDocumentRecord($accountid, $refno, $doccode, $signtype, $doctype, $filename, $pathname, $issuspend, $usercreated);
            }

        } catch (\Exception $e) {
            return 'Failed to update document record | ' . $e->getMessage();
        }
    }

    /**
     * Update user photo
     */
    private function updateUserPhoto($img64, $ids, $directory, $width, $height)
    {
        if ($directory == 'user') {
            $photo = User::where('id', $ids)->first();
            if (!$photo) {
                return false;
            }

            $bin = base64_decode($img64);
            $decoded = base64_decode($img64, true);

            if (!is_string($img64) || false === $decoded) {
                return false;
            }

            $im = imageCreateFromString($bin);
            if (!$im) {
                return false;
            }

            // Delete old photo
            if ($photo->profile_image) {
                $this->deletePhoto($photo->profile_image);
            }

            $img_name = Str::random(6) . '-' . time() . '.png';
            $this->ensureDirectoryExists('assets/upload/' . $directory);
            $img_file = public_path('assets/upload/' . $directory . '/' . $img_name);

            $this->processImage($im, $img_file, $width, $height);
            return url('assets/upload/' . $directory . '/' . $img_name);
        }

        return false;
    }

    /**
     * Process image with compression and resizing
     */
    private function processImage($im, $img_file, $width, $height)
    {
        $img = imagecreatetruecolor(200, 200);
        imagesavealpha($im, true);
        $color = imagecolorallocatealpha($im, 0, 0, 0, 127);
        imagefill($im, 0, 0, $color);
        imagepng($im, $img_file, 1, -1);
        $image = ImgCompress::read($img_file)->resize($width, $height);
        $image->toPng()->save($img_file);
    }

    /**
     * Delete photo file
     * Handles: full URL (with/without v1/file), relative path (assets/upload/...)
     */
    public function deletePhoto($current_photo)
    {
        if (empty($current_photo) || !is_string($current_photo)) {
            return;
        }
        $path = trim($current_photo);
        // Extract path from v1/file/... URL
        if (preg_match('#/v1/file/(.+)$#', $path, $m)) {
            $path = $m[1];
        } elseif (preg_match('#^https?://[^/]+/(.+)$#', $path, $m)) {
            $path = $m[1];
        }
        $path = ltrim(str_replace('\\', '/', $path), '/');
        $fullPath = public_path($path);
        if ($path && file_exists($fullPath) && is_file($fullPath)) {
            @unlink($fullPath);
        }
    }


    /**
     * Resize image to standard size
     */
    public function resizeImage($images, $folder, $file)
    {
        return $this->processResizeImage($images, $folder, $file, 1000, 1000);
    }

    /**
     * Resize image to icon size
     */
    public function resizeImageIcon($images, $folder, $file)
    {
        return $this->processResizeImage($images, $folder, $file, 500, 500);
    }

    /**
     * Process image resizing
     */
    private function processResizeImage($images, $folder, $file, $width, $height)
    {
        $img_name = $folder . '-' . $file . '.png';
        $resize_path = 'assets/template/assets/img/resize/' . $folder;
        $img_file = public_path($resize_path . '/' . $img_name);

        $this->ensureDirectoryExists($resize_path);

        if (!file_exists($img_file)) {
            $image = ImgCompress::read($images)->resize($width, $height);
            $image->toPng()->save($img_file);
        }

        return url($resize_path . '/' . $img_name);
    }

    // ==========================================
    // MODEL HELPER METHODS
    // ==========================================

    /**
     * Set model created fields
     */
    public function setModelCreatedFields($model, $datetimeNow, $user)
    {
        $model->usercreated = $user->username;
        $model->datecreated = $datetimeNow->format('Y-m-d H:i:s');
    }

    /**
     * Set model modified fields
     */
    public function setModelModifiedFields($model, $datetimeNow, $user)
    {
        if ($user && is_object($user) && isset($user->username)) {
            $model->usermodified = $user->username;
        } else {
            $model->usermodified = 'System';
        }
        $model->datemodified = $datetimeNow->format('Y-m-d H:i:s');
    }

    // ==========================================
    // AUTO-NUMBERING & TRANSACTION METHODS
    // ==========================================

    /**
     * Get preferensi by transaction index
     */
    public static function setPreferensi($param)
    {
        $preferensi = DB::table('sm_s_preferensi')->where('tranidx', $param)->first();
        return $preferensi ?: false;
    }

    /**
     * Get transaction by index
     */
    public static function setSmMTran($tranidx)
    {
        $smMTran = SmMTran::where('tranidx', 'like', '%' . $tranidx . '%')->first();
        return $smMTran ?: false;
    }

    /**
     * Generate basic auto number
     */
    public static function setAutoNoBasic($table, $tranidx, $conditions, $KeyCounter)
    {
        // dd($table, $tranidx, $conditions, $KeyCounter);
        $preferensi = SmSPreferensi::where('tranidx', $tranidx)->first();
        if (!$preferensi) {
            return false;
        }

        // dd($preferensi);

        if (!empty($KeyCounter)) {
            $conditions[] = [$KeyCounter, 'LIKE', $preferensi->prefix . '%'];
        }

        $query = DB::table($table);
        foreach ($conditions as $key => $condition) {
            if (is_array($condition)) {
                $query->where(...$condition);
            } else {
                $query->where($key, $condition);
            }
        }

        // dd($query->get());

        // Gunakan PHP untuk ekstrak angka dan cari MAX - lebih andal daripada SQL spesifik DB
        $rows = $query->get([$KeyCounter]);
        // dd($rows);
        $maxNum = 0;
        foreach ($rows as $row) {
            $val = $row->{$KeyCounter} ?? '';
            if (preg_match('/(\d+)$/', (string) $val, $m)) {
                $num = (int) $m[1];
                if ($num > $maxNum) {
                    $maxNum = $num;
                }
            }
        }
        $newadNumber = $maxNum + 1;
        // dd($newadNumber);

        return $preferensi->prefix . str_pad($newadNumber, strlen($preferensi->suffix), '0', STR_PAD_LEFT);
    }

    /**
     * Normalize various date inputs into a Carbon instance.
     */
    protected static function resolveTransactionDate($trandate): Carbon
    {
        if ($trandate instanceof Carbon) {
            return $trandate;
        }

        if ($trandate instanceof \DateTimeInterface) {
            return Carbon::instance($trandate);
        }

        $timezone = config('app.timezone');
        $stringDate = trim((string) $trandate);

        $formats = [
            'd/m/Y H:i:s',
            'd-m-Y H:i:s',
            'd/m/Y',
            'd-m-Y',
            'Y/m/d H:i:s',
            'Y-m-d H:i:s',
            'Y/m/d',
            'Y-m-d',
        ];

        foreach ($formats as $format) {
            try {
                return Carbon::createFromFormat($format, $stringDate, $timezone);
            } catch (\Exception $ignored) {
                // Continue trying formats
            }
        }

        return Carbon::parse($stringDate, $timezone);
    }

    /**
     * Generate transaction auto number with date prefix
     */
    public static function setAutoNoTranStart($table, $tranidx, $trandate, $conditions, $KeyCounter)
    {
        $preferensi = SmSPreferensi::where('tranidx', $tranidx)->first();
        if (!$preferensi) {
            return false;
        }

        $date = self::resolveTransactionDate($trandate);
        $prefix = $preferensi->prefix;
        $prefix = str_replace(['YY', 'YYYY', 'MM'], [$date->format('y'), $date->format('Y'), $date->format('m')], $prefix);

        foreach ($conditions as $key => $value) {
            $prefix = str_replace('[' . $key . ']', $value, $prefix);
        }

        if (!empty($KeyCounter)) {
            $conditions[] = [$KeyCounter, 'LIKE', '%' . $preferensi->prefix];
        }

        $query = DB::table($table);
        foreach ($conditions as $key => $condition) {
            if (is_array($condition)) {
                $query->where(...$condition);
            } else {
                $query->where($key, $condition);
            }
        }

        $lastadNumber = $query
            ->selectRaw('MAX(LEFT(' . $KeyCounter . ', ' . strlen($preferensi->suffix) . ')) as max_code')
            ->value('max_code');

        $newadNumber = (int)($lastadNumber ?: 0) + 1;
        return str_pad($newadNumber, strlen($preferensi->suffix), '0', STR_PAD_LEFT) . $preferensi->prefix;
    }

    /**
     * Generate transaction auto number with date suffix
     */
    public static function setAutoNoTranEnd($table, $tranidx, $trandate, $conditions, $KeyCounter)
    {
        $preferensi = SmSPreferensi::where('tranidx', $tranidx)->first();
        if (!$preferensi) {
            return false;
        }

        $date = self::resolveTransactionDate($trandate);
        $prefix = $preferensi->prefix;
        $prefix = str_replace(['YY', 'YYYY', 'MM'], [$date->format('y'), $date->format('Y'), $date->format('m')], $prefix);

        foreach ($conditions as $key => $value) {
            $prefix = str_replace('[' . $key . ']', $value, $prefix);
        }

        $query = DB::table($table);
        foreach ($conditions as $key => $condition) {
            if (is_array($condition)) {
                $query->where(...$condition);
            } else {
                $query->where($key, $condition);
            }
        }

        if (!empty($KeyCounter)) {
            $query->where($KeyCounter, 'LIKE', $prefix . '%');
        }

        $lastadNumber = $query
            ->selectRaw('MAX(RIGHT(' . $KeyCounter . ', ' . strlen($preferensi->suffix) . ')) as max_code')
            ->value('max_code');

        $newadNumber = (int)($lastadNumber ?: 0) + 1;
        return $prefix . str_pad($newadNumber, strlen($preferensi->suffix), '0', STR_PAD_LEFT);
    }

}
