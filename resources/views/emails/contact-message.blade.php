<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan Baru dari Website SDN 1 Banjaran</title>
    <style>
        body { margin: 0; padding: 0; background-color: #f4f6f8; font-family: Arial, sans-serif; color: #333; }
        .wrapper { max-width: 600px; margin: 32px auto; background: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
        .header { background-color: #1a5276; padding: 28px 32px; text-align: center; }
        .header h1 { margin: 0; color: #ffffff; font-size: 20px; font-weight: 700; }
        .header p { margin: 6px 0 0; color: #aed6f1; font-size: 13px; }
        .body { padding: 32px; }
        .badge { display: inline-block; background-color: #d4efdf; color: #1e8449; font-size: 12px; font-weight: 600; padding: 4px 12px; border-radius: 20px; margin-bottom: 24px; text-transform: uppercase; letter-spacing: 0.5px; }
        .field { margin-bottom: 18px; }
        .field-label { font-size: 11px; font-weight: 700; color: #888; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 4px; }
        .field-value { font-size: 15px; color: #222; }
        .message-box { background-color: #f8f9fa; border-left: 4px solid #1a5276; border-radius: 4px; padding: 16px 18px; font-size: 15px; line-height: 1.7; color: #333; margin-top: 4px; white-space: pre-wrap; }
        .divider { border: none; border-top: 1px solid #eee; margin: 24px 0; }
        .footer { background-color: #f4f6f8; padding: 20px 32px; text-align: center; }
        .footer p { margin: 0; font-size: 12px; color: #999; line-height: 1.6; }
        .footer a { color: #1a5276; text-decoration: none; }
        .reply-note { background-color: #eaf4fb; border-radius: 6px; padding: 12px 16px; font-size: 13px; color: #2471a3; margin-top: 24px; }
        .reply-note strong { font-weight: 700; }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="header">
            <h1>SDN 1 Banjaran</h1>
            <p>Pesan Baru dari Formulir Kontak Website</p>
        </div>
        <div class="body">
            <div class="badge">{{ ucfirst($contactMessage->subjek) }}</div>

            <div class="field">
                <div class="field-label">Nama Pengirim</div>
                <div class="field-value">{{ $contactMessage->nama }}</div>
            </div>

            <div class="field">
                <div class="field-label">Email Pengirim</div>
                <div class="field-value">
                    <a href="mailto:{{ $contactMessage->email }}" style="color:#1a5276;">{{ $contactMessage->email }}</a>
                </div>
            </div>

            @if($contactMessage->telepon)
            <div class="field">
                <div class="field-label">Nomor Telepon</div>
                <div class="field-value">{{ $contactMessage->telepon }}</div>
            </div>
            @endif

            <div class="field">
                <div class="field-label">Waktu Dikirim</div>
                <div class="field-value">{{ $contactMessage->created_at->locale('id')->isoFormat('dddd, D MMMM YYYY – HH:mm') }} WIB</div>
            </div>

            <hr class="divider">

            <div class="field">
                <div class="field-label">Isi Pesan</div>
                <div class="message-box">{{ $contactMessage->pesan }}</div>
            </div>

            <div class="reply-note">
                <strong>Balas langsung</strong> — Klik tombol <em>Reply</em> di email Anda untuk membalas langsung ke <strong>{{ $contactMessage->email }}</strong>.
            </div>
        </div>
        <div class="footer">
            <p>
                Email ini dikirim otomatis dari website<br>
                <a href="{{ url('/') }}">{{ config('app.name') }}</a>
                &nbsp;·&nbsp;
                <a href="{{ url('/admin/contact-messages') }}">Lihat di Panel Admin</a>
            </p>
        </div>
    </div>
</body>
</html>
