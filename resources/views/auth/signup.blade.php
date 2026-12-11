<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Mood Station Cafe — Daftar</title>
    <link rel="stylesheet" href="{{ asset('css/moods-auth.css') }}">
</head>
<body>
    <div class="ms-auth-shell">
        <div class="ms-card">
            <img src="{{ asset('images/moods-logo.png') }}" alt="Logo" class="ms-logo-sm">

            <h1 class="ms-title">Mood Station Cafe</h1>
            <p class="ms-subtitle">Kelola inventaris, stok, dan pemesanan dalam satu platform terpusat.</p>

            @if ($errors->any())
                <p style="color:#dc2626;font-size:13px;">{{ $errors->first() }}</p>
            @endif

            <form method="POST" action="{{ route('auth.register') }}">
                @csrf

                <div class="ms-input-group">
                    <input class="ms-input" type="text" name="name" placeholder="Username" value="{{ old('name') }}" required>
                </div>

                <div class="ms-input-group">
                    <input class="ms-input" type="email" name="email" placeholder="Email" value="{{ old('email') }}" required>
                </div>

                <div class="ms-input-group">
                    <input class="ms-input" type="password" name="password" placeholder="Password" required>
                </div>

                <input type="hidden" name="role" value="customer">

                <button type="submit" class="ms-btn-primary">Lanjutkan</button>
            </form>

            <div class="ms-divider">Atau lanjutkan dengan</div>
            <button type="button" class="ms-social-btn">Lanjutkan dengan Google</button>
            <button type="button" class="ms-social-btn">Lanjutkan dengan Apple</button>
        </div>
    </div>
</body>
</html>