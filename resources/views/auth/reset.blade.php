<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Moods Station — Atur Ulang Kata Sandi</title>
    <link rel="stylesheet" href="{{ asset('css/moods-auth.css') }}">
</head>
<body>
    <div class="ms-auth-shell">
        <div class="ms-card">

            <a href="{{ route('auth.screen', ['screen' => 'signin']) }}" class="ms-back-btn">←</a>

            <h1 class="ms-title">Atur Ulang Kata Sandi</h1>

            <p class="ms-subtitle">
                Harap masukkan email yang terdaftar. Kami akan mengirimkan kode verifikasi ke email Anda.
            </p>

            @if (session('status'))
                <p style="color:#094c42;font-size:13px;">
                    {{ session('status') }}
                </p>
            @endif

            @if ($errors->any())
                <div style="color:red;font-size:13px;margin-bottom:12px;">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('auth.reset') }}">
                @csrf

                <div class="ms-input-group">
                    <input
                        class="ms-input"
                        type="email"
                        name="email"
                        placeholder="Email"
                        value="{{ old('email') }}"
                        required
                    >
                </div>

                <button type="submit" class="ms-btn-primary">
                    Konfirmasi
                </button>
            </form>

            <div class="ms-keypad">
                @foreach ([1,2,3,4,5,6,7,8,9,'*',0,'⌫'] as $key)
                    <button type="button" class="ms-key">{{ $key }}</button>
                @endforeach
            </div>

        </div>
    </div>
</body>
</html>