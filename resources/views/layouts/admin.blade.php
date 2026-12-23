<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Mood Station Admin Cafe')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            background: #eef1ef;
            color: #16241d;
            -webkit-font-smoothing: antialiased;
        }
        .admin-shell {
            display: flex;
            min-height: 100vh;
            width: 100%;
            overflow-x: clip;
        }
        .admin-sidebar {
            width: 240px;
            flex-shrink: 0;
            background: #1f2421;
            color: #dce3df;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: sticky;
            top: 0;
            height: 100vh;
        }
        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 20px 20px 18px;
        }
        .sidebar-brand img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            flex-shrink: 0;
            border: 1px solid rgba(255, 255, 255, 0.12);
        }
        .sidebar-brand-title {
            font-size: 14.5px;
            font-weight: 700;
            color: #ffffff;
            line-height: 1.2;
        }
        .sidebar-brand-sub {
            font-size: 11.5px;
            color: #9aa6a0;
            margin-top: 2px;
        }
        .sidebar-nav {
            padding: 12px 12px;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }
        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 16px;
            border-radius: 999px;
            color: #d6ded9;
            text-decoration: none;
            font-size: 13.5px;
            font-weight: 600;
            transition: background 0.15s ease, color 0.15s ease;
        }
        .sidebar-link svg {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
            opacity: 0.9;
        }
        .sidebar-link:hover {
            background: rgba(255, 255, 255, 0.06);
            color: #ffffff;
        }
        .sidebar-link.active {
            background: #0d4a3a;
            color: #ffffff;
        }
        .sidebar-footer {
            padding: 16px 18px;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }
        .footer-user {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 0;
        }
        .footer-avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: #333a36;
            color: #c7d1cb;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .footer-info {
            min-width: 0;
        }
        .footer-info strong {
            display: block;
            font-size: 13px;
            color: #ffffff;
            line-height: 1.2;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .footer-info span {
            display: block;
            font-size: 11px;
            color: #9aa6a0;
            margin-top: 2px;
        }
        .logout-btn {
            background: transparent;
            border: 0;
            color: #aeb8b2;
            padding: 6px;
            border-radius: 8px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .logout-btn:hover {
            background: rgba(255, 255, 255, 0.08);
            color: #ffffff;
        }
        .admin-main {
            flex: 1 1 auto;
            min-width: 0;
            width: 100%;
            overflow-x: clip;
        }
        @media (max-width: 900px) {
            .admin-shell {
                flex-direction: column;
            }
            .admin-sidebar {
                width: 100%;
                height: auto;
                position: static;
            }
        }
    </style>
</head>
<body>
    <div class="admin-shell">
        <aside class="admin-sidebar">
            <div>
                <div class="sidebar-brand">
                    {{-- Ganti nama file logo sesuai yang ada di public/images/ --}}
                    <img src="{{ asset('images/mood-station-logo.png') }}" alt="Mood Station">
                    <div>
                        <div class="sidebar-brand-title">Mood Station</div>
                        <div class="sidebar-brand-sub">Admin Cafe</div>
                    </div>
                </div>

                <nav class="sidebar-nav">
                    <a href="{{ url('/admin/dashboard') }}"
                       class="sidebar-link {{ request()->is('admin/dashboard*') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="3" width="7" height="7" rx="1"></rect>
                            <rect x="14" y="3" width="7" height="7" rx="1"></rect>
                            <rect x="3" y="14" width="7" height="7" rx="1"></rect>
                            <rect x="14" y="14" width="7" height="7" rx="1"></rect>
                        </svg>
                        <span>Dashboard</span>
                    </a>

                    <a href="{{ url('/admin/orders') }}"
                       class="sidebar-link {{ request()->is('admin/orders*') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1Z"></path>
                            <path d="M12 7v10"></path>
                            <path d="M14.5 9.5a2 2 0 0 0-2-1.5h-1a2 2 0 0 0 0 4h1a2 2 0 0 1 0 4h-1a2 2 0 0 1-2-1.5"></path>
                        </svg>
                        <span>Pesanan &amp; Bayar</span>
                    </a>

                    <a href="{{ route('admin.menus.index') }}"
                       class="sidebar-link {{ request()->routeIs('admin.menus.*') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 2v7c0 1.1.9 2 2 2h4a2 2 0 0 0 2-2V2"></path>
                            <path d="M7 2v20"></path>
                            <path d="M21 15V2a5 5 0 0 0-5 5v6c0 1.1.9 2 2 2h3Zm0 0v7"></path>
                        </svg>
                        <span>Menu Cafe</span>
                    </a>

                    <a href="{{ url('/admin/users') }}"
                       class="sidebar-link {{ request()->is('admin/users*') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                            <circle cx="9" cy="7" r="4"></circle>
                            <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                        </svg>
                        <span>User &amp; Akun</span>
                    </a>
                </nav>
            </div>

            <div class="sidebar-footer">
                <div class="footer-user">
                    <div class="footer-avatar">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"></path>
                            <circle cx="12" cy="7" r="4"></circle>
                        </svg>
                    </div>
                    <div class="footer-info">
                        <strong>Okta</strong>
                        <span>Admin Moods Station</span>
                    </div>
                </div>

                @if (Route::has('logout'))
                    <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                        @csrf
                        <button type="submit" class="logout-btn" title="Keluar">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                                <polyline points="16 17 21 12 16 7"></polyline>
                                <line x1="21" y1="12" x2="9" y2="12"></line>
                            </svg>
                        </button>
                    </form>
                @endif
            </div>
        </aside>

        <main class="admin-main">
            @yield('content')
        </main>
    </div>
</body>
</html>