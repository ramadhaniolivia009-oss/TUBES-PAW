@extends('layouts.app')

@section('title', 'Menu Cafe - Mood Station Admin Cafe')

@section('content')
@php
    $selectedCategory = $selectedCategory ?? 'Semua';
    $search = $search ?? '';
    $categories = $categories ?? \App\Models\Menu::CATEGORIES;
    $totalAllCount = $totalAllCount ?? $menus->total();
    $categoryCounts = $categoryCounts ?? collect();
    $formMenu = $editingMenu ?? null;
    $isCreateMode = request()->boolean('create') && ! $formMenu;
@endphp

<style>
    .admin-menu-wrap {
        width: 100%;
        padding: 24px 28px;
        background: #f6f8f7;
        min-height: 100vh;
        color: #16241d;
        box-sizing: border-box;
    }
    .admin-top-bar {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 16px;
        flex-wrap: wrap;
        margin-bottom: 18px;
    }
    .admin-title {
        margin: 0;
        font-size: 24px;
        font-weight: 700;
        color: #132a1e;
        line-height: 1.25;
    }
    .admin-subtitle {
        margin: 4px 0 0;
        font-size: 13px;
        color: #5f6f66;
    }
    .admin-search-form {
        display: flex;
        align-items: center;
        gap: 8px;
        background: #fff;
        border: 1px solid #dce4df;
        border-radius: 999px;
        padding: 7px 14px;
        width: 320px;
        max-width: 100%;
    }
    .admin-search-form input {
        border: none;
        outline: none;
        width: 100%;
        font-size: 13px;
        background: transparent;
        color: #16241d;
    }
    .cat-pill-row {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
        margin-bottom: 14px;
    }
    .cat-pill-btn {
        display: inline-flex;
        align-items: center;
        padding: 7px 14px;
        border-radius: 999px;
        font-size: 12.5px;
        font-weight: 600;
        text-decoration: none;
        border: 1px solid #d5dfd9;
        background: #fff;
        color: #26382f;
        white-space: nowrap;
        transition: all 0.15s ease;
    }
    .cat-pill-btn.active {
        background: #144d37;
        border-color: #144d37;
        color: #fff;
    }
    .btn-add-menu {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 9px 16px;
        border-radius: 8px;
        background: #144d37;
        color: #fff;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        border: none;
        cursor: pointer;
        margin-bottom: 16px;
    }
    .admin-main-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.6fr) minmax(320px, 1fr);
        gap: 20px;
        align-items: start;
    }
    @media (max-width: 1024px) {
        .admin-main-grid {
            grid-template-columns: 1fr;
        }
    }
    .admin-card {
        background: #fff;
        border: 1px solid #e3eae5;
        border-radius: 14px;
        box-shadow: 0 2px 10px rgba(16, 36, 26, 0.03);
    }
    .menu-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
    }
    .menu-table thead th {
        text-align: left;
        padding: 12px 14px;
        font-size: 12px;
        font-weight: 600;
        color: #67776e;
        border-bottom: 1px solid #edf2ee;
        background: #fafcfb;
        white-space: nowrap;
    }
    .menu-table tbody td {
        padding: 12px 14px;
        border-bottom: 1px solid #f1f5f2;
        vertical-align: middle;
    }
    .menu-thumb-box {
        width: 42px;
        height: 42px;
        border-radius: 8px;
        background: #eef2ef;
        border: 1px solid #e2e8e4;
        overflow: hidden;
        flex-shrink: 0;
    }
    .menu-thumb-box img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }
    .stock-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 30px;
        padding: 3px 9px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
    }
    .stock-ok {
        background: #dcfce7;
        color: #15803d;
    }
    .stock-low {
        background: #fef3c7;
        color: #b45309;
    }
    .form-panel {
        padding: 18px;
    }
    .form-group {
        margin-bottom: 12px;
    }
    .form-label {
        display: block;
        font-size: 12px;
        font-weight: 600;
        color: #27372e;
        margin-bottom: 5px;
    }
    .form-control {
        width: 100%;
        padding: 8px 11px;
        border-radius: 8px;
        border: 1px solid #cfd9d3;
        font-size: 13px;
        color: #16241d;
        background: #fff;
        box-sizing: border-box;
    }
    .form-row-2 {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
    }
    .upload-box {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px;
        border: 1px dashed #c5d1ca;
        border-radius: 10px;
        background: #f9fbfa;
        margin-bottom: 14px;
    }
    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 8px;
        margin-top: 14px;
    }
    .btn-reset {
        padding: 8px 14px;
        border-radius: 8px;
        border: 1px solid #cfd9d3;
        background: #fff;
        color: #27372e;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
    }
    .btn-save {
        padding: 8px 16px;
        border-radius: 8px;
        border: none;
        background: #144d37;
        color: #fff;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
    }
