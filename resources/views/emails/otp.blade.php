<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Mã OTP - The Library</title>
</head>
<body style="margin:0;padding:0;background:#f4f6f8;font-family:Arial,Helvetica,sans-serif;">
  <table width="100%" cellpadding="0" cellspacing="0" role="presentation">
    <tr>
      <td align="center" style="padding:28px 16px;">
        <table width="620" cellpadding="0" cellspacing="0" role="presentation" style="background:#ffffff;border-radius:10px;overflow:hidden;box-shadow:0 8px 24px rgba(11,22,34,0.06);">
          <tr>
            <td style="background:linear-gradient(90deg,#1a2a3a,#274055);padding:18px 24px;color:#fff;">
              <h2 style="margin:0;font-size:20px;letter-spacing:0.2px;">The Library</h2>
              <p style="margin:6px 0 0;font-size:13px;opacity:0.9;">Mã xác thực của bạn</p>
            </td>
          </tr>

          <tr>
            <td style="padding:28px 24px;">
              <p style="margin:0 0 14px;color:#333;font-size:15px;">Xin chào,</p>
              @php $purpose = $purpose ?? 'reset'; @endphp
              @if($purpose === 'register')
                <p style="margin:0 0 18px;color:#555;font-size:14px;">Cảm ơn bạn đã đăng ký tài khoản tại The Library. Vui lòng dùng mã xác thực dưới đây để hoàn tất đăng ký trong vòng <strong>{{ $minutes }} phút</strong>:</p>
              @else
                <p style="margin:0 0 18px;color:#555;font-size:14px;">Bạn vừa yêu cầu mã xác thực để đặt lại mật khẩu. Vui lòng dùng mã dưới đây trong vòng <strong>{{ $minutes }} phút</strong>:</p>
              @endif

              <div style="display:block;margin:0 auto 18px;max-width:320px;text-align:center;padding:18px;border-radius:8px;background:linear-gradient(180deg,#f8fafc,#ffffff);border:1px solid #eef3f6;">
                <span style="display:inline-block;font-size:32px;letter-spacing:4px;font-weight:700;color:#1a2a3a;">{{ $otp }}</span>
              </div>

              <p style="margin:0 0 6px;color:#666;font-size:13px;">Nếu bạn không yêu cầu mã này, hãy bỏ qua email này. Mọi thắc mắc liên hệ <a href="mailto:nhasachtb102@gmail.com">nhasachtb102@gmail.com</a>.</p>
              <p style="margin:14px 0 0;color:#888;font-size:12px;">Cảm ơn bạn, <br>The Library</p>
            </td>
          </tr>

          <tr>
            <td style="background:#fbfcfd;padding:12px 24px;text-align:center;color:#9aa6b0;font-size:12px;">
              <div>5 Lê Thị Nho, Q12 — TP. HCM</div>
              <div style="margin-top:6px;">© {{ date('Y') }} The Library</div>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>
