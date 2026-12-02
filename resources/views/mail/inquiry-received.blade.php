<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Inquiry baru</title>
</head>
<body style="margin:0;padding:0;background:#E9F0F9;font-family:Arial,Helvetica,sans-serif;color:#1F2937;">
    <div style="max-width:600px;margin:0 auto;padding:24px;">
        <div style="background:#14305B;padding:24px;">
            <p style="margin:0;color:#E9F0F9;font-size:12px;letter-spacing:1.5px;text-transform:uppercase;">
                MR Global Events &amp; Solutions
            </p>
            <h1 style="margin:8px 0 0;color:#FFFFFF;font-size:24px;line-height:1.3;">Inquiry baru</h1>
        </div>

        <div style="background:#FFFFFF;padding:24px;border:1px solid #D3DEEC;border-top:4px solid #F5821F;">
            <p style="margin:0 0 16px;font-size:15px;line-height:1.6;">
                Ada permintaan baru dari formulir kontak website.
            </p>

            <table role="presentation" style="width:100%;border-collapse:collapse;font-size:15px;line-height:1.6;">
                <tr>
                    <td style="padding:8px 0;width:110px;vertical-align:top;"><strong>Nama</strong></td>
                    <td style="padding:8px 0;vertical-align:top;">{{ $inquiry->name }}</td>
                </tr>
                <tr>
                    <td style="padding:8px 0;vertical-align:top;"><strong>WhatsApp</strong></td>
                    <td style="padding:8px 0;vertical-align:top;">{{ $inquiry->whatsapp }}</td>
                </tr>
                <tr>
                    <td style="padding:8px 0;vertical-align:top;"><strong>Email</strong></td>
                    <td style="padding:8px 0;vertical-align:top;">{{ $inquiry->email ?: 'Tidak diisi' }}</td>
                </tr>
                <tr>
                    <td style="padding:8px 0;vertical-align:top;"><strong>Layanan</strong></td>
                    <td style="padding:8px 0;vertical-align:top;">{{ $inquiry->service?->name ?: 'Tidak dipilih' }}</td>
                </tr>
                <tr>
                    <td style="padding:8px 0;vertical-align:top;"><strong>Masuk</strong></td>
                    <td style="padding:8px 0;vertical-align:top;">{{ $inquiry->created_at?->timezone(config('app.timezone'))->translatedFormat('d F Y H:i') }} WIB</td>
                </tr>
            </table>

            <div style="margin-top:20px;padding:16px;background:#E9F0F9;">
                <p style="margin:0 0 8px;"><strong>Pesan</strong></p>
                <p style="margin:0;font-size:15px;line-height:1.6;white-space:pre-line;">{{ $inquiry->message }}</p>
            </div>

            <p style="margin:24px 0 0;">
                <a href="{{ $adminUrl }}"
                   style="display:inline-block;background:#F5821F;color:#14305B;padding:12px 20px;text-decoration:none;font-weight:bold;">
                    Buka di panel admin
                </a>
            </p>
        </div>

        <p style="margin:16px 0 0;font-size:12px;line-height:1.6;color:#1F2937;">
            Email ini dikirim otomatis oleh website. Data inquiry hanya untuk keperluan menindaklanjuti permintaan ini.
        </p>
    </div>
</body>
</html>