</style>

<div class="admin-menu-wrap">
    <div class="admin-top-bar">
        <div>
            <h1 class="admin-title">Menu Cafe</h1>
            <p class="admin-subtitle">Kelola daftar menu, varian, harga, stok harian, dan foto produk.</p>
        </div>

        <form method="GET" action="{{ route('admin.menus.index') }}" class="admin-search-form">
            <input type="hidden" name="category" value="{{ $selectedCategory }}">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#788880" stroke-width="2">
                <circle cx="11" cy="11" r="8"></circle>
                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
            </svg>
            <input type="text" name="search" value="{{ $search }}" placeholder="Cari pesanan atau menu...">
        </form>
    </div>

    @if (session('success'))
        <div style="padding:10px 14px; border-radius:10px; background:#dcfce7; color:#166534; font-size:13px; margin-bottom:14px;">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div style="padding:10px 14px; border-radius:10px; background:#fee2e2; color:#991b1b; font-size:13px; margin-bottom:14px;">
            <ul style="margin:0; padding-left:18px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Tab Kategori Dinamis (mengikuti jumlah menu di database) --}}
    <div class="cat-pill-row">
        <a href="{{ route('admin.menus.index', ['category' => 'Semua', 'search' => $search]) }}"
           class="cat-pill-btn {{ $selectedCategory === 'Semua' ? 'active' : '' }}">
            Semua ({{ $totalAllCount }})
        </a>

        @foreach ($categories as $cat)
            @php $count = $categoryCounts[$cat] ?? 0; @endphp
            <a href="{{ route('admin.menus.index', ['category' => $cat, 'search' => $search]) }}"
               class="cat-pill-btn {{ $selectedCategory === $cat ? 'active' : '' }}">
                {{ $cat }} ({{ $count }})
            </a>
        @endforeach
    </div>

    <div>
        <a href="{{ route('admin.menus.index', ['category' => $selectedCategory, 'search' => $search, 'create' => 1]) }}"
           class="btn-add-menu">
            + Tambah Menu Baru
        </a>
    </div>

    <div class="admin-main-grid">
        {{-- Tabel Daftar Menu --}}
        <div class="admin-card" style="overflow:hidden;">
            <div style="overflow-x:auto;">
                <table class="menu-table">
                    <thead>
                        <tr>
                            <th>Menu</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($menus as $menu)
                            @php
                                $stockVal = (int) ($menu->stock ?? 0);
                                $variantText = $menu->temp_option ?: ($menu->spice_level ?: ($menu->size_option ?: '-'));
                            @endphp
                            <tr>
                                <td>
                                    <div style="display:flex; align-items:center; gap:10px;">
                                        <div class="menu-thumb-box">
                                            <img src="{{ $menu->image_url }}" alt="{{ $menu->name }}">
                                        </div>
                                        <div>
                                            <div style="font-weight:700; color:#132a1e;">{{ $menu->name }}</div>
                                            <div style="font-size:12px; color:#6b7b72;">{{ $variantText }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td style="color:#26382f;">{{ $menu->category }}</td>
                                <td style="font-weight:600; color:#132a1e; white-space:nowrap;">
                                    Rp {{ number_format((float) $menu->price, 0, ',', '.') }}
                                </td>
                                <td>
                                    <span class="stock-badge {{ $stockVal <= 5 ? 'stock-low' : 'stock-ok' }}">
                                        {{ $stockVal }}
                                    </span>
                                </td>
                                <td style="white-space:nowrap;">
                                    <a href="{{ route('admin.menus.index', ['category' => $selectedCategory, 'search' => $search, 'edit' => $menu->id]) }}"
                                       style="color:#144d37; font-weight:700; text-decoration:none; margin-right:10px;">
                                        Edit
                                    </a>

                                    <form method="POST" action="{{ route('admin.menus.destroy', $menu->id) }}"
                                          style="display:inline;"
                                          onsubmit="return confirm('Hapus menu {{ addslashes($menu->name) }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                style="border:none; background:none; color:#dc2626; font-weight:600; font-size:12px; cursor:pointer; padding:0;">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="padding:24px; text-align:center; color:#67776e;">
                                    Belum ada menu pada kategori atau pencarian ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div style="padding:12px 14px;">
                {{ $menus->links() }}
            </div>
        </div>

        {{-- Panel Form Tambah / Edit Menu --}}
        <div class="admin-card form-panel">
            <div style="display:flex; justify-content:space-between; align-items:center; gap:8px; margin-bottom:14px;">
                <h2 style="margin:0; font-size:16px; font-weight:700; color:#132a1e;">
                    @if ($formMenu)
                        Edit Menu: {{ $formMenu->name }}
                    @elseif ($isCreateMode)
                        Tambah Menu Baru
                    @else
                        Kelola Menu
                    @endif
                </h2>

                @if ($formMenu)
                    <form method="POST" action="{{ route('admin.menus.destroy', $formMenu->id) }}"
                          onsubmit="return confirm('Hapus menu ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                title="Hapus menu"
                                style="border:1px solid #fecaca; background:#fef2f2; color:#dc2626; border-radius:8px; padding:6px 9px; cursor:pointer; font-size:12px;">
                            Hapus
                        </button>
                    </form>
                @endif
            </div>

            <form method="POST"
                  enctype="multipart/form-data"
                  action="{{ $formMenu ? route('admin.menus.update', $formMenu->id) : route('admin.menus.store') }}">
                @csrf
                @if ($formMenu)
                    @method('PUT')
                @endif

                <div class="upload-box">
                    <div class="menu-thumb-box" style="width:52px; height:52px;">
                        <img src="{{ $formMenu ? $formMenu->image_url : asset('images/americano (2).png') }}" alt="Preview Foto">
                    </div>
                    <div style="flex:1;">
                        <div style="font-size:12px; font-weight:700; color:#132a1e;">Foto Produk Menu</div>
                        <div style="font-size:11px; color:#6b7b72; margin-bottom:6px;">Format JPG/PNG, maksimal 2 MB.</div>
                        <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp" style="font-size:11.5px; width:100%;">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Nama Menu</label>
                    <input type="text" name="name" class="form-control" required
                           value="{{ old('name', $formMenu->name ?? '') }}">
                </div>

                <div class="form-row-2 form-group">
                    <div>
                        <label class="form-label">Kategori</label>
                        <select name="category" class="form-control" required>
                            @foreach ($categories as $cat)
                                @php $currentCat = old('category', $formMenu->category ?? ($selectedCategory !== 'Semua' ? $selectedCategory : ($categories[0] ?? 'Kopi'))); @endphp
                                <option value="{{ $cat }}" {{ $currentCat === $cat ? 'selected' : '' }}>
                                    {{ $cat }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Varian</label>
                        <input type="text" name="temp_option" class="form-control"
                               placeholder="Contoh: Iced / Hot"
                               value="{{ old('temp_option', $formMenu->temp_option ?? '') }}">
                    </div>
                </div>

                <div class="form-row-2 form-group">
                    <div>
                        <label class="form-label">Harga (Rp)</label>
                        <input type="number" name="price" class="form-control" min="0" step="500" required
                               value="{{ old('price', $formMenu->price ?? '') }}">
                    </div>
                    <div>
                        <label class="form-label">Stok Tersedia</label>
                        <input type="number" name="stock" class="form-control" min="0" required
                               value="{{ old('stock', $formMenu->stock ?? 10) }}">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Deskripsi Singkat</label>
                    <textarea name="description" rows="2" class="form-control">{{ old('description', $formMenu->description ?? '') }}</textarea>
                </div>

                <div class="form-actions">
                    <a href="{{ route('admin.menus.index', ['category' => $selectedCategory, 'search' => $search]) }}"
                       class="btn-reset">Reset</a>
                    <button type="submit" class="btn-save">Simpan Menu</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection