<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Mood Station Cafe — Nomor Telepon</title>
    <link rel="stylesheet" href="{{ asset('css/moods-auth.css') }}">
</head>
<body>
    <div class="ms-auth-shell">
        <div class="ms-card">

            <a href="{{ route('auth.screen', ['screen' => 'signup']) }}" class="ms-back-btn">←</a>

            <h1 class="ms-title">Masukkan Nomor Telepon Anda</h1>

            <p class="ms-subtitle">
                Anda akan menerima kode 4 digit untuk verifikasi nomor telepon.
            </p>

            <div class="ms-phone-box">
                <span>🇮🇩 +62</span>
                <input type="text" name="phone" placeholder="000-000-000">
            </div>

            <button type="button" class="ms-btn-primary">Kirim kode</button>

            <div class="ms-keypad">
                @foreach ([1,2,3,4,5,6,7,8,9,'*',0,'⌫'] as $key)
                    <button type="button" class="ms-key">{{ $key }}</button>
                @endforeach
            </div>

        </div>
    </div>
</body>
</html>