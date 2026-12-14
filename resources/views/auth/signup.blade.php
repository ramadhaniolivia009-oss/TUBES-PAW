<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mood Station Cafe — Daftar</title>
    <link rel="stylesheet" href="{{ asset('css/moods-auth.css') }}">
</head>
<body>
    <div class="ms-auth-shell">
        <div class="ms-card">
            <img src="{{ asset('images/moods-logo.png') }}" alt="Logo" class="ms-logo-sm">

            <h1 class="ms-title">Buat Akun</h1>
            <p class="ms-subtitle">
                Daftar untuk mulai menggunakan Mood Station Cafe.
            </p>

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

            <form method="POST" action="{{ route('auth.register') }}">
                @csrf

                <div class="ms-input-group">
                    <input
                        class="ms-input"
                        type="text"
                        name="name"
                        placeholder="Nama lengkap"
                        value="{{ old('name') }}"
                        autocomplete="name"
                        required
                    >
                </div>

                <div class="ms-input-group">
                    <input
    
                        class="ms-input"
                        type="text"
                        name="email"
                        placeholder="Alamat email"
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
                        placeholder="Buat password"
                        autocomplete="new-password"
                        required
                    >
                </div>

                <input type="hidden" name="role" value="customer">

                <button type="submit" class="ms-btn-primary">
                    Lanjutkan
                </button>
            </form>

            <div class="ms-divider">Atau lanjutkan dengan</div>

            <button type="button" class="ms-social-btn">
                Lanjutkan dengan Google
            </button>

            <button type="button" class="ms-social-btn">
                Lanjutkan dengan Apple
            </button>

            <p class="ms-subtitle">
                Sudah punya akun?
                <a href="{{ route('auth.screen', ['screen' => 'signin']) }}">
                    Masuk
                </a>
            </p>
        </div>
    </div>
</body>
</html>