<!doctype html>
<html>
<head>
    <meta charset="utf-8" />
    <title>Liên hệ từ The Library</title>
</head>
<body>
    <h2>Thông điệp liên hệ</h2>
    <p><strong>Họ và tên:</strong> {{ $name }}</p>
    <p><strong>Email:</strong> {{ $email }}</p>
    <p><strong>Nội dung:</strong></p>
    <div style="white-space: pre-wrap; border-left: 4px solid #eee; padding-left: 10px;">{{ $messageText }}</div>
<!doctype html>
<html>
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Liên hệ từ The Library</title>
</head>
<body style="margin:0; padding:0; background:#f4f6f8; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial;">
    <table width="100%" cellpadding="0" cellspacing="0" role="presentation">
        <tr>
            <td align="center" style="padding:30px 16px;">
                <table width="600" cellpadding="0" cellspacing="0" role="presentation" style="background:#ffffff; border-radius:8px; overflow:hidden; box-shadow:0 6px 18px rgba(0,0,0,0.06);">
                    <tr>
                        <td style="background: linear-gradient(90deg,#1a2a3a,#274055); padding:20px 30px; color:#fff;">
                            <h1 style="margin:0; font-size:20px; font-weight:700; letter-spacing:0.2px;">The Library</h1>
                            <p style="margin:6px 0 0; color:rgba(255,255,255,0.85); font-size:13px;">Thông báo liên hệ mới</p>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:24px 30px;">
                            <p style="margin:0 0 12px; color:#333; font-size:15px;">Bạn có một tin nhắn mới từ biểu mẫu liên hệ:</p>

                            <table width="100%" cellpadding="0" cellspacing="0" role="presentation" style="margin-top:12px;">
                                <tr>
                                    <td style="padding:10px 12px; border:1px solid #eef2f5; border-radius:6px; background:#fbfcfd;">
                                        <p style="margin:0 0 6px; font-size:13px; color:#555;"><strong>Họ & Tên:</strong> {{ $name }}</p>
                                        <p style="margin:0 0 6px; font-size:13px; color:#555;"><strong>Email:</strong> <a href="mailto:{{ $email }}" style="color:#1a73e8; text-decoration:none;">{{ $email }}</a></p>
                                        <div style="margin-top:10px; padding:12px; background:#ffffff; border:1px solid #eef2f5; border-radius:6px;">
                                            <p style="margin:0; color:#333; font-size:14px; line-height:1.5; white-space:pre-wrap;">{!! nl2br(e($messageText)) !!}</p>
                                        </div>
                                    </td>
                                </tr>
                            </table>

                            <div style="margin-top:18px; text-align:right;">
                                <a href="mailto:{{ $email }}" style="display:inline-block; padding:10px 16px; background:#1a2a3a; color:#fff; text-decoration:none; border-radius:6px; font-weight:600; font-size:13px;">Trả lời người gửi</a>
                            </div>
                        </td>
                    </tr>

                    <tr>
                        <td style="background:#f6f8fa; padding:18px 30px; text-align:center; font-size:12px; color:#7a8590;">
                            <div>The Library — 5 Lê Thị Nho, Q12, TP. HCM</div>
                            <div style="margin-top:6px;">Email: nhasachtb102@gmail.com | Điện thoại: 0902489261</div>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
