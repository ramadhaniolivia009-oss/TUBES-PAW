<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mood Station Cafe - Customer</title>
    <link rel="stylesheet" href="{{ asset('css/moods-auth.css') }}">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f4f6f5;
            font-family: Arial, sans-serif;
            color: #26332f;
        }

        .customer-app {
            width: 100%;
            max-width: 430px;
            min-height: 100vh;
            margin: auto;
            background: #fff;
            padding-bottom: 85px;
        }

        .customer-header {
            padding: 22px 20px;
            background: #07594c;
            color: white;
            border-radius: 0 0 22px 22px;
        }

        .customer-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .customer-brand {
            font-size: 18px;
            font-weight: bold;
        }

        .customer-greeting {
            margin-top: 25px;
        }

        .customer-greeting h2 {
            font-size: 21px;
            margin: 0 0 7px;
        }

        .customer-greeting p {
            font-size: 12px;
            opacity: .85;
        }

        .customer-content {
            padding: 20px;
        }

        .customer-qr {
            background: #e8f4ef;
            padding: 20px;
            border-radius: 15px;
            text-align: center;
            margin-bottom: 24px;
        }

        .customer-qr .qr-icon {
            font-size: 35px;
        }

        .customer-qr h3 {
            margin: 10px 0 5px;
            font-size: 17px;
        }

        .customer-qr p {
            font-size: 11px;
            color: #718079;
        }

        .customer-qr button {
            background: #07594c;
            color: white;
            border: none;
            border-radius: 8px;
            padding: 12px 20px;
            margin-top: 8px;
            font-weight: bold;
        }

        .customer-section-title {
            font-size: 16px;
            margin-bottom: 13px;
        }

        .customer-categories {
            display: flex;
            gap: 10px;
            margin-bottom: 25px;
        }

        .customer-category {
            flex: 1;
            background: #f4f6f5;
            padding: 15px 5px;
            border-radius: 10px;
            text-align: center;
            font-size: 11px;
        }

        .customer-category span {
            display: block;
            font-size: 24px;
            margin-bottom: 7px;
        }

        .customer-info {
            background: #fafafa;
            border: 1px solid #edf0ee;
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 12px;
        }

        .customer-info strong {
            font-size: 13px;
        }

        .customer-info p {
            font-size: 11px;
            color: #7b8580;
        }

        .customer-bottom {
            position: fixed;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 100%;
            max-width: 430px;
            height: 65px;
            background: white;
            border-top: 1px solid #eee;
            display: flex;
            justify-content: space-around;
            align-items: center;
        }

        .customer-bottom a {
            text-decoration: none;
            text-align: center;
            color: #7b8580;
            font-size: 10px;
        }

        .customer-bottom span {
            display: block;
            font-size: 20px;
            margin-bottom: 4px;
        }

        .customer-bottom a.active {
            color: #07594c;
            font-weight: bold;
        }

        @media (min-width: 600px) {
            .customer-app {
                margin-top: 20px;
                margin-bottom: 20px;
                border-radius: 14px;
                overflow: hidden;
            }

            .customer-bottom {
                bottom: 20px;
            }
        }
    </style>
</head>

<body>

<div class="customer-app">

    <header class="customer-header">

        <div class="customer-top">
            <div class="customer-brand">Mood Station Cafe</div>

            <form method="POST" action="{{ route('auth.logout') }}">
                @csrf
                <button type="submit"
                    style="background:white;color:#07594c;border:0;padding:8px 12px;border-radius:7px;">
                    Logout
                </button>
            </form>
        </div>

        <div class="customer-greeting">
            <h2>Halo, {{ $user->name }}! 👋</h2>
            <p>Selamat datang di Mood Station Cafe.</p>
        </div>

    </header>

    <main class="customer-content">

        <section class="customer-qr">
            <div class="qr-icon">📱</div>
            <h3>Pesan dari Meja Anda</h3>
            <p>Scan QR Code yang tersedia di meja untuk mulai memesan.</p>

            <button type="button">Scan QR Meja</button>
        </section>

        <section>
            <h3 class="customer-section-title">Kategori Menu</h3>

            <div class="customer-categories">
                <div class="customer-category">
                    <span>🍜</span>
                    Makanan
                </div>

                <div class="customer-category">
                    <span>☕</span>
                    Minuman
                </div>

                <div class="customer-category">
                    <span>🍰</span>
                    Dessert
                </div>
            </div>
        </section>

        <section>
            <h3 class="customer-section-title">Informasi Akun</h3>

            <div class="customer-info">
                <strong>{{ $user->name }}</strong>
                <p>{{ $user->email }}</p>
                <small>Customer Mood Station Cafe</small>
            </div>
        </section>

        <section>
            <h3 class="customer-section-title">Pesanan Saya</h3>

            <div class="customer-info">
                <strong>Belum ada pesanan</strong>
                <p>Pesanan yang kamu buat akan muncul di sini.</p>
            </div>
        </section>

    </main>

    <nav class="customer-bottom">
        <a href="#" class="active">
            <span>⌂</span>Beranda
        </a>

        <a href="#">
            <span>☷</span>Menu
        </a>

        <a href="#">
            <span>▤</span>Pesanan
        </a>

        <a href="#">
            <span>♙</span>Profil
        </a>
    </nav>

</div>

</body>
</html>