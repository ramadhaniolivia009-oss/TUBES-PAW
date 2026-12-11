<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Mood Station Cafe — Masuk</title>
    <link rel="stylesheet" href="{{ asset('css/moods-auth.css') }}">
</head>
<body>
    <div class="ms-auth-shell">
        <div class="ms-card">
            <img src="{{ asset('images/moods-logo.png') }}" alt="Logo" class="ms-logo-sm">

            <p class="ms-greeting-orange">Hai! 👋</p>
            <p class="ms-subtitle">Selamat datang kembali, masuk ke akun Anda.</p>

            @if ($errors->any())
                <p style="color:#dc2626;font-size:13px;">{{ $errors->first() }}</p>
            @endif

            <form method="POST" action="{{ route('auth.login') }}">
                @csrf

                <div class="ms-input-group">
                    <input class="ms-input" type="email" name="email" placeholder="Email" value="{{ old('email') }}" required>
                </div>

                <div class="ms-input-group">
                    <input class="ms-input" type="password" name="password" placeholder="Password" required>
                </div>

                <button type="submit" class="ms-btn-primary">Masuk</button>
            </form>

            <div style="text-align:right;">
                <a href="{{ route('auth.screen', ['screen' => 'reset']) }}" class="ms-link-orange">Lupa kata sandi?</a>
            </div>

            <div class="ms-divider">Atau lanjutkan dengan</div>
            <button type="button" class="ms-social-btn">Lanjutkan dengan Google</button>
            <button type="button" class="ms-social-btn">Lanjutkan dengan Apple</button>
        </div>
    </div>
</body>
</html>