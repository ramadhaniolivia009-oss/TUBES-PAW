<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selamat Datang — Moods Station</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #eef1ef;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            color: #18221e;
        }
        .phone-card {
            width: 100%;
            max-width: 390px;
            background: #ffffff;
            border-radius: 24px;
            padding: 40px 28px 30px;
            text-align: center;
            box-shadow: 0 12px 32px rgba(0, 0, 0, 0.07);
        }
        .logo-img {
            width: 160px;
            height: 160px;
            border-radius: 50%;
            object-fit: cover;
            margin: 0 auto 24px;
            display: block;
        }
        h1 {
            font-size: 22px;
            margin: 0 0 8px;
            font-weight: 700;
        }
        p.subtitle {
            font-size: 13px;
            color: #6b7671;
            margin: 0 0 30px;
        }
        .btn-row {
            display: flex;
            gap: 12px;
            margin-bottom: 22px;
        }
        .btn {
            flex: 1;
            padding: 12px 16px;
            border-radius: 999px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }
        .btn-outline {
            background: #ffffff;
            color: #0c4a39;
            border: 1.5px solid #0c4a39;
        }
        .btn-solid {
            background: #0c4a39;
            color: #ffffff;
            border: 1.5px solid #0c4a39;
        }
        .admin-divider {
            border-top: 1px solid #ecefed;
            padding-top: 16px;
            margin-top: 4px;
        }
        .admin-link {
            font-size: 12px;
            color: #0c4a39;
            font-weight: 600;
            text-decoration: none;
        }
        .admin-link:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="phone-card">
        <img src="{{ asset('images/moods-logo.png') }}" alt="Mood Station Cafe" class="logo-img">

        <h1>Selamat datang di<br>Moods Station</h1>
        <p class="subtitle">Login khusus pelanggan</p>

        <div class="btn-row">
            <a href="{{ route('auth.screen', ['screen' => 'signin']) }}" class="btn btn-outline">Masuk</a>
            <a href="{{ route('auth.screen', ['screen' => 'signup']) }}" class="btn btn-solid">Daftar</a>
        </div>

        <div class="admin-divider">
            <a href="{{ route('admin.login') }}" class="admin-link">Masuk sebagai Admin Cafe (Desktop) &rarr;</a>
        </div>
    </div>
</body>
</html>