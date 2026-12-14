<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Mood Station Cafe')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            background: #e9ecea;
            color: #16201c;
            -webkit-font-smoothing: antialiased;
        }
        .phone-wrap {
            max-width: 430px;
            min-height: 100vh;
            margin: 0 auto;
            background: #ffffff;
            box-shadow: 0 12px 32px rgba(0, 0, 0, 0.12);
            padding-bottom: 92px;
            position: relative;
        }
        .hero-header {
            background: linear-gradient(180deg, #15221c 0%, #24362e 100%);
            color: #ffffff;
            padding: 18px 18px 30px;
        }
        .hero-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .table-label {
            font-size: 11px;
            font-weight: 500;
            color: #aebcb5;
            margin-bottom: 2px;
        }
        .table-value {
            font-size: 15px;
            font-weight: 700;
            color: #ffffff;
            letter-spacing: -0.01em;
        }
        .cart-icon-btn {
            background: transparent;
            border: 0;
            color: #ffffff;
            cursor: pointer;
            padding: 4px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .search-row {
            display: flex;
            gap: 10px;
            align-items: center;
            margin-top: -20px;
            padding: 0 16px;
        }
        .search-box {
            flex: 1;
            display: flex;
            align-items: center;
            gap: 10px;
            background: #ffffff;
            border-radius: 999px;
            padding: 11px 16px;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.08);
        }
        .search-box input {
            border: 0;
            outline: 0;
            width: 100%;
            font-family: inherit;
            font-size: 13.5px;
            font-weight: 500;
            color: #16201c;
            background: transparent;
        }
        .search-box input::placeholder {
            color: #9aa6a0;
            font-weight: 400;
        }
        .filter-btn {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            border: 0;
            background: #0e523a;
            color: #ffffff;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 6px 16px rgba(14, 82, 58, 0.25);
        }
        .content-pad {
            padding: 16px;
        }
        .promo-banner {
            position: relative;
            border-radius: 16px;
            overflow: hidden;
            min-height: 132px;
            background: #2b1b12;
            display: flex;
            align-items: center;
            padding: 16px;
            margin-bottom: 14px;
        }
        .promo-banner img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: 0.72;
        }
        .promo-text {
            position: relative;
            z-index: 1;
            color: #ffffff;
        }
        .promo-badge {
            display: inline-block;
            background: #f97316;
            color: #ffffff;
            font-size: 11px;
            font-weight: 700;
            padding: 3px 9px;
            border-radius: 6px;
            margin-bottom: 6px;
        }
        .promo-title {
            font-size: 21px;
            font-weight: 800;
            line-height: 1.15;
            letter-spacing: -0.02em;
            background: #0f1713;
            padding: 3px 8px;
            display: inline-block;
        }
        .cat-tabs {
            display: flex;
            gap: 8px;
            overflow-x: auto;
            padding-bottom: 4px;
            margin-bottom: 14px;
            scrollbar-width: none;
        }
        .cat-tabs::-webkit-scrollbar { display: none; }
        .cat-pill {
            white-space: nowrap;
            text-decoration: none;
            font-size: 12px;
            font-weight: 600;
            padding: 7px 14px;
            border-radius: 999px;
            background: #f1f4f2;
            color: #2b3a34;
        }
        .cat-pill.active {
            background: #0e523a;
            color: #ffffff;
        }
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
        }
        .menu-card {
            background: #ffffff;
            border-radius: 14px;
            padding: 8px;
            border: 1px solid #eef2f0;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.04);
        }
        .menu-thumb {
            display: block;
            width: 100%;
            aspect-ratio: 1 / 1;
            object-fit: cover;
            border-radius: 10px;
            margin-bottom: 8px;
        }
        .menu-title {
            font-size: 13.5px;
            font-weight: 700;
            color: #16201c;
            margin: 0 0 2px;
            text-decoration: none;
            display: block;
            letter-spacing: -0.01em;
        }
        .menu-sub {
            font-size: 11px;
            font-weight: 500;
            color: #7c8b84;
            margin-bottom: 8px;
        }
        .menu-bottom {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 6px;
        }
        .price-caption {
            font-size: 9.5px;
            font-weight: 500;
            color: #8b9993;
            display: block;
            margin-bottom: 1px;
        }
        .price-val {
            font-size: 13.5px;
            font-weight: 800;
            color: #0e523a;
            letter-spacing: -0.01em;
        }
        .add-btn {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            border: 0;
            background: #0e523a;
            color: #ffffff;
            font-family: inherit;
            font-size: 17px;
            font-weight: 600;
            line-height: 1;
            cursor: pointer;
            flex-shrink: 0;
        }
        .floating-cart {
            position: fixed;
            bottom: 14px;
            left: 50%;
            transform: translateX(-50%);
            width: calc(min(430px, 100vw) - 24px);
            background: #141c18;
            color: #ffffff;
            border-radius: 14px;
            padding: 10px 14px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 10px 24px rgba(0, 0, 0, 0.22);
            z-index: 20;
        }
        .cart-pill-btn {
            background: #ffffff;
            color: #141c18;
            border: 0;
            border-radius: 8px;
            padding: 7px 12px;
            font-size: 11.5px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
        }
        .empty-box {
            grid-column: 1 / -1;
            text-align: center;
            padding: 28px 14px;
            background: #f8faf9;
            border-radius: 12px;
            color: #6b7b74;
            font-size: 13px;
        }
        .alert-success {
            background: #dcfce7;
            color: #166534;
            padding: 10px 12px;
            border-radius: 10px;
            font-size: 12px;
            margin-bottom: 12px;
        }
    </style>
</head>
<body>
    <div class="phone-wrap">
        @if (session('success'))
            <div style="padding: 12px 16px 0;">
                <div class="alert-success">{{ session('success') }}</div>
            </div>
        @endif

        @yield('content')
    </div>
</body>
</html>