<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>OTP Verification - ABIFA Teknik Indonesia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #2596be 0%, #1a7fa0 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .verification-container {
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(14px);
            border-radius: 22px;
            box-shadow: 0 24px 60px rgba(0, 0, 0, 0.18);
            padding: 36px;
            max-width: 450px;
            width: 100%;
            border: 1px solid rgba(255, 255, 255, 0.35);
        }
        .logo-section {
            text-align: center;
            margin-bottom: 30px;
        }
        .logo-section h2 {
            color: #2596be;
            font-weight: 700;
            margin-bottom: 10px;
        }
        .logo-section p {
            color: #6c757d;
            margin-bottom: 0;
        }
        .otp-grid {
            display: grid;
            grid-template-columns: repeat(6, minmax(0, 1fr));
            gap: 10px;
        }
        .otp-stack {
            position: relative;
        }
        .otp-capture {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 56px;
            opacity: 0;
            border: 0;
            padding: 0;
            margin: 0;
            background: transparent;
            color: transparent;
            caret-color: transparent;
        }
        .otp-digit {
            height: 56px;
            border-radius: 14px;
            border: 1.5px solid rgba(37, 150, 190, 0.25);
            background: rgba(255, 255, 255, 0.9);
            text-align: center;
            font-size: 22px;
            font-weight: 700;
            color: #0f172a;
            transition: border-color 0.2s ease, box-shadow 0.2s ease, transform 0.2s ease;
        }
        .otp-digit:focus {
            outline: none;
            border-color: #2596be;
            box-shadow: 0 0 0 0.22rem rgba(37, 150, 190, 0.22);
            transform: translateY(-1px);
        }
        .otp-digit.is-invalid {
            border-color: rgba(220, 53, 69, 0.6);
            box-shadow: 0 0 0 0.22rem rgba(220, 53, 69, 0.18);
        }
        .btn-verify {
            background: linear-gradient(135deg, #2596be 0%, #1a7fa0 100%);
            border: none;
            border-radius: 10px;
            padding: 12px 30px;
            font-weight: 600;
            font-size: 16px;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .btn-verify:hover {
            background: linear-gradient(135deg, #1a7fa0 0%, #156b8a 100%);
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(37, 150, 190, 0.3);
        }
        .countdown {
            background: rgba(37, 150, 190, 0.1);
            border: 1px solid rgba(37, 150, 190, 0.3);
            border-radius: 8px;
            padding: 10px;
            margin-bottom: 20px;
            text-align: center;
            font-size: 14px;
            color: #2596be;
        }
        .email-display {
            background: rgba(108, 117, 125, 0.1);
            border-radius: 8px;
            padding: 8px 12px;
            font-size: 14px;
            color: #6c757d;
            text-align: center;
            margin-bottom: 20px;
        }
        .alert {
            border-radius: 10px;
            border: none;
        }
        .form-label {
            color: #495057;
            font-weight: 600;
            margin-bottom: 10px;
        }
        .otp-help {
            color: #64748b;
            font-size: 13px;
            margin-top: 10px;
        }
        .otp-actions {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-top: 14px;
        }
        .otp-actions .btn-resend,
        .otp-actions .btn-verify {
            flex: 1;
            font-size: 13px;
        }
        .btn-resend {
            border-radius: 12px;
            padding: 10px 14px;
            font-weight: 600;
        }
        .resend-status {
            font-size: 13px;
            color: #475569;
        }
        .retry-link.is-disabled {
            pointer-events: none;
            opacity: 0.55;
            cursor: not-allowed;
        }
        .resend-status.error {
            color: #dc3545;
        }
        .resend-status.success {
            color: #198754;
        }
        @media (max-width: 575.98px) {
            body {
                padding: 18px;
                display: block;
            }
            .verification-container {
                padding: 22px;
                margin: 24px auto;
            }
            .otp-grid {
                gap: 8px;
            }
            .otp-digit {
                height: 52px;
                font-size: 20px;
                border-radius: 12px;
            }
            .otp-capture {
                height: 52px;
            }
            .otp-actions {
                flex-direction: column;
                align-items: stretch;
            }
        }
    </style>
</head>
<body>
    <div class="row justify-content-center">
        <div class="col-lg-12">
            <div class="container">
                <div class="verification-container">
                    <div class="logo-section">
                        <h2>Verifikasi OTP</h2>
                        <p>Masukkan kode yang dikirim ke email Anda</p>
                    </div>

                    @if(session('info'))
                        <div class="alert alert-info alert-dismissible fade show" role="alert">
                            <i class="bi bi-info-circle me-2"></i>
                            {{ session('info') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            @foreach($errors->all() as $error)
                                {{ $error }}
                            @endforeach
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form action="{{ route('otp.verify') }}" method="POST">
                        @csrf

                        <input type="hidden" name="token" value="{{ $token }}">

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <div class="email-display">
                                <i class="bi bi-envelope me-2"></i>
                                {{ $email }}
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Kode Verifikasi</label>
                            <div class="otp-stack" id="otpStack">
                                <input
                                    type="text"
                                    id="otp_code"
                                    name="otp_code"
                                    class="otp-capture"
                                    inputmode="numeric"
                                    pattern="[0-9]*"
                                    maxlength="6"
                                    autocomplete="one-time-code"
                                    required
                                    value="{{ old('otp_code') }}"
                                    aria-label="OTP Code"
                                >
                                <div class="otp-grid" id="otpGrid" aria-hidden="true">
                                    @for($i = 0; $i < 6; $i++)
                                        <input
                                            type="text"
                                            class="otp-digit"
                                            inputmode="numeric"
                                            pattern="[0-9]*"
                                            maxlength="1"
                                            autocomplete="off"
                                            tabindex="-1"
                                            readonly
                                            aria-hidden="true"
                                            data-otp-index="{{ $i }}"
                                        >
                                    @endfor
                                </div>
                            </div>
                            @error('otp_code')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                            <div class="otp-help">
                                Gunakan 6 digit angka. Kamu bisa paste kode OTP sekaligus.
                            </div>
                        </div>

                        <div class="countdown">
                            <i class="bi bi-clock me-2"></i>
                            Kode berlaku hingga: {{ \Carbon\Carbon::parse($expires_at)->format('H:i:s') }}
                        </div>

                        <div class="otp-help" id="resendHint">Kirim ulang OTP & coba lagi akan aktif setelah kode kadaluarsa.</div>

                        <div class="otp-actions">
                            <button type="button" class="btn btn-outline-secondary btn-resend btn-sm" id="btnResend" data-token="{{ $token }}" disabled>
                                <i class="bi bi-arrow-repeat me-1"></i>
                                Kirim ulang OTP
                            </button>
                            <button type="submit" class="btn btn-primary btn-verify btn-sm">
                                <i class="bi bi-shield-check me-2"></i>
                                Verifikasi
                            </button>
                        </div>
                        <div class="resend-status mt-2" id="resendStatus"></div>
                    </form>

                    <div class="text-center mt-3">
                        <small class="text-muted">
                            <i class="bi bi-question-circle me-1"></i>
                            Tidak menerima kode? Periksa folder spam atau
                            <a href="#" id="linkRetry" class="text-decoration-none retry-link is-disabled" aria-disabled="true">coba lagi</a>
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto-focus and select OTP input
        document.addEventListener('DOMContentLoaded', function() {
            const otpInput = document.getElementById('otp_code');
            const otpDigits = Array.from(document.querySelectorAll('.otp-digit'));
            const otpGrid = document.getElementById('otpGrid');
            const otpStack = document.getElementById('otpStack');

            if (otpInput && otpGrid && otpDigits.length) {
                const form = otpInput.form;

                function setAllInvalid(isInvalid) {
                    otpDigits.forEach(function(el) {
                        if (isInvalid) {
                            el.classList.add('is-invalid');
                        } else {
                            el.classList.remove('is-invalid');
                        }
                    });
                }

                function fillDigitsFromValue(value) {
                    const cleaned = (value || '').replace(/[^0-9]/g, '').slice(0, 6);
                    otpInput.value = cleaned;
                    otpDigits.forEach(function(el, idx) {
                        el.value = cleaned[idx] || '';
                    });
                    return cleaned;
                }

                fillDigitsFromValue(otpInput.value || '');

                setAllInvalid({{ $errors->has('otp_code') ? 'true' : 'false' }});

                otpInput.addEventListener('input', function() {
                    setAllInvalid(false);
                    const cleaned = fillDigitsFromValue(this.value);
                    if (cleaned.length === 6) {
                        form.submit();
                    }
                });

                otpInput.addEventListener('paste', function(e) {
                    const pastedData = (e.clipboardData || window.clipboardData).getData('text');
                    const numericData = (pastedData || '').replace(/[^0-9]/g, '').slice(0, 6);
                    if (!numericData.length) return;
                    e.preventDefault();
                    setAllInvalid(false);
                    const cleaned = fillDigitsFromValue(numericData);
                    if (cleaned.length === 6) {
                        form.submit();
                    }
                });

                if (otpStack) {
                    otpStack.addEventListener('click', function() {
                        otpInput.focus();
                    });
                }

                setTimeout(function() {
                    otpInput.focus();
                    otpInput.select();
                }, 50);
            }

            // Countdown timer
            let expiresAt = new Date('{{ \Carbon\Carbon::parse($expires_at)->toISOString() }}');
            const countdownElement = document.querySelector('.countdown');

            const btnResend = document.getElementById('btnResend');
            const resendStatus = document.getElementById('resendStatus');
            const linkRetry = document.getElementById('linkRetry');
            const resendHint = document.getElementById('resendHint');
            let isExpired = false;
            let countdownTimerId = null;

            function setExpiredUI(expired) {
                isExpired = !!expired;
                if (btnResend) btnResend.disabled = !isExpired;
                if (linkRetry) {
                    linkRetry.setAttribute('aria-disabled', isExpired ? 'false' : 'true');
                    if (isExpired) {
                        linkRetry.classList.remove('is-disabled');
                    } else {
                        linkRetry.classList.add('is-disabled');
                    }
                }
                if (resendHint) {
                    resendHint.textContent = isExpired
                        ? 'Kode sudah kadaluarsa. Kamu bisa kirim ulang OTP sekarang.'
                        : 'Kirim ulang OTP & coba lagi akan aktif setelah kode kadaluarsa.';
                }
            }

            function setResendStatus(message, type) {
                if (!resendStatus) return;
                resendStatus.textContent = message || '';
                resendStatus.classList.remove('error', 'success');
                if (type) resendStatus.classList.add(type);
            }

            function resetOtpInputs() {
                if (otpDigits.length) {
                    otpDigits.forEach(function(el) {
                        el.value = '';
                        el.classList.remove('is-invalid');
                    });
                }
                if (otpInput) {
                    otpInput.value = '';
                    otpInput.focus();
                    otpInput.select();
                }
            }

            function updateCountdown() {
                const now = new Date();
                const diff = expiresAt - now;

                if (diff <= 0) {
                    setExpiredUI(true);
                    countdownElement.innerHTML = '<i class="bi bi-x-circle me-2 text-danger"></i><span class="text-danger">Kode sudah kadaluarsa</span>';
                    countdownElement.classList.add('border-danger');
                    return;
                }

                setExpiredUI(false);

                const minutes = Math.floor(diff / 60000);
                const seconds = Math.floor((diff % 60000) / 1000);

                countdownElement.innerHTML = `
                    <i class="bi bi-clock me-2"></i>
                    Kode berlaku hingga: ${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}
                `;

                countdownTimerId = setTimeout(updateCountdown, 1000);
            }

            if (linkRetry) {
                linkRetry.addEventListener('click', function(e) {
                    e.preventDefault();
                    if (!isExpired) return;
                    window.location.reload();
                });
            }

            updateCountdown();

            if (btnResend) {
                btnResend.addEventListener('click', async function() {
                    const token = this.getAttribute('data-token') || '';
                    if (!token) {
                        setResendStatus('Token tidak valid.', 'error');
                        return;
                    }

                    if (!isExpired) {
                        return;
                    }

                    this.disabled = true;
                    setResendStatus('Mengirim OTP baru...', null);

                    try {
                        const res = await fetch('{{ route('otp.resend') }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({ token: token })
                        });

                        const data = await res.json().catch(function() { return null; });
                        if (!res.ok || !data || !data.ok) {
                            const msg = (data && data.message) ? data.message : 'Gagal resend OTP.';
                            setResendStatus(msg, 'error');
                            return;
                        }

                        if (data.expires_at) {
                            expiresAt = new Date(data.expires_at);
                        } else {
                            expiresAt = new Date(Date.now() + 60 * 1000);
                        }

                        countdownElement.classList.remove('border-danger');
                        setResendStatus(data.message || 'OTP baru sudah dikirim.', 'success');
                        resetOtpInputs();

                        setExpiredUI(false);
                        if (countdownTimerId) {
                            clearTimeout(countdownTimerId);
                            countdownTimerId = null;
                        }
                        updateCountdown();

                    } catch (e) {
                        setResendStatus('Terjadi kesalahan jaringan. Silakan coba lagi.', 'error');
                    } finally {
                        this.disabled = !isExpired;
                    }
                });
            }
        });
    </script>
</body>
</html>
