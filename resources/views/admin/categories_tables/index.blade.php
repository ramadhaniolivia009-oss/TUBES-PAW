@extends('admin.layout')

@section('title', 'Kategori Menu & Meja / Layanan - Mood Station')

@section('content')
@php
    $isEdit = (bool) $editingItem;
    $activeType = old('data_type', $editType ?: 'category');
@endphp

<style>
    .ct-page {
        width: 100%;
        min-height: 100vh;
        background: #f3f5f4;
        color: #16241d;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .ct-topbar {
        background: #14221c;
        color: #fff;
        padding: 20px 28px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        flex-wrap: wrap;
    }
    .ct-topbar h1 { margin: 0; font-size: 22px; font-weight: 700; }
    .ct-topbar p { margin: 4px 0 0; font-size: 13px; color: #a5b4ad; }
    .ct-search {
        display: flex;
        align-items: center;
        gap: 8px;
        background: #fff;
        border-radius: 999px;
        padding: 8px 16px;
        width: 280px;
        max-width: 100%;
    }
    .ct-search input {
        border: none;
        outline: none;
        width: 100%;
        font-size: 13px;
        color: #16241d;
        background: transparent;
    }
    .ct-body { padding: 24px 28px 36px; }
    .ct-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.7fr) minmax(320px, 1fr);
        gap: 22px;
        align-items: start;
    }
    @media (max-width: 1024px) {
        .ct-grid { grid-template-columns: 1fr; }
    }
    .ct-section-head {
        display: flex;
        justify-content: space-between;
        align-items: baseline;
        margin: 0 0 10px;
    }
    .ct-section-head h2 { margin: 0; font-size: 17px; font-weight: 700; color: #132a1e; }
    .ct-section-head span { font-size: 12.5px; color: #67776e; }
    .ct-card {
        background: #fff;
        border: 1px solid #e1e7e4;
        border-radius: 14px;
        overflow: hidden;
        margin-bottom: 24px;
    }
    table.ct-table { width: 100%; border-collapse: collapse; font-size: 13px; }
    table.ct-table th {
        text-align: left;
        padding: 12px 14px;
        font-size: 12px;
        font-weight: 600;
        color: #67776e;
        background: #fafcfb;
        border-bottom: 1px solid #edf2ee;
    }
    table.ct-table td {
        padding: 12px 14px;
        border-bottom: 1px solid #f1f5f2;
        vertical-align: middle;
    }
    table.ct-table tr:last-child td { border-bottom: none; }
    .ct-badge {
        display: inline-flex;
        padding: 3px 10px;
        border-radius: 999px;
        font-size: 11.5px;
        font-weight: 700;
        background: #dcfce7;
        color: #15803d;
    }
    .ct-badge.warn { background: #fef3c7; color: #b45309; }
    .ct-badge.off { background: #fee2e2; color: #b91c1c; }
    .ct-panel { padding: 20px; }
    .ct-field { margin-bottom: 14px; }
    .ct-field label { display: block; font-size: 12px; font-weight: 700; color: #27372e; margin-bottom: 5px; }
    .ct-field input, .ct-field select {
        width: 100%;
        padding: 9px 11px;
        border-radius: 8px;
        border: 1px solid #cfd9d3;
        font-size: 13px;
        background: #fff;
        color: #16241d;
    }
    .ct-help { font-size: 11px; color: #6b7b72; margin-top: 4px; }
    .ct-actions { display: flex; justify-content: space-between; align-items: center; gap: 10px; margin-top: 18px; }
    .ct-btn-new {
        padding: 9px 14px;
        border-radius: 8px;
        border: 1px solid #cfd9d3;
        background: #fff;
        color: #27372e;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
    }
    .ct-btn-save {
        padding: 9px 16px;
        border-radius: 8px;
        border: none;
        background: #0c4a39;
        color: #fff;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
    }
</style>

<div class="ct-page">
    <div class="ct-topbar">
        <div>
            <h1>Kategori Menu &amp; Meja / Layanan</h1>
            <p>Atur kategori katalog, serta tipe layanan Pick Up dan Delivery.</p>
        </div>
        <form method="GET" action="{{ route('admin.categories_tables.index') }}" class="ct-search">
            <i class="fa-solid fa-magnifying-glass" style="color:#788880;font-size:13px;"></i>
            <input type="text" name="search" value="{{ $search }}" placeholder="Cari pesanan atau menu...">
        </form>
    </div>

    <div class="ct-body">
        @if (session('success'))
            <div style="padding:10px 14px;border-radius:10px;background:#dcfce7;color:#166534;font-size:13px;margin-bottom:16px;">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div style="padding:10px 14px;border-radius:10px;background:#fee2e2;color:#991b1b;font-size:13px;margin-bottom:16px;">
                <ul style="margin:0;padding-left:18px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="ct-grid">
            {{-- Kolom Kiri: 2 Tabel --}}
            <div>
                {{-- Tabel Kategori Menu --}}
                <div class="ct-section-head">
                    <h2>Daftar Kategori Menu</h2>
                    <span>{{ $categories->count() }} kategori terdaftar</span>
                </div>
                <div class="ct-card">
                    <table class="ct-table">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Nama Kategori</th>
                                <th>Menu</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($categories as $cat)
                                <tr>
                                    <td style="font-size:12px;color:#4f5f57;">{{ $cat->code }}</td>
                                    <td style="font-weight:700;color:#132a1e;">{{ $cat->name }}</td>
                                    <td>{{ $menuCounts[$cat->name] ?? 0 }}</td>
                                    <td>
                                        <span class="ct-badge {{ $cat->status !== 'Aktif' ? 'off' : '' }}">
                                            {{ $cat->status }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.categories_tables.index', ['edit_type' => 'category', 'edit_id' => $cat->id]) }}"
                                           style="color:#0c4a39;font-weight:700;text-decoration:none;">
                                            Edit
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" style="text-align:center;padding:20px;color:#67776e;">
                                        Belum ada kategori menu. Tambahkan melalui form di sebelah kanan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Tabel Meja & Tipe Layanan --}}
                <div class="ct-section-head">
                    <h2>Daftar Meja &amp; Tipe Layanan</h2>
                    <span>Dine-In, Pick Up &amp; Delivery</span>
                </div>
                <div class="ct-card" style="margin-bottom:0;">
                    <table class="ct-table">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Meja / Layanan</th>
                                <th>Tipe</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($tables as $tbl)
                                @php
                                    $badgeClass = match($tbl->status) {
                                        'Terisi' => 'warn',
                                        'Nonaktif' => 'off',
                                        default => '',
                                    };
                                @endphp
                                <tr>
                                    <td style="font-size:12px;color:#4f5f57;">{{ $tbl->code }}</td>
                                    <td style="font-weight:700;color:#132a1e;">{{ $tbl->name }}</td>
                                    <td style="color:#4f5f57;">{{ $tbl->type }}</td>
                                    <td>
                                        <span class="ct-badge {{ $badgeClass }}">{{ $tbl->status }}</span>
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.categories_tables.index', ['edit_type' => 'table', 'edit_id' => $tbl->id]) }}"
                                           style="color:#0c4a39;font-weight:700;text-decoration:none;">
                                            Edit
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" style="text-align:center;padding:20px;color:#67776e;">
                                        Belum ada meja atau tipe layanan. Tambahkan melalui form di sebelah kanan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Kolom Kanan: Form Kelola --}}
            <div class="ct-card ct-panel" style="margin-bottom:0;">
                <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:14px;">
                    <div>
                        <h2 style="margin:0;font-size:16px;font-weight:700;">
                            @if ($isEdit)
                                Kelola {{ $editType === 'table' ? 'Meja' : 'Kategori' }}: {{ $editingItem->name }}
                            @else
                                Tambah Data Baru
                            @endif
                        </h2>
                        <div style="font-size:12px;color:#67776e;margin-top:2px;">Validasi nama, kode unik, dan status aktif.</div>
                    </div>

                    @if ($isEdit)
                        <form method="POST" action="{{ route('admin.categories_tables.destroy', ['type' => $editType, 'id' => $editingItem->id]) }}"
                              onsubmit="return confirm('Hapus data ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="border:1px solid #fecaca;background:#fef2f2;color:#dc2626;border-radius:8px;padding:6px 10px;cursor:pointer;">
                                <i class="fa-regular fa-trash-can"></i>
                            </button>
                        </form>
                    @endif
                </div>

                <form method="POST"
                      action="{{ $isEdit ? route('admin.categories_tables.update', ['type' => $editType, 'id' => $editingItem->id]) : route('admin.categories_tables.store') }}">
                    @csrf
                    @if ($isEdit)
                        @method('PUT')
                    @endif

                    <div class="ct-field">
                        <label>Jenis Data</label>
                        <select name="data_type" id="dataTypeSelect" onchange="toggleTypeField()" {{ $isEdit ? 'disabled' : '' }}>
                            <option value="category" @selected($activeType === 'category')>Kategori Menu</option>
                            <option value="table" @selected($activeType === 'table')>Meja &amp; Tipe Layanan</option>
                        </select>
                        @if ($isEdit)
                            <input type="hidden" name="data_type" value="{{ $editType }}">
                        @endif
                    </div>

                    <div class="ct-field">
                        <label>Kode Unik</label>
                        <input type="text" name="code" required placeholder="CAT-KOP / TBL-08"
                               value="{{ old('code', $editingItem->code ?? '') }}">
                        <div class="ct-help">Gunakan huruf kapital &amp; tanda hubung (mis. CAT-KOP, TBL-08).</div>
                    </div>

                    <div class="ct-field">
                        <label>Nama Kategori / Meja</label>
                        <input type="text" name="name" required placeholder="Contoh: Kopi / Meja 08 (Indoor)"
                               value="{{ old('name', $editingItem->name ?? '') }}">
                    </div>

                    <div class="ct-field" id="typeFieldWrap" style="{{ $activeType === 'table' ? '' : 'display:none;' }}">
                        <label>Tipe Layanan / Kapasitas</label>
                        <input type="text" name="type" placeholder="Contoh: Dine-In · 4 Kursi / Pick Up / Delivery"
                               value="{{ old('type', $editingItem->type ?? '') }}">
                    </div>

                    <div class="ct-field">
                        <label>Status Operasional</label>
                        <select name="status" required>
                            @php $currStatus = old('status', $editingItem->status ?? 'Aktif'); @endphp
                            <option value="Aktif" @selected($currStatus === 'Aktif')>Aktif</option>
                            <option value="Tersedia" @selected($currStatus === 'Tersedia')>Tersedia</option>
                            <option value="Terisi" @selected($currStatus === 'Terisi')>Terisi</option>
                            <option value="Nonaktif" @selected($currStatus === 'Nonaktif')>Nonaktif</option>
                        </select>
                    </div>

                    <div class="ct-actions">
                        <a href="{{ route('admin.categories_tables.index') }}" class="ct-btn-new">Buat Baru</a>
                        <button type="submit" class="ct-btn-save">
                            <i class="fa-regular fa-floppy-disk" style="margin-right:5px;"></i> Simpan Data
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function toggleTypeField() {
        var select = document.getElementById('dataTypeSelect');
        var wrap = document.getElementById('typeFieldWrap');
        if (select && wrap) {
            wrap.style.display = select.value === 'table' ? '' : 'none';
        }
    }
</script>
@endsection