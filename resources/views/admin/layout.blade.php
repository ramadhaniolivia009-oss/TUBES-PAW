<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') — Moods Station</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #eef1ef;
            color: #18221e;
            display: flex;
            min-height: 100vh;
        }
        .sidebar {
            width: 240px;
            min-width: 240px;
            background: #232826;
            color: #ffffff;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 20px 14px;
        }
        .brand-box {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 4px 6px 20px;
        }
        .brand-logo {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            object-fit: cover;
            flex-shrink: 0;
        }
        .nav {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }
        .nav-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 11px 14px;
            border-radius: 10px;
            color: #d3dbd7;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
        }
        .nav-link:hover {
            background: rgba(255, 255, 255, 0.06);
            color: #ffffff;
        }
        .nav-link.active {
            background: #0c4a39;
            color: #ffffff;
        }
        .sidebar-footer {
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            padding-top: 14px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .avatar-circle {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: #373d3a;
            color: #e2e8e5;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            flex-shrink: 0;
        }
        .main-content {
            flex: 1;
            padding: 0;
            overflow-x: auto;
            min-width: 0;
        }
        @media (max-width: 820px) {
            body { flex-direction: column; }
            .sidebar { width: 100%; min-width: 0; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <aside class="sidebar">
        <div>
            <div class="brand-box">
                <img src="{{ asset('images/moods-logo.png') }}" alt="Mood Station" class="brand-logo">
                <div>
                    <div style="font-weight:700;font-size:15px;line-height:1.2;">Mood Station</div>
                    <div style="font-size:12px;color:#9aa5a0;line-height:1.2;margin-top:2px;">Admin Cafe</div>
                </div>
            </div>

            <nav class="nav">
                <a href="{{ url('/admin/dashboard') }}" class="nav-link {{ request()->is('admin/dashboard*') ? 'active' : '' }}">
                    <span>Dashboard</span>
                </a>
                <a href="{{ url('/admin/orders') }}" class="nav-link {{ request()->is('admin/orders*') ? 'active' : '' }}">
                    <span>Pesanan &amp; Bayar</span>
                </a>
                <a href="{{ url('/admin/menus') }}" class="nav-link {{ request()->is('admin/menus*') ? 'active' : '' }}">
                    <span>Menu Cafe</span>
                </a>
                <a href="{{ url('/admin/categories-tables') }}" class="nav-link {{ request()->is('admin/categories-tables*') ? 'active' : '' }}">
                    <span>Kategori &amp; Meja</span>
                </a>
                <a href="{{ url('/admin/users') }}" class="nav-link {{ request()->is('admin/users*') ? 'active' : '' }}">
                    <span>User &amp; Akun</span>
                </a>
            </nav>
        </div>

        <div class="sidebar-footer">
            <div class="avatar-circle">
                <i class="fa-regular fa-user"></i>
            </div>
            <div style="min-width:0;flex:1;">
                <div style="color:#ffffff;font-weight:700;font-size:13px;line-height:1.25;">Okta</div>
                <div style="color:#8f9995;font-size:11px;line-height:1.25;margin-top:2px;">Admin Moods Station</div>
            </div>
        </div>
    </aside>

    <main class="main-content">
        @yield('content')
    </main>

    @stack('scripts')
</body>
</html>