<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Moods Station')</title>
    <style>
        :root {
            --brand: #0b524b;
            --brand-dark: #073d38;
            --brand-soft: #eaf4f2;
            --bg: #3f4240;
            --canvas: #ffffff;
            --surface: #f7f8f8;
            --border: #e5e8e7;
            --text: #1c1f1e;
            --muted: #6e7572;
            --danger: #b42318;
            --danger-bg: #fef3f2;
            --success: #0b524b;
            --success-bg: #ecfdf3;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            justify-content: center;
        }

        .mobile-shell {
            width: 100%;
            max-width: 430px;
            min-height: 100vh;
            background: var(--canvas);
            padding: 20px 18px 32px;
            box-shadow: 0 12px 32px rgba(0, 0, 0, 0.25);
        }

        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 18px;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 34px;
            height: 34px;
            border-radius: 999px;
            text-decoration: none;
            color: var(--text);
            font-size: 18px;
            font-weight: 600;
            background: transparent;
            border: 1px solid transparent;
        }

        .back-link:hover {
            background: var(--surface);
            border-color: var(--border);
        }

        .page-title {
            margin: 0;
            font-size: 17px;
            font-weight: 700;
            text-align: center;
            flex: 1;
        }

        .header-spacer {
            width: 34px;
            display: flex;
            justify-content: flex-end;
        }

        .topbar {
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-bottom: 16px;
        }

        .topbar h1 {
            margin: 0 0 4px;
            font-size: 20px;
        }

        .muted {
            color: var(--muted);
            margin: 0;
            font-size: 13px;
            line-height: 1.45;
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            align-items: center;
        }

        .card {
            background: var(--canvas);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 14px;
            margin-bottom: 14px;
        }

        .card-soft {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 14px;
            margin-bottom: 14px;
        }

        .alert-success {
            background: var(--success-bg);
            border: 1px solid #abefc6;
            color: var(--success);
            border-radius: 10px;
            padding: 11px 14px;
            font-size: 13px;
            font-weight: 500;
            margin-bottom: 14px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        th, td {
            text-align: left;
            padding: 9px 6px;
            border-bottom: 1px solid var(--border);
            vertical-align: middle;
        }

        th {
            color: var(--muted);
            font-weight: 600;
            font-size: 12px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            background: var(--canvas);
            color: var(--text);
            border: 1px solid var(--border);
            border-radius: 999px;
            padding: 9px 14px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.15s ease;
        }

        .btn:hover {
            background: var(--surface);
        }

        .btn-primary {
            width: 100%;
            background: var(--brand);
            border-color: var(--brand);
            color: #ffffff;
            padding: 12px 16px;
            font-size: 14px;
        }

        .btn-primary:hover {
            background: var(--brand-dark);
        }

        .btn-danger {
            background: var(--danger-bg);
            border-color: #fecdca;
            color: var(--danger);
        }

        input[type="text"],
        input[type="email"],
        input[type="number"],
        select,
        textarea {
            width: 100%;
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 9px 12px;
            font-size: 13.5px;
            background: var(--canvas);
            color: var(--text);
        }

        input[type="number"] {
            width: 68px;
            text-align: center;
            padding: 6px 8px;
        }

        @media (max-width: 480px) {
            body {
                background: var(--canvas);
            }

            .mobile-shell {
                max-width: 100%;
                box-shadow: none;
                padding: 16px 14px 28px;
            }
        }
    </style>
</head>
<body>
    <main class="mobile-shell">
        @if (session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>