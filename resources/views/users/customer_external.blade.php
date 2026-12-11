<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Area Customer — Moods Station</title>
    <link rel="stylesheet" href="{{ asset('css/moods-auth.css') }}">
</head>
<body>
    <div class="ms-auth-shell">
        <div class="ms-card">

            <h2 class="ms-title">Area Pelanggan (Customer)</h2>

            <p class="ms-subtitle">
                Halo, {{ auth()->user()->name }}
                ({{ auth()->user()->email }})
            </p>

            <p class="ms-subtitle">
                Role: {{ auth()->user()->role }}
            </p>

            <div style="margin-bottom:14px;">
                <a href="{{ route('admin.internal') }}" class="ms-link-orange">
                    Uji Akses Web Internal Admin (Seharusnya Ditolak 403)
                </a>
            </div>

            <form method="POST" action="{{ route('auth.logout') }}">
                @csrf

                <button type="submit" class="ms-btn-outline" style="width:100%;">
                    Logout
                </button>
            </form>

        </div>
    </div>
</body>
</html>