<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hai! Masuk Admin — Moods Station</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            min-height: 100vh;
            background: #e9ecea;
            color: #18221e;
        }
        .left-panel {
            width: 38%;
            min-width: 300px;
            background: #232826;
            color: #ffffff;
            padding: 36px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .brand-row { display: flex; align-items: center; gap: 10px; }
        .brand-logo {
            width: 40px; height: 40px; border-radius: 50%;
            object-fit: cover; flex-shrink: 0;
        }
        .pill {
            display: inline-block;
            background: #f6e7d8;
            color: #9a4a12;
            font-size: 11px;
            font-weight: 700;
            padding: 5px 10px;
            border-radius: 999px;
            margin-bottom: 14px;
        }
        .left-title { font-size: 32px; line-height: 1.15; margin: 0 0 12px; }
        .left-desc { color: #b7c2bd; font-size: 13px; line-height: 1.5; margin: 0 0 22px; }
        .shift-box {
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 12px;
            padding: 12px 14px;
            font-size: 12px;
        }
        .right-panel {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }
        .login-card {
            width: 100%;
            max-width: 400px;
            background: #ffffff;
            border-radius: 18px;
            padding: 28px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.06);
        }
        .login-card h1 { margin: 0 0 6px; font-size: 24px; }
        .login-card p { margin: 0 0 20px; font-size: 13px; color: #68736e; }
        .field { margin-bottom: 14px; }
        label { display: block; font-size: 12px; font-weight: 600; margin-bottom: 6px; }
        input[type="text"], input[type="password"] {
            width: 100%;
            padding: 10px 12px;
            border-radius: 8px;
            border: 1px solid #d5dcd8;
            background: #f8faf9;
            font-size: 13px;
        }
        .err {
            background: #fdeceb;
            color: #b42318;
            border: 1px solid #f7c5c1;
            padding: 10px 12px;
            border-radius: 8px;
            font-size: 12px;
            margin-bottom: 14px;
        }
        .btn-submit {
            width: 100%;
            background: #0c4a39;
            color: #ffffff;
            border: none;
            border-radius: 999px;
            padding: 11px 16px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 8px;
        }
        .btn-submit:hover { background: #09392c; }
        .back-wrap {
            margin-top: 14px;
            text-align: center;
        }
        .back-link {
            font-size: 12px;
            color: #0c4a39;
            text-decoration: none;
            font-weight: 600;
        }
        @media (max-width: 820px) {
            body { flex-direction: column; }
            .left-panel { width: 100%; }
        }
    </style>
</head>
<body>
    <aside class="left-panel">
        <div class="brand-row">
            <img src="{{ asset('images/moods-logo.png') }}" alt="Mood Station" class="brand-logo">
            <div>
                <div style="font-weight:700; font-size:14px;">Mood Station</div>
                <div style="font-size:11px; color:#9aa5a0;">Admin Cafe</div>
            </div>
        </div>

        <div>
            <span class="pill">Akses Internal Cafe</span>
            <h2 class="left-title">Kelola Pesanan &amp; Menu Lebih Cepat</h2>
            <p class="left-desc">Pantau operasional cafe serta kelola akun admin dan pelanggan dari satu meja kerja.</p>
            <div class="shift-box">
                <div style="font-weight:700; margin-bottom:3px;">Shift Operasional Aktif</div>
                <div style="color:#b7c2bd;">Gunakan akun @moodstation_cafe.com</div>
            </div>
        </div>

        <div style="font-size:11px; color:#8d9994;">Mood Station Cafe · Sistem Manajemen Kafe</div>
    </aside>

    <main class="right-panel">
        <div class="login-card">
            <h1>Hai! Masuk Admin</h1>
            <p>Selamat datang kembali, masuk ke akun operasional Anda.</p>

            @if ($errors->any())
                <div class="err">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('admin.login.submit') }}">
                @csrf
                <div class="field">
                    <label for="email">Email</label>
                    <input id="email" type="text" inputmode="email" name="email" value="{{ old('email') }}" placeholder="okta.admin@moodstation_cafe.com" autocomplete="email" required>
                </div>

                <div class="field">
                    <label for="password">Kata Sandi</label>
                    <input id="password" type="password" name="password" placeholder="Masukkan kata sandi" autocomplete="current-password" required>
                </div>

                <div style="font-size:12px; color:#68736e; margin-bottom:6px;">
                    <label style="display:inline; font-weight:400;">
                        <input type="checkbox" name="remember" value="1" checked> Ingat sesi perangkat ini
                    </label>
                </div>

                <button type="submit" class="btn-submit">Masuk ke Panel Admin</button>
            </form>

            <div class="back-wrap">
                <a href="{{ route('home') }}" class="back-link">&larr; Kembali ke Halaman Awal (Customer)</a>
            </div>
        </div>
    </main>
</body>
</html>