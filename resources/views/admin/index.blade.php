<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User & Akun — Moods Station</title>
    <style>
        :root {
            --sidebar-bg: #232826;
            --sidebar-text: #c9d1ce;
            --bg-page: #f3f5f4;
            --bg-card: #ffffff;
            --green-dark: #0c4a39;
            --green-hover: #083629;
            --text-main: #18221e;
            --text-muted: #68736e;
            --border-soft: #e3e7e4;
            --input-bg: #f8faf9;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: var(--bg-page);
            color: var(--text-main);
            display: flex;
            min-height: 100vh;
        }
        .ms-sidebar {
            width: 225px;
            background: var(--sidebar-bg);
            color: var(--sidebar-text);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 20px 14px;
            flex-shrink: 0;
        }
        .ms-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 4px 8px 22px;
        }
        .ms-brand-logo {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            object-fit: cover;
            background: var(--green-dark);
        }
        .ms-brand-name { font-size: 14px; font-weight: 700; color: #fff; }
        .ms-brand-sub { font-size: 11px; color: #9aa5a0; }
        .ms-nav { display: flex; flex-direction: column; gap: 6px; }
        .ms-nav-item {
            display: block;
            padding: 10px 14px;
            border-radius: 10px;
            color: var(--sidebar-text);
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
        }
        .ms-nav-item:hover { background: rgba(255,255,255,0.06); color: #fff; }
        .ms-nav-item.active {
            background: var(--green-dark);
            color: #fff;
            font-weight: 600;
        }
        .ms-sidebar-footer {
            border-top: 1px solid rgba(255,255,255,0.08);
            padding-top: 14px;
            font-size: 12px;
        }
        .ms-user-name { color: #fff; font-weight: 600; }
        .ms-user-role { color: #9aa5a0; font-size: 11px; }

        .ms-main {
            flex: 1;
            padding: 24px 28px;
            min-width: 0;
        }
        .ms-topbar {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 14px;
            margin-bottom: 20px;
        }
        .ms-page-title { margin: 0; font-size: 22px; font-weight: 700; }
        .ms-page-sub { margin: 3px 0 0; font-size: 13px; color: var(--text-muted); }
        .ms-search-input {
            background: #fff;
            border: 1px solid var(--border-soft);
            border-radius: 999px;
            padding: 9px 16px;
            font-size: 13px;
            width: 240px;
        }

        .ms-alert-success {
            background: #e9f6ef;
            color: var(--green-dark);
            border: 1px solid #b7e1c9;
            padding: 10px 14px;
            border-radius: 10px;
            margin-bottom: 14px;
            font-size: 13px;
        }
        .ms-alert-error {
            background: #fdeceb;
            color: #b42318;
            border: 1px solid #f7c5c1;
            padding: 10px 14px;
            border-radius: 10px;
            margin-bottom: 14px;
            font-size: 13px;
        }

        .ms-toolbar {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            border: 1px dashed #9ec5e8;
            border-radius: 14px;
            padding: 10px 14px;
            background: rgba(255,255,255,0.65);
            margin-bottom: 16px;
        }
        .ms-tabs { display: flex; flex-wrap: wrap; gap: 8px; }
        .ms-tab {
            padding: 6px 14px;
            border-radius: 999px;
            border: 1px solid var(--border-soft);
            background: #fff;
            color: var(--text-main);
            text-decoration: none;
            font-size: 12px;
            font-weight: 600;
        }
        .ms-tab.active {
            background: var(--green-dark);
            color: #fff;
            border-color: var(--green-dark);
        }
        .ms-btn-primary {
            background: var(--green-dark);
            color: #fff;
            text-decoration: none;
            padding: 9px 15px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            border: none;
            cursor: pointer;
        }
        .ms-btn-primary:hover { background: var(--green-hover); }

        .ms-grid {
            display: grid;
            grid-template-columns: 1.55fr 1fr;
            gap: 18px;
            align-items: start;
        }
        @media (max-width: 960px) {
            .ms-grid { grid-template-columns: 1fr; }
            body { flex-direction: column; }
            .ms-sidebar { width: 100%; }
        }
        .ms-card {
            background: var(--bg-card);
            border: 1px solid var(--border-soft);
            border-radius: 16px;
            padding: 18px;
        }
        table { width: 100%; border-collapse: collapse; font-size: 13px; }
        th, td {
            padding: 12px 10px;
            text-align: left;
            border-bottom: 1px solid #eef1ef;
            vertical-align: middle;
        }
        th { color: var(--text-muted); font-size: 12px; font-weight: 600; }
        .ms-code { font-size: 11px; color: var(--text-muted); display: block; margin-top: 2px; }
        .ms-subtext { font-size: 11px; color: var(--text-muted); display: block; margin-top: 2px; }

        .badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 600;
        }
        .badge-verified { background: #e6f6ee; color: var(--green-dark); }
        .badge-pending { background: #fef3c7; color: #b45309; }

        .ms-edit-btn {
            background: none;
            border: none;
            color: var(--green-dark);
            font-weight: 600;
            font-size: 12px;
            cursor: pointer;
            padding: 0;
        }

        .ms-panel-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 14px;
        }
        .ms-panel-title { margin: 0; font-size: 16px; font-weight: 700; }
        .ms-icon-del {
            background: #fff;
            border: 1px solid #f7c5c1;
            color: #b42318;
            border-radius: 8px;
            padding: 6px 9px;
            cursor: pointer;
            font-size: 13px;
        }
        .ms-field { margin-bottom: 12px; }
        .ms-label { display: block; font-size: 12px; font-weight: 600; margin-bottom: 5px; }
        .ms-input, .ms-select {
            width: 100%;
            background: var(--input-bg);
            border: 1px solid var(--border-soft);
            border-radius: 8px;
            padding: 9px 12px;
            font-size: 13px;
            color: var(--text-main);
        }
        .ms-row-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }
        .ms-info-box {
            background: #f6f8f7;
            border: 1px solid var(--border-soft);
            border-radius: 10px;
            padding: 10px 12px;
            font-size: 12px;
            color: var(--text-muted);
            margin: 12px 0 16px;
        }
        .ms-panel-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }
        .ms-btn-cancel {
            background: #fff;
            border: 1px solid var(--border-soft);
            color: var(--text-main);
            border-radius: 8px;
            padding: 9px 14px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }
        .ms-empty-panel {
            font-size: 13px;
            color: var(--text-muted);
            padding: 20px 0;
        }
    </style>
</head>
<body></body>