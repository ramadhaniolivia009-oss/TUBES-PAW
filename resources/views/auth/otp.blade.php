<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Moods Station — Kode Verifikasi</title>
    <link rel="stylesheet" href="{{ asset('css/moods-auth.css') }}">
</head>
<body>
    <div class="ms-auth-shell">
        <div class="ms-card">

            <a href="{{ route('auth.screen', ['screen' => 'phone']) }}" class="ms-back-btn">←</a>

            <h1 class="ms-title">Masukkan kode verifikasi</h1>

            <p class="ms-subtitle">
                Masukkan kode verifikasi yang dikirimkan ke nomor ponsel Anda.
            </p>

            @if (session('status'))
                <p style="color:#094c42;font-size:13px;">
                    {{ session('status') }}
                </p>
            @endif

            <div class="ms-otp-row">
                @for ($i = 1; $i <= 5; $i++)
                    <input
                        class="ms-otp-box {{ $i === 1 ? 'is-active' : '' }}"
                        type="text"
                        maxlength="1"
                        inputmode="numeric"
                        placeholder="_"
                        disabled
                    >
                @endfor
            </div>

            <p class="ms-subtitle" style="margin-top:16px;">
                Fitur verifikasi OTP akan dihubungkan setelah route dan proses verifikasinya tersedia.
            </p>

            <div class="ms-keypad">
                @foreach ([1,2,3,4,5,6,7,8,9,'*',0,'⌫'] as $key)
                    <button type="button" class="ms-key">{{ $key }}</button>
                @endforeach
            </div>

        </div>
    </div>
</body>
</html>