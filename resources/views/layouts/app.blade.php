<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Pesanan & Bayar') — Mood Station</title>
    <style>
        :root {
            --dark-bar: #1f2422;
            --dark-hover: #2b322f;
            --moods-green: #144d3d;
            --moods-green-hover: #0f3d30;
            --moods-soft: #e4f3ec;
            --moods-soft-text: #166543;
            --page-bg: #d9dddc;
            --card-bg: #ffffff;
            --ink: #171c1a;
            --muted: #6c7571;
            --line: #e4e8e6;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: "Inter", system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background-color: var(--page-bg);
            color: var(--ink);
        }

        .shell {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: 228px;
            background-color: var(--dark-bar);
            color: #ffffff;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            flex-shrink: 0;
        }

        .brand-box {
            padding: 18px 18px 14px;
            display: flex;
            align-items: center;
            gap: 11px;
        }

        .brand-logo {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #1b6b52 0%, #268466 55%, #d9822b 100%);
            display: grid;
            place-items: center;
            flex-shrink: 0;
            box-shadow: inset 0 0 0 1.5px rgba(255, 255, 255, 0.2);
        }

        .brand-title {
            margin: 0;
            font-size: 0.92rem;
            font-weight: 700;
            line-height: 1.2;
            color: #ffffff;
        }

        .brand-sub {
            display: block;
            margin-top: 2px;
            font-size: 0.72rem;
            color: #9aa39f;
        }

        .side-nav {
            padding: 8px 12px;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .side-link {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 11px 16px;
            border-radius: 999px;
            text-decoration: none;
            color: #c5cdc9;
            font-size: 0.82rem;
            font-weight: 500;
            transition: background-color 0.15s ease, color 0.15s ease;
        }

        .side-link svg {
            width: 16px;
            height: 16px;
            flex-shrink: 0;
            stroke: currentColor;
            fill: none;
            stroke-width: 1.8;
        }

        .side-link:hover {
            background-color: var(--dark-hover);
            color: #ffffff;
        }

        .side-link.is-active {
            background-color: var(--moods-green);
            color: #ffffff;
            font-weight: 700;
            border-radius: 999px;
        }

        .sidebar-bottom {
            padding: 14px 18px;
            border-top: 1px solid rgba(255, 255, 255, 0.07);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .user-avatar {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background-color: #2e3532;
            color: #d5dcd9;
            display: grid;
            place-items: center;
            flex-shrink: 0;
        }

        .user-avatar svg {
            width: 15px;
            height: 15px;
            stroke: currentColor;
            fill: none;
            stroke-width: 1.8;
        }

        .user-name {
            font-size: 0.76rem;
            font-weight: 600;
            color: #e6ece9;
            line-height: 1.25;
        }

        .user-role {
            font-size: 0.68rem;
            color: #8f9894;
            line-height: 1.25;
        }

        /* Main & Topbar */
        .main-col {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
        }

        .topbar {
            background-color: var(--dark-bar);
            color: #ffffff;
            padding: 20px 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            flex-wrap: wrap;
        }

        .topbar-heading {
            margin: 0;
            font-size: 1.32rem;
            font-weight: 700;
            letter-spacing: -0.015em;
            color: #ffffff;
        }

        .topbar-desc {
            margin: 4px 0 0;
            font-size: 0.76rem;
            color: #9ea7a3;
        }

        .search-box {
            display: flex;
            align-items: center;
            gap: 8px;
            background-color: #ffffff;
            border-radius: 999px;
            padding: 8px 14px;
            width: 245px;
        }

        .search-box svg {
            width: 15px;
            height: 15px;
            color: #7c8581;
            flex-shrink: 0;
            stroke: currentColor;
            fill: none;
            stroke-width: 2;
        }

        .search-box input {
            border: none;
            outline: none;
            background: transparent;
            width: 100%;
            font-size: 0.78rem;
            color: var(--ink);
        }

        .search-box input::placeholder {
            color: #8a938f;
        }

        .page-body {
            padding: 22px 28px;
        }

        /* Buttons & Alerts */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 8px 14px;
            border-radius: 8px;
            font-size: 0.78rem;
            font-weight: 600;
            text-decoration: none;
            border: 1px solid transparent;
            cursor: pointer;
            transition: background-color 0.15s ease, border-color 0.15s ease;
        }

        .btn svg {
            width: 14px;
            height: 14px;
            stroke: currentColor;
            fill: none;
            stroke-width: 1.9;
        }

        .btn-emerald {
            background-color: var(--moods-green);
            color: #ffffff;
        }

        .btn-emerald:hover {
            background-color: var(--moods-green-hover);
        }

        .btn-light {
            background-color: #ffffff;
            color: var(--ink);
            border-color: #d6dbd9;
        }

        .btn-light:hover {
            border-color: #aeb6b2;
            background-color: #f8faf9;
        }

        .btn-sm {
            padding: 5px 10px;
            font-size: 0.74rem;
        }

        .notice {
            padding: 11px 15px;
            border-radius: 10px;
            margin-bottom: 16px;
            font-size: 0.8rem;
        }

        .notice-ok {
            background-color: var(--moods-soft);
            color: var(--moods-soft-text);
            border: 1px solid #bce0cf;
        }

        .notice-err {
            background-color: #fef3f2;
            color: #912018;
            border: 1px solid #fecdca;
        }

        @media (max-width: 920px) {
            .shell {
                flex-direction: column;
            }
            .sidebar {
                width: 100%;
            }
            .search-box {
                width: 100%;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="shell">
        <aside class="sidebar">
            <div>
                <div class="brand-box">
                    <div class="brand-logo" aria-hidden="true">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path d="M5 14.5V10.5C5 8.8 6.3 7.5 8 7.5C9.1 7.5 10.1 8.1 10.6 9C11.1 8.1 12.1 7.5 13.2 7.5C14.9 7.5 16.2 8.8 16.2 10.5V14.5" stroke="#f28b30" stroke-width="2.2" stroke-linecap="round"/>
                            <path d="M10.6 9V14.5" stroke="#f28b30" stroke-width="2.2" stroke-linecap="round"/>
                            <text x="12" y="20.2" text-anchor="middle" fill="#ffffff" font-size="4.2" font-weight="700" font-family="sans-serif">Mood Station</text>
                        </svg>
                    </div>
                    <div>
                        <p class="brand-title">Mood Station</p>
                        <span class="brand-sub">Admin Cafe</span>
                    </div>
                </div>

                <nav class="side-nav">
                    <a href="{{ route('orders.index') }}" class="side-link">
                        <svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1"></rect><rect x="14" y="3" width="7" height="7" rx="1"></rect><rect x="14" y="14" width="7" height="7" rx="1"></rect><rect x="3" y="14" width="7" height="7" rx="1"></rect></svg>
                        <span>Dashboard</span>
                    </a>
                    <a href="{{ route('orders.index') }}" class="side-link is-active">
                        <svg viewBox="0 0 24 24"><path d="M4 3h16v18l-3-2-2.5 2L12 19l-2.5 2L7 19l-3 2V3z"></path><path d="M8 8h8"></path><path d="M8 12h6"></path></svg>
                        <span>Pesanan &amp; Bayar</span>
                    </a>
                    <a href="{{ route('orders.index', ['service_type' => 'dine-in']) }}" class="side-link">
                        <svg viewBox="0 0 24 24"><path d="M3 2v7c0 1.1.9 2 2 2h4a2 2 0 0 0 2-2V2"></path><path d="M7 2v20"></path><path d="M21 15V2v0a5 5 0 0 0-5 5v6c0 1.1.9 2 2 2h3Zm0 0v7"></path></svg>
                        <span>Menu Cafe</span>
                    </a>
                    <a href="{{ route('orders.index', ['service_type' => 'pick-up']) }}" class="side-link">
                        <svg viewBox="0 0 24 24"><path d="M5 10h14"></path><path d="M6 10v9"></path><path d="M18 10v9"></path><path d="M4 14h16"></path><path d="M7 6h10l1 4H6l1-4z"></path></svg>
                        <span>Kategori &amp; Meja</span>
                    </a>
                    <a href="{{ route('orders.index') }}" class="side-link">
                        <svg viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M22 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                        <span>User &amp; Akun</span>
                    </a>
                </nav>
            </div>

            <div class="sidebar-bottom">
                <div class="user-avatar" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><path d="M20 21a8 8 0 0 0-16 0"></path><circle cx="12" cy="7" r="4"></circle></svg>
                </div>
                <div>
                    <div class="user-name">Admin Kasir</div>
                    <div class="user-role">Admin Moods Station</div>
                </div>
            </div>
        </aside>

        <div class="main-col">
            <header class="topbar">
                <div>
                    <h1 class="topbar-heading">@yield('heading', 'Pesanan & Bayar')</h1>
                    <p class="topbar-desc">@yield('subheading', 'Kelola pesanan masuk, tipe layanan dine-in/pick-up, dan rincian item pesanan.')</p>
                </div>

                <form method="GET" action="{{ route('orders.index') }}" class="search-box">
                    @if (request()->filled('service_type'))
                        <input type="hidden" name="service_type" value="{{ request('service_type') }}">
                    @endif
                    @if (request()->filled('status'))
                        <input type="hidden" name="status" value="{{ request('status') }}">
                    @endif
                    <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"></circle><path d="m21 21-4.35-4.35"></path></svg>
                    <input
                        type="search"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari pesanan atau menu..."
                    >
                </form>
            </header>

            <main class="page-body">
                @if (session('success'))
                    <div class="notice notice-ok">{{ session('success') }}</div>
                @endif

                @if ($errors->any())
                    <div class="notice notice-err">
                        <strong>Periksa kembali input berikut:</strong>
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