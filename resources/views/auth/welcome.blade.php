<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mood Station Cafe — Selamat Datang</title>
    <link rel="stylesheet" href="{{ asset('css/moods-auth.css') }}">
</head>
<body>
    <div class="ms-auth-shell">
        <div class="ms-card ms-hero-center ms-welcome-card">

            <img src="{{ asset('images/moods-logo.png') }}"
                 alt="Mood Station Cafe"
                 class="ms-logo-circle">

            <h1 class="ms-title">Tingkatkan Pendapatan Cafe</h1>

            <p class="ms-subtitle">
                Maksimalkan efisiensi operasional dan pantau performa bisnis secara real-time.
            </p>

            <div class="ms-btn-row">
                <a href="{{ route('auth.screen', ['screen' => 'signin']) }}"
                   class="ms-btn-outline">Masuk</a>

                <a href="{{ route('auth.screen', ['screen' => 'signup']) }}"
                   class="ms-btn-primary ms-btn-pill">Daftar</a>
            </div>

        </div>
    </div>
</body>
</html>