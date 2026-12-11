<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Moods Station — Siap Mulai</title>
    <link rel="stylesheet" href="{{ asset('css/moods-auth.css') }}">
</head>
<body>
    <div class="ms-auth-shell">
        <div class="ms-card ms-splash-wrap">

            <img
                src="{{ asset('images/moods-logo.png') }}"
                alt="Mood Station Cafe"
                class="ms-logo-circle"
            >

            <h1 class="ms-title">Selamat datang di Moods Station</h1>

            <p class="ms-subtitle">
                Senang bisa menyambut Anda di sini.
            </p>

            <div class="ms-splash-cta">
                @auth
                    <a
                        href="{{ auth()->user()->role === 'admin' ? route('admin.internal') : route('customer.home') }}"
                        class="ms-btn-primary"
                    >
                        Saya siap mulai!
                    </a>
                @else
                    <a href="{{ route('auth.screen', ['screen' => 'signin']) }}" class="ms-btn-primary">
                        Saya siap mulai!
                    </a>
                @endauth
            </div>

        </div>
    </div>
</body>
</html>