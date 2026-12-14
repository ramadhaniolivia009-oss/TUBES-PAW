<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Pesanan & Bayar') — Moods Station</title>
    <style>
        :root {
            --sidebar-bg: #1e2523;
            --sidebar-hover: #293330;
            --moods-green: #144d3d;
            --moods-green-dark: #0e382c;
            --moods-green-soft: #e6f1ed;
            --bg-canvas: #e9eceb;
            --surface: #ffffff;
            --text-main: #18221f;
            --text-muted: #66736e;
            --border-color: #dde3e0;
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
            width: 240px;
            background-color: var(--sidebar-bg);
            color: #ffffff;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            flex-shrink: 0;
        }

        .sidebar-brand {
            padding: 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-badge {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background-color: var(--moods-green);
            color: #ffffff;
            display: grid;
            place-items: center;
            font-weight: 700;
            font-size: 0.9rem;
        }

        .brand-name {
            font-weight: 700;
            font-size: 0.98rem;
            margin: 0;
        }

        .brand-role {
            font-size: 0.76rem;
            color: #9aa8a3;
        }

        .nav-menu {
            padding: 16px 12px;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 14px;
            border-radius: 10px;
            color: #cfd8d4;
            text-decoration: none;
            font-size: 0.9rem;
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

        .sidebar-footer {
            padding: 16px 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            font-size: 0.8rem;
            color: #b4c0bc;
        }

        .main-area {
            flex: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .topbar {
            background-color: var(--surface);
            border-bottom: 1px solid var(--border-color);
            padding: 18px 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }

        .topbar h1 {
            margin: 0;
            font-size: 1.35rem;
            color: var(--text-main);
        }

        .topbar p {
            margin: 3px 0 0;
            font-size: 0.86rem;
            color: var(--text-muted);
        }

        .content-wrap {
            padding: 24px 28px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 9px 15px;
            border-radius: 9px;
            font-size: 0.88rem;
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
            padding: 6px 11px;
            font-size: 0.8rem;
            border-radius: 8px;
        }

        .alert {
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 18px;
            font-size: 0.88rem;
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
                        <p class="brand-name">Moods Station</p>
                        <span class="brand-role">Modul Pesanan</span>
                    </div>
                </div>

                <nav class="nav-menu">
                    <a href="{{ route('orders.index') }}" class="nav-item active">
                        Pesanan &amp; Bayar
                    </a>
                </nav>
            </div>

            <div class="sidebar-footer">
                <div><strong>Anggota 4</strong></div>
                <div>Order Management</div>
            </div>
        </aside>

        <div class="main-area">
            <header class="topbar">
                <div>
                    <h1>@yield('heading', 'Manajemen Pesanan')</h1>
                    <p>@yield('subheading', 'Kelola pesanan masuk, status proses, dan rincian item pesanan.')</p>
                </div>
                <div>
                    <a href="{{ route('orders.index') }}" class="btn btn-outline btn-sm">Refresh Daftar</a>
                </div>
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