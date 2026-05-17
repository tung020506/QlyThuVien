<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Chào mừng tới The Library</title>
    <style>body{font-family:Arial,Helvetica,sans-serif;color:#333;background:#f4f6f8;margin:0;padding:0}</style>
</head>
<body>
  <table width="100%" cellpadding="0" cellspacing="0" role="presentation">
    <tr>
      <td align="center" style="padding:28px 16px;">
        <table width="620" cellpadding="0" cellspacing="0" role="presentation" style="background:#ffffff;border-radius:10px;overflow:hidden;box-shadow:0 8px 24px rgba(11,22,34,0.06);">
          <tr>
            <td style="background:linear-gradient(90deg,#1a2a3a,#274055);padding:18px 24px;color:#fff;">
              <h2 style="margin:0;font-size:20px;letter-spacing:0.2px;">The Library</h2>
              <p style="margin:6px 0 0;font-size:13px;opacity:0.9;">Xác nhận đăng ký</p>
            </td>
          </tr>
          <tr>
            <td style="padding:28px 24px;">
              <p style="margin:0 0 14px;color:#333;font-size:15px;">Xin chào {{ $user->name ?? 'bạn' }},</p>
              <p style="margin:0 0 18px;color:#555;font-size:14px;">Cảm ơn bạn đã đăng ký tài khoản tại The Library. Tài khoản của bạn đã được tạo thành công với email <strong>{{ $user->email }}</strong>.</p>
              <p style="margin:0 0 6px;color:#666;font-size:13px;">Bạn có thể đăng nhập tại <a href="{{ url('/') }}">The Library</a> và bắt đầu mua sắm ngay.</p>
              <p style="margin:14px 0 0;color:#888;font-size:12px;">Trân trọng,<br>The Library</p>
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
