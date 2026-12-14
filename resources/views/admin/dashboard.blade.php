<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Operasional — Moods Station</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #e9ecea;
            color: #18221e;
            display: flex;
            min-height: 100vh;
        }
        .sidebar {
            width: 220px;
            background: #232826;
            color: #c9d1ce;
            padding: 18px 12px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            flex-shrink: 0;
        }
        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 4px 8px 22px;
        }
        .brand-logo {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            object-fit: cover;
            flex-shrink: 0;
        }
        .nav {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }
        .nav a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            border-radius: 8px;
            color: #c9d1ce;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
        }
        .nav a.active, .nav a:hover {
            background: #0c4a39;
            color: #ffffff;
            font-weight: 600;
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
        .main {
            flex: 1;
            padding: 22px 26px;
        }
        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }
        .search-box {
            background: #ffffff;
            border: 1px solid #d7dcd9;
            border-radius: 999px;
            padding: 8px 16px;
            min-width: 240px;
            font-size: 12px;
            color: #5c6662;
        }
        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 14px;
            margin-bottom: 16px;
        }
        .card {
            background: #ffffff;
            border: 1px solid #dce1de;
            border-radius: 14px;
            padding: 16px 18px;
        }
        .kpi-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 11px;
            font-weight: 600;
            color: #4f5955;
            margin-bottom: 8px;
        }
        .kpi-val {
            font-size: 24px;
            font-weight: 700;
            color: #16201c;
            margin-bottom: 4px;
        }
        .kpi-sub {
            font-size: 11px;
            color: #7c8782;
        }
        .mid-grid {
            display: grid;
            grid-template-columns: 1.75fr 1fr;
            gap: 14px;
            margin-bottom: 16px;
            align-items: start;
        }
        .bar-item { margin-bottom: 12px; }
        .bar-item:last-child { margin-bottom: 0; }
        .bar-head {
            display: flex;
            justify-content: space-between;
            font-size: 12px;
            margin-bottom: 5px;
        }
        .bar-track {
            height: 6px;
            background: #edf0ee;
            border-radius: 999px;
            overflow: hidden;
        }
        .bar-fill { height: 100%; border-radius: 999px; }
        .ops-dark {
            background: #232826;
            color: #ffffff;
            border-radius: 14px;
            padding: 18px;
        }
        .ops-actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-top: 14px;
        }
        .btn-ops-green {
            background: #0c4a39;
            color: #ffffff;
            text-decoration: none;
            text-align: center;
            padding: 9px 10px;
            border-radius: 7px;
            font-size: 11px;
            font-weight: 600;
        }
        .btn-ops-dark {
            background: #333937;
            color: #ffffff;
            text-decoration: none;
            text-align: center;
            padding: 9px 10px;
            border-radius: 7px;
            font-size: 11px;
            font-weight: 600;
        }
        .bottom-grid {
            display: grid;
            grid-template-columns: 1.75fr 1fr;
            gap: 14px;
            align-items: start;
        }
        .table-head-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
        }
        .btn-sm-green {
            background: #0c4a39;
            color: #ffffff;
            text-decoration: none;
            padding: 6px 12px;
            border-radius: 7px;
            font-size: 11px;
            font-weight: 600;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }
        th {
            text-align: left;
            font-size: 10px;
            color: #7c8782;
            background: #f6f8f7;
            padding: 8px 10px;
        }
        td {
            padding: 10px;
            border-top: 1px solid #eef1ef;
            vertical-align: middle;
        }
        .badge-cek { background: #fdf3d7; color: #9a6700; padding: 3px 8px; border-radius: 999px; font-size: 10px; font-weight: 600; }
        .badge-proses { background: #e3f0ff; color: #1d5fd6; padding: 3px 8px; border-radius: 999px; font-size: 10px; font-weight: 600; }
        .badge-siap { background: #dcfce7; color: #15803d; padding: 3px 8px; border-radius: 999px; font-size: 10px; font-weight: 600; }
        @media (max-width: 920px) {
            body { flex-direction: column; }
            .sidebar { width: 100%; }
            .kpi-grid, .mid-grid, .bottom-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <aside class="sidebar">
        <div>
            <div class="brand">
                <img src="{{ asset('images/moods-logo.png') }}" alt="Mood Station" class="brand-logo">
                <div>
                    <div style="color:#fff; font-weight:700; font-size:13px;">Mood Station</div>
                    <div style="color:#9aa5a0; font-size:10px;">Admin Cafe</div>
                </div>
            </div>

            <nav class="nav">
                <a href="{{ route('admin.dashboard') }}" class="active">Dashboard</a>
                <a href="{{ url('/internal/admin/stok') }}">Pesanan &amp; Bayar</a>
                <a href="{{ url('/internal/admin/mutasi') }}">Menu Cafe</a>
                <a href="{{ url('/internal/admin/opname') }}">Kategori &amp; Meja</a>
                <a href="{{ route('admin.users.index') }}">User &amp; Akun</a>
            </nav>
        </div>

        <div class="sidebar-footer">
            <div class="avatar-circle">
                <i class="fa-regular fa-user"></i>
            </div>
            <div style="min-width:0; flex:1;">
                <div style="color:#ffffff; font-weight:700; font-size:13px; line-height:1.25;">Okta</div>
                <div style="color:#8f9995; font-size:11px; line-height:1.25; margin-top:2px;">Admin Moods Station</div>
            </div>
        </div>
    </aside>

    <main class="main">
        <div class="topbar">
            <div>
                <h1 style="margin:0; font-size:21px; font-weight:700;">Dashboard Operasional</h1>
                <p style="margin:3px 0 0; font-size:12px; color:#68736e;">Ringkasan penjualan harian, antrean dapur, dan performa menu Mood Station Cafe.</p>
            </div>
            <div class="search-box">Cari pesanan atau menu...</div>
        </div>

        <div class="kpi-grid">
            <div class="card">
                <div class="kpi-top">
                    <span>Total Pesanan Masuk</span>
                    <span style="color:#0c4a39;">&#128717;</span>
                </div>
                <div class="kpi-val">38</div>
                <div class="kpi-sub">4 menunggu verifikasi bayar</div>
            </div>

            <div class="card">
                <div class="kpi-top">
                    <span>Okupansi Meja</span>
                    <span style="color:#c86d2d;">&#9635;</span>
                </div>
                <div class="kpi-val">6 / 10</div>
                <div class="kpi-sub">4 meja indoor &amp; outdoor kosong</div>
            </div>

            <div class="card">
                <div class="kpi-top">
                    <span>Total Pendapatan</span>
                    <span style="color:#15803d;">&#128181;</span>
                </div>
                <div class="kpi-val">Rp 1.842.000</div>
                <div class="kpi-sub">Dari 34 transaksi terverifikasi</div>
            </div>
        </div>

        <div class="mid-grid">
            <div class="card">
                <div style="font-weight:700; font-size:13px; margin-bottom:2px;">Distribusi Tipe Layanan</div>
                <div style="font-size:11px; color:#7c8782; margin-bottom:14px;">Proporsi pesanan Dine-In, Pick Up, dan Delivery hari ini</div>

                <div class="bar-item">
                    <div class="bar-head">
                        <span style="font-weight:600;">Dine-In (Meja 01–10)</span>
                        <span style="color:#68736e;">20 pesanan · 52%</span>
                    </div>
                    <div class="bar-track">
                        <div class="bar-fill" style="width:52%; background:#0c4a39;"></div>
                    </div>
                </div>

                <div class="bar-item">
                    <div class="bar-head">
                        <span style="font-weight:600;">Pick Up Counter</span>
                        <span style="color:#68736e;">11 pesanan · 29%</span>
                    </div>
                    <div class="bar-track">
                        <div class="bar-fill" style="width:29%; background:#e86c1f;"></div>
                    </div>
                </div>

                <div class="bar-item">
                    <div class="bar-head">
                        <span style="font-weight:600;">Delivery Lokal</span>
                        <span style="color:#68736e;">7 pesanan · 19%</span>
                    </div>
                    <div class="bar-track">
                        <div class="bar-fill" style="width:19%; background:#2563eb;"></div>
                    </div>
                </div>
            </div>

            <div class="ops-dark">
                <div style="font-size:10px; color:#9aa5a0; margin-bottom:4px;">4 Orderan Aktif</div>
                <div style="font-size:15px; font-weight:700;">Kelola Operasional Cafe</div>
                <div class="ops-actions">
                    <a href="{{ url('/internal/admin/stok') }}" class="btn-ops-green">Cek Bukti Bayar</a>
                    <a href="{{ route('admin.users.index') }}" class="btn-ops-dark">+ Kelola User</a>
                </div>
            </div>
        </div>

        <div class="bottom-grid">
            <div class="card">
                <div class="table-head-row">
                    <div>
                        <div style="font-weight:700; font-size:13px;">Pesanan Perlu Tindakan</div>
                        <div style="font-size:11px; color:#7c8782;">Verifikasi bukti transfer dan pantau antrean dapur</div>
                    </div>
                    <a href="{{ route('admin.users.index') }}" class="btn-sm-green">User &amp; Akun &rarr;</a>
                </div>

                <table>
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Pelanggan</th>
                            <th>Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td style="font-weight:600;">#ORD-2041</td>
                            <td>
                                <div style="font-weight:600;">Nadia Kusuma</div>
                                <div style="font-size:10px; color:#7c8782;">Dine-In · Meja 08</div>
                            </td>
                            <td style="font-weight:600;">Rp 41.600</td>
                            <td><span class="badge-cek">Perlu Cek</span></td>
                        </tr>
                        <tr>
                            <td style="font-weight:600;">#ORD-2040</td>
                            <td>
                                <div style="font-weight:600;">Bima Santoso</div>
                                <div style="font-size:10px; color:#7c8782;">Delivery · Araya</div>
                            </td>
                            <td style="font-weight:600;">Rp 38.000</td>
                            <td><span class="badge-proses">Diproses</span></td>
                        </tr>
                        <tr>
                            <td style="font-weight:600;">#ORD-2039</td>
                            <td>
                                <div style="font-weight:600;">Sinta Maharani</div>
                                <div style="font-size:10px; color:#7c8782;">Pick Up · 10:00 WIB</div>
                            </td>
                            <td style="font-weight:600;">Rp 24.000</td>
                            <td><span class="badge-siap">Siap Diambil</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>
</html>