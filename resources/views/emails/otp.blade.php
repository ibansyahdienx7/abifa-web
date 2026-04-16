<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="x-apple-disable-message-reformatting">
  <title>Verifikasi Akun</title>
</head>
<body style="margin:0;padding:0;background:#f1f5f9;">
  <div style="display:none;font-size:1px;color:#f1f5f9;line-height:1px;max-height:0;max-width:0;opacity:0;overflow:hidden;">Kode verifikasi ABIFA: {{ $kodeOtp }}</div>

  <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;width:100%;background:#f1f5f9;">
    <tr>
      <td align="center" style="padding:28px 16px;">
        <table role="presentation" width="560" cellpadding="0" cellspacing="0" style="border-collapse:separate;border-spacing:0;width:100%;max-width:560px;">
          <tr>
            <td style="padding:0;">
              <div style="background:linear-gradient(135deg,#2596be 0%,#1a7fa0 100%);border-radius:18px 18px 0 0;padding:22px 24px;color:#ffffff;font-family:Segoe UI,Tahoma,Geneva,Verdana,sans-serif;">
                <div style="font-size:13px;opacity:0.92;letter-spacing:0.4px;">ABIFA Teknik Indonesia</div>
                <div style="font-size:20px;font-weight:800;line-height:1.3;margin-top:6px;">Verifikasi Akun</div>
              </div>
            </td>
          </tr>
          <tr>
            <td style="background:#ffffff;border-radius:0 0 18px 18px;box-shadow:0 18px 40px rgba(15,23,42,0.12);padding:24px;font-family:Segoe UI,Tahoma,Geneva,Verdana,sans-serif;color:#0f172a;">
              <div style="font-size:14px;color:#475569;margin-bottom:10px;">{{ $greet }}, <strong style="color:#0f172a;">{{ $upperName }}</strong></div>
              <div style="font-size:16px;font-weight:700;margin:0 0 10px 0;">Masukkan kode OTP berikut untuk melanjutkan login:</div>

              <div style="margin:18px 0 14px 0;padding:18px 14px;background:rgba(37,150,190,0.08);border:1px solid rgba(37,150,190,0.22);border-radius:16px;text-align:center;">
                <div style="font-size:12px;color:#0f172a;opacity:0.72;letter-spacing:0.4px;margin-bottom:8px;">KODE OTP</div>
                <div style="font-size:32px;font-weight:900;letter-spacing:10px;color:#0b5c77;line-height:1;">{{ $kodeOtp }}</div>
              </div>

              <div style="font-size:13px;color:#64748b;line-height:1.6;">Kode ini berlaku selama <strong>1 menit</strong>. Jika kamu tidak merasa melakukan login, abaikan email ini.</div>

              <div style="margin-top:18px;padding:12px 14px;border-radius:14px;border:1px solid #e2e8f0;background:#f8fafc;">
                <div style="font-size:12px;color:#64748b;margin-bottom:6px;">Info keamanan</div>
                <div style="font-size:13px;color:#0f172a;">IP Address: <strong>{{ $ipAddress }}</strong></div>
              </div>

              <div style="margin-top:18px;border-top:1px solid #e2e8f0;padding-top:14px;font-size:12px;color:#94a3b8;">Email ini dikirim otomatis. Jangan bagikan OTP kepada siapa pun.</div>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>
