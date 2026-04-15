<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>OTP Verification - ABIFA Teknik Indonesia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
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
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            padding: 40px;
            max-width: 450px;
            width: 100%;
            border: 1px solid rgba(255, 255, 255, 0.2);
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
        .otp-input {
            font-size: 24px;
            letter-spacing: 8px;
            text-align: center;
            font-weight: 600;
            border: 2px solid #e9ecef;
            border-radius: 10px;
            padding: 15px;
            transition: all 0.3s ease;
        }
        .otp-input:focus {
            border-color: #2596be;
            box-shadow: 0 0 0 0.2rem rgba(37, 150, 190, 0.25);
            outline: none;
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
    </style>
</head>
<body>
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
                    <label for="otp_code" class="form-label">Kode Verifikasi</label>
                    <input type="text" 
                           id="otp_code" 
                           name="otp_code" 
                           class="form-control otp-input" 
                           maxlength="6" 
                           pattern="[0-9]{6}" 
                           required 
                           autocomplete="off"
                           placeholder="000000"
                           autofocus>
                    @error('otp_code')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="countdown">
                    <i class="bi bi-clock me-2"></i>
                    Kode berlaku hingga: {{ \Carbon\Carbon::parse($expires_at)->format('H:i:s') }}
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-primary btn-verify">
                        <i class="bi bi-shield-check me-2"></i>
                        Verifikasi
                    </button>
                </div>
            </form>

            <div class="text-center mt-3">
                <small class="text-muted">
                    <i class="bi bi-question-circle me-1"></i>
                    Tidak menerima kode? Periksa folder spam atau 
                    <a href="#" onclick="window.location.reload()" class="text-decoration-none">coba lagi</a>
                </small>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto-focus and select OTP input
        document.addEventListener('DOMContentLoaded', function() {
            const otpInput = document.getElementById('otp_code');
            if (otpInput) {
                otpInput.focus();
                otpInput.select();
                
                // Only allow numbers
                otpInput.addEventListener('input', function(e) {
                    this.value = this.value.replace(/[^0-9]/g, '');
                    
                    // Auto-submit when 6 digits entered
                    if (this.value.length === 6) {
                        this.form.submit();
                    }
                });
                
                // Prevent paste non-numeric
                otpInput.addEventListener('paste', function(e) {
                    e.preventDefault();
                    const pastedData = (e.clipboardData || window.clipboardData).getData('text');
                    const numericData = pastedData.replace(/[^0-9]/g, '').substring(0, 6);
                    this.value = numericData;
                    
                    if (numericData.length === 6) {
                        this.form.submit();
                    }
                });
            }
            
            // Countdown timer
            const expiresAt = new Date('{{ \Carbon\Carbon::parse($expires_at)->toISOString() }}');
            const countdownElement = document.querySelector('.countdown');
            
            function updateCountdown() {
                const now = new Date();
                const diff = expiresAt - now;
                
                if (diff <= 0) {
                    countdownElement.innerHTML = '<i class="bi bi-x-circle me-2 text-danger"></i><span class="text-danger">Kode sudah kadaluarsa</span>';
                    countdownElement.classList.add('border-danger');
                    return;
                }
                
                const minutes = Math.floor(diff / 60000);
                const seconds = Math.floor((diff % 60000) / 1000);
                
                countdownElement.innerHTML = `
                    <i class="bi bi-clock me-2"></i>
                    Kode berlaku hingga: ${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}
                `;
                
                setTimeout(updateCountdown, 1000);
            }
            
            updateCountdown();
        });
    </script>
</body>
</html>
