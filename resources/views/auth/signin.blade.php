<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mood Station Cafe — Masuk</title>
    <link rel="stylesheet" href="{{ asset('css/moods-auth.css') }}">
</head>
<body>
    <div class="ms-auth-shell">
        <div class="ms-card">
            <img src="{{ asset('images/moods-logo.png') }}" alt="Logo" class="ms-logo-sm">

            <p class="ms-greeting-orange">Hai! 👋</p>
            <p class="ms-subtitle">Selamat datang kembali, masuk ke akun Anda.</p>

            @if (session('status'))
                <p style="color:#087443;font-size:13px;">
                    {{ session('status') }}
                </p>
            @endif

            @if ($errors->any())
                <div style="color:#dc2626;font-size:13px;margin-bottom:12px;">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('auth.login') }}">
                @csrf

                <div class="ms-input-group">

                  <input
    type="text"
    name="email"
    class="ms-input"
    placeholder="Email"
    value="{{ old('email') }}"
    autocomplete="email"
    required
>

                </div>

                <div class="ms-input-group">
                    <input
                        class="ms-input"
                        type="password"
                        name="password"
                        placeholder="Password"
                        autocomplete="current-password"
                        required
                    >
                </div>

                <button type="submit" class="ms-btn-primary">Masuk</button>
            </form>

            <div style="text-align:right;">
                <a href="{{ route('auth.screen', ['screen' => 'reset']) }}" class="ms-link-orange">
                    Lupa kata sandi?
                </a>
            </div>

            <div class="ms-divider">Atau lanjutkan dengan</div>

            <button type="button" class="ms-social-btn">Lanjutkan dengan Google</button>
            <button type="button" class="ms-social-btn">Lanjutkan dengan Apple</button>

            <p class="ms-subtitle">
                Belum punya akun?
                <a href="{{ route('auth.screen', ['screen' => 'signup']) }}">Daftar</a>
            </p>
        </div>
    </div>
</body>
</html>