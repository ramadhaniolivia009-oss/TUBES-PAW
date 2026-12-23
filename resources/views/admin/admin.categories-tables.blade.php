@extends('layouts.admin')

@section('title', 'Kategori & Meja - Mood Station Admin Cafe')

@section('content')
<style>
    .ct-hero {
        background: #17352a;
        color: #ffffff;
        padding: 22px 28px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        flex-wrap: wrap;
    }
    .ct-hero h1 {
        margin: 0;
        font-size: 24px;
        font-weight: 700;
        letter-spacing: -0.02em;
    }
    .ct-hero p {
        margin: 4px 0 0;
        font-size: 12.5px;
        color: #c7d6cf;
    }
    .ct-body {
        padding: 22px 28px 36px;
        min-width: 0;
    }
    .ct-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 22px;
        align-items: start;
    }
    .ct-grid > * {
        min-width: 0;
    }
    @media (max-width: 1024px) {
        .ct-grid {
            grid-template-columns: minmax(0, 1fr);
        }
    }
    .ct-card {
        background: #ffffff;
        border: 1px solid #dfe6e2;
        border-radius: 16px;
        box-shadow: 0 2px 10px rgba(15, 35, 25, 0.04);
        overflow: hidden;
        min-width: 0;
    }
    .ct-card-header {
        padding: 16px 20px;
        border-bottom: 1px solid #edf2ef;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
    }
    .ct-card-header h2 {
        margin: 0;
        font-size: 16px;
        font-weight: 700;
        color: #16241d;
    }
    .ct-count {
        font-size: 12px;
        font-weight: 700;
        color: #0d4a3a;
        background: #e6f3ee;
        padding: 4px 10px;
        border-radius: 999px;
        white-space: nowrap;
    }
    .ct-table-wrap {
        overflow-x: auto;
    }
    .ct-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
    }
    .ct-table th {
        text-align: left;
        padding: 12px 20px;
        font-size: 12px;
        color: #5b6b62;
        border-bottom: 1px solid #edf2ef;
        white-space: nowrap;
    }
    .ct-table td {
        padding: 12px 20px;
        border-bottom: 1px solid #f1f5f3;
        vertical-align: middle;
    }
    .ct-badge {
        display: inline-flex;
        align-items: center;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 11.5px;
        font-weight: 700;
        white-space: nowrap;
    }
    .ct-badge.available {
        background: #dcfce7;
        color: #15803d;
    }
    .ct-badge.occupied {
        background: #fef3c7;
        color: #b45309;
    }
    .ct-note {
        padding: 14px 20px;
        font-size: 12px;
        color: #6b7b72;
        background: #fafcfb;
    }
</style>

<div class="ct-hero">
    <div>
        <h1>Kategori &amp; Meja</h1>
        <p>Kelola kategori menu dan status meja layanan Mood Station Cafe.</p>
    </div>
    <a href="{{ route('admin.menus.index') }}"
       style="background:#ffffff;color:#17352a;text-decoration:none;font-size:13px;font-weight:700;padding:9px 14px;border-radius:10px;">
        Ke Menu Cafe
    </a>
</div>

<div class="ct-body">
    <div class="ct-grid">
        <section class="ct-card">
            <div class="ct-card-header">
                <h2>Daftar Kategori Menu</h2>
                <span class="ct-count">5 Kategori</span>
            </div>
            <div class="ct-table-wrap">
                <table class="ct-table">
                    <thead>
                        <tr>
                            <th>Kategori</th>
                            <th>Keterangan</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><strong>Kopi</strong></td>
                            <td>Espresso based, latte, kopi susu</td>
                            <td><span class="ct-badge available">Aktif</span></td>
                        </tr>
                        <tr>
                            <td><strong>Non-Kopi</strong></td>
                            <td>Teh, matcha, cokelat, minuman segar</td>
                            <td><span class="ct-badge available">Aktif</span></td>
                        </tr>
                        <tr>
                            <td><strong>Noodle</strong></td>
                            <td>Menu mie hangat &amp; kuah</td>
                            <td><span class="ct-badge available">Aktif</span></td>
                        </tr>
                        <tr>
                            <td><strong>Snack</strong></td>
                            <td>Camilan pendamping kopi</td>
                            <td><span class="ct-badge available">Aktif</span></td>
                        </tr>
                        <tr>
                            <td><strong>Dessert</strong></td>
                            <td>Hidangan penutup &amp; manis</td>
                            <td><span class="ct-badge available">Aktif</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="ct-note">
                Data kategori masih statis; hubungkan ke tabel/model kategori bila ingin CRUD dinamis.
            </div>
        </section>

        <section class="ct-card">
            <div class="ct-card-header">
                <h2>Daftar Meja Cafe</h2>
                <span class="ct-count">6 Meja</span>
            </div>
            <div class="ct-table-wrap">
                <table class="ct-table">
                    <thead>
                        <tr>
                            <th>Meja</th>
                            <th>Kapasitas</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><strong>Meja 01</strong></td>
                            <td>2 Orang</td>
                            <td><span class="ct-badge available">Kosong</span></td>
                        </tr>
                        <tr>
                            <td><strong>Meja 02</strong></td>
                            <td>2 Orang</td>
                            <td><span class="ct-badge occupied">Terisi</span></td>
                        </tr>
                        <tr>
                            <td><strong>Meja 03</strong></td>
                            <td>4 Orang</td>
                            <td><span class="ct-badge available">Kosong</span></td>
                        </tr>
                        <tr>
                            <td><strong>Meja 04</strong></td>
                            <td>4 Orang</td>
                            <td><span class="ct-badge available">Kosong</span></td>
                        </tr>
                        <tr>
                            <td><strong>Meja 05</strong></td>
                            <td>6 Orang</td>
                            <td><span class="ct-badge occupied">Terisi</span></td>
                        </tr>
                        <tr>
                            <td><strong>Delivery / Takeaway</strong></td>
                            <td>Non-Meja</td>
                            <td><span class="ct-badge available">Aktif</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="ct-note">
                Selaras dengan route <code>admin.categories-tables.index</code> di <code>routes/web.php</code>.
            </div>
        </section>
    </div>
</div>
@endsection