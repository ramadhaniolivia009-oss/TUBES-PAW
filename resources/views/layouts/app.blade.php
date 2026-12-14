<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Pesanan & Bayar') — Mood Station</title>
    <style>
        :root {
            --sidebar-bg: #1c2220;
            --sidebar-hover: #27302d;
            --moods-green: #144d3d;
            --moods-green-dark: #0f3b2f;
            --moods-green-soft: #e6f1ed;
            --bg-canvas: #e5e8e7;
            --surface: #ffffff;
            --text-main: #18221f;
            --text-muted: #66736e;
            --border-color: #dce2df;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background-color: var(--bg-canvas);
            color: var(--text-main);
        }

        .app-shell {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 220px;
            background-color: var(--sidebar-bg);
            color: #ffffff;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            flex-shrink: 0;
        }

        .sidebar-brand {
            padding: 18px 18px 16px;
            display: flex;
            align-items: center;
            gap: 11px;
        }

        .brand-badge {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background-color: var(--moods-green);
            border: 1.5px solid rgba(255, 255, 255, 0.22);
            color: #ffffff;
            display: grid;
            place-items: center;
            font-weight: 700;
            font-size: 0.85rem;
            letter-spacing: 0.03em;
            flex-shrink: 0;
        }

        .brand-name {
            font-weight: 700;
            font-size: 0.94rem;
            margin: 0;
            line-height: 1.2;
        }

        .brand-role {
            font-size: 0.74rem;
            color: #9aa7a2;
        }

        .nav-menu {
            padding: 10px 12px;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 13px;
            border-radius: 9px;
            color: #c2ccc8;
            text-decoration: none;
            font-size: 0.84rem;
            font-weight: 500;
        }

        .nav-item:hover {
            background-color: var(--sidebar-hover);
            color: #ffffff;
        }

        .nav-item.active {
            background-color: var(--moods-green);
            color: #ffffff;
            font-weight: 600;
        }

        .nav-item.is-muted {
            opacity: 0.75;
        }

        .sidebar-footer {
            padding: 14px 18px;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 0.78rem;
            color: #cfd8d4;
        }

        .avatar-circle {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background-color: #2c3532;
            color: #dce3e0;
            display: grid;
            place-items: center;
            font-weight: 600;
            font-size: 0.76rem;
            flex-shrink: 0;
        }

        .footer-sub {
            font-size: 0.7rem;
            color: #8f9d98;
        }

        .main-area {
            flex: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .topbar {
            background-color: var(--sidebar-bg);
            color: #ffffff;
            padding: 18px 26px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }

        .topbar h1 {
            margin: 0;
            font-size: 1.28rem;
            font-weight: 700;
            color: #ffffff;
        }

        .topbar p {
            margin: 3px 0 0;
            font-size: 0.78rem;
            color: #a4b1ac;
        }

        .search-pill {
            display: flex;
            align-items: center;
            gap: 6px;
            background-color: #ffffff;
            border-radius: 999px;
            padding: 4px 6px 4px 14px;
            min-width: 240px;
        }

        .search-pill input {
            border: none;
            outline: none;
            background: transparent;
            font-size: 0.8rem;
            color: var(--text-main);
            width: 100%;
        }

        .search-btn {
            border: none;
            background-color: var(--moods-green);
            color: #ffffff;
            border-radius: 999px;
            padding: 5px 11px;
            font-size: 0.74rem;
            font-weight: 600;
            cursor: pointer;
        }

        .search-btn:hover {
            background-color: var(--moods-green-dark);
        }

        .content-wrap {
            padding: 20px 26px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 8px 14px;
            border-radius: 8px;
            font-size: 0.84rem;
            font-weight: 600;
            text-decoration: none;
            border: 1px solid transparent;
            cursor: pointer;
        }

        .btn-primary {
            background-color: var(--moods-green);
            color: #ffffff;
        }

        .btn-primary:hover {
            background-color: var(--moods-green-dark);
        }

        .btn-outline {
            background-color: #ffffff;
            color: var(--text-main);
            border-color: var(--border-color);
        }

        .btn-outline:hover {
            border-color: var(--moods-green);
            color: var(--moods-green);
        }

        .btn-danger {
            background-color: #fff5f5;
            color: #b42318;
            border-color: #fecdca;
        }

        .btn-sm {
            padding: 5px 10px;
            font-size: 0.78rem;
            border-radius: 7px;
        }

        .alert {
            padding: 11px 15px;
            border-radius: 10px;
            margin-bottom: 16px;
            font-size: 0.85rem;
        }

        .alert-success {
            background-color: var(--moods-green-soft);
            color: var(--moods-green);
            border: 1px solid #b8d6cb;
        }

        .alert-error {
            background-color: #fef3f2;
            color: #912018;
            border: 1px solid #fecdca;
        }

        @media (max-width: 900px) {
            .app-shell {
                flex-direction: column;
            }
            .sidebar {
                width: 100%;
            }
            .search-pill {
                width: 100%;
                min-width: 0;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="app-shell">
        <aside class="sidebar">
            <div>
                <div class="sidebar-brand">
                    <div class="brand-badge">MS</div>
                    <div>
                        <p class="brand-name">Mood Station</p>
                        <span class="brand-role">Admin Cafe</span>
                    </div>
                </div>

                <nav class="nav-menu">
                    <a href="{{ route('orders.index') }}" class="nav-item is-muted">
                        Dashboard
                    </a>
                    <a href="{{ route('orders.index') }}" class="nav-item active">
                        Pesanan &amp; Bayar
                    </a>
                    <a href="{{ route('orders.index', ['service_type' => 'dine-in']) }}" class="nav-item is-muted">
                        Dine-In Orders
                    </a>
                    <a href="{{ route('orders.index', ['service_type' => 'pick-up']) }}" class="nav-item is-muted">
                        Pick-Up Orders
                    </a>
                </nav>
            </div>

            <div class="sidebar-footer">
                <div class="avatar-circle">MS</div>
                <div>
                    <div><strong>Order Staff</strong></div>
                    <div class="footer-sub">Manajemen Pesanan</div>
                </div>
            </div>
        </aside>

        <div class="main-area">
            <header class="topbar">
                <div>
                    <h1>@yield('heading', 'Pesanan & Bayar')</h1>
                    <p>@yield('subheading', 'Kelola pesanan masuk, tipe layanan dine-in/pick-up, dan rincian item pesanan.')</p>
                </div>

                <form method="GET" action="{{ route('orders.index') }}" class="search-pill">
                    @if (request()->filled('service_type'))
                        <input type="hidden" name="service_type" value="{{ request('service_type') }}">
                    @endif
                    @if (request()->filled('status'))
                        <input type="hidden" name="status" value="{{ request('status') }}">
                    @endif
                    <input
                        type="search"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari pesanan atau pelanggan..."
                    >
                    <button type="submit" class="search-btn">Cari</button>
                </form>
            </header>

            <main class="content-wrap">
                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-error">
                        <strong>Ada input yang perlu diperbaiki:</strong>
                        <ul style="margin: 6px 0 0 18px; padding: 0;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>