@extends('admin.layout')

@section('title', 'Menu Cafe - Mood Station Admin Cafe')

@section('content')
@php
    $selectedCategory = $selectedCategory ?? 'Semua';
    $search = $search ?? '';
    $categories = $categories ?? \App\Models\Menu::CATEGORIES;
    $totalAllCount = $totalAllCount ?? $menus->total();
    $categoryCounts = $categoryCounts ?? collect();
    $formMenu = $editingMenu ?? ($menus->first() ?? null);
    $isCreateMode = request()->boolean('create') && ! $editingMenu;
@endphp

<style>
    .mc-page {
        width: 100%;
        min-height: 100vh;
        background: #f3f5f4;
        color: #16241d;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .mc-topbar {
        background: #14221c;
        color: #ffffff;
        padding: 20px 28px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        flex-wrap: wrap;
    }
    .mc-topbar h1 {
        margin: 0;
        font-size: 22px;
        font-weight: 700;
    }
    .mc-topbar p {
        margin: 4px 0 0;
        font-size: 13px;
        color: #a5b4ad;
    }
    .mc-search {
        display: flex;
        align-items: center;
        gap: 8px;
        background: #ffffff;
        border-radius: 999px;
        padding: 8px 16px;
        width: 280px;
        max-width: 100%;
    }
    .mc-search input {
        border: none;
        outline: none;
        width: 100%;
        font-size: 13px;
        color: #16241d;
        background: transparent;
    }
    .mc-body {
        padding: 22px 28px 36px;
    }
    .mc-filters {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 14px;
    }
    .mc-pill {
        display: inline-flex;
        align-items: center;
        padding: 7px 14px;
        border-radius: 999px;
        font-size: 12.5px;
        font-weight: 600;
        text-decoration: none;
        background: #ffffff;
        color: #26382f;
        border: 1px solid #d5dfd9;
    }
    .mc-pill.active {
        background: #0c4a39;
        color: #ffffff;
        border-color: #0c4a39;
    }
    .mc-add-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 9px 16px;
        border-radius: 8px;
        background: #0c4a39;
        color: #ffffff;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        margin-bottom: 18px;
    }
    .mc-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.7fr) minmax(320px, 1fr);
        gap: 20px;
        align-items: start;
    }
    @media (max-width: 1024px) {
        .mc-grid { grid-template-columns: 1fr; }
    }
    .mc-card {
        background: #ffffff;
        border: 1px solid #e1e7e4;
        border-radius: 14px;
        overflow: hidden;
    }
    table.mc-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
    }
    table.mc-table th {
        text-align: left;
        padding: 12px 14px;
        font-size: 12px;
        font-weight: 600;
        color: #67776e;
        background: #fafcfb;
        border-bottom: 1px solid #edf2ee;
    }
    table.mc-table td {
        padding: 12px 14px;
        border-bottom: 1px solid #f1f5f2;
        vertical-align: middle;
    }
    table.mc-table tr:last-child td { border-bottom: none; }
    .mc-thumb {
        width: 42px;
        height: 42px;
        border-radius: 8px;
        object-fit: cover;
        background: #eef2ef;
        border: 1px solid #e2e8e4;
        flex-shrink: 0;
    }
    .mc-stock {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 30px;
        padding: 3px 9px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
        background: #dcfce7;
        color: #15803d;
    }
    .mc-stock.low { background: #fef3c7; color: #b45309; }
    .mc-panel { padding: 20px; }
    .mc-upload {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px;
        border: 1px dashed #c5d1ca;
        border-radius: 10px;
        background: #f9fbfa;
        margin-bottom: 14px;
    }
    .mc-field { margin-bottom: 12px; }
    .mc-field label {
        display: block;
        font-size: 12px;
        font-weight: 600;
        color: #27372e;
        margin-bottom: 5px;
    }
    .mc-field input, .mc-field select, .mc-field textarea {
        width: 100%;
        padding: 8px 11px;
        border-radius: 8px;
        border: 1px solid #cfd9d3;
        font-size: 13px;
        font-family: inherit;
        background: #fff;
        color: #16241d;
    }
    .mc-row-2 {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
    }
    .mc-actions {
        display: flex;
        justify-content: flex-end;
        gap: 8px;
        margin-top: 14px;
    }
    .mc-btn-reset {
        padding: 8px 14px;
        border-radius: 8px;
        border: 1px solid #cfd9d3;
        background: #fff;
        color: #27372e;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
    }
    .mc-btn-save {
        padding: 8px 16px;
        border-radius: 8px;
        border: none;
        background: #0c4a39;
        color: #fff;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
    }
</style>

<div class="mc-page">
    <div class="mc-topbar">
        <div>
            <h1>Menu Cafe</h1>
            <p>Kelola daftar menu, varian, harga, stok harian, dan foto produk.</p>
        </div>
        <form method="GET" action="{{ route('admin.menus.index') }}" class="mc-search">
            <input type="hidden" name="category" value="{{ $selectedCategory }}">
            <i class="fa-solid fa-magnifying-glass" style="color:#788880;font-size:13px;"></i>
            <input type="text" name="search" value="{{ $search }}" placeholder="Cari pesanan atau menu...">
        </form>
    </div>

    <div class="mc-body">
        @if (session('success'))
            <div style="padding:10px 14px;border-radius:10px;background:#dcfce7;color:#166534;font-size:13px;margin-bottom:14px;">
                {{ session('success') }}
            </div>
        @endif

        <div class="mc-filters">
            <a href="{{ route('admin.menus.index', ['category' => 'Semua', 'search' => $search]) }}"
               class="mc-pill {{ $selectedCategory === 'Semua' ? 'active' : '' }}">
                Semua ({{ $totalAllCount }})
            </a>
            @foreach ($categories as $cat)
                <a href="{{ route('admin.menus.index', ['category' => $cat, 'search' => $search]) }}"
                   class="mc-pill {{ $selectedCategory === $cat ? 'active' : '' }}">
                    {{ $cat }} ({{ $categoryCounts[$cat] ?? 0 }})
                </a>
            @endforeach
        </div>

        <a href="{{ route('admin.menus.index', ['category' => $selectedCategory, 'search' => $search, 'create' => 1]) }}"
           class="mc-add-btn">
            + Tambah Menu Baru
        </a>

        <div class="mc-grid">
            <div class="mc-card">
                <div style="overflow-x:auto;">
                    <table class="mc-table">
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
                                        <div style="display:flex;align-items:center;gap:10px;">
                                            <img src="{{ $menu->image_url }}" alt="{{ $menu->name }}" class="mc-thumb">
                                            <div>
                                                <div style="font-weight:700;color:#132a1e;">{{ $menu->name }}</div>
                                                <div style="font-size:12px;color:#6b7b72;">{{ $variantText }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $menu->category }}</td>
                                    <td style="font-weight:600;white-space:nowrap;">
                                        Rp {{ number_format((float) $menu->price, 0, ',', '.') }}
                                    </td>
                                    <td>
                                        <span class="mc-stock {{ $stockVal <= 5 ? 'low' : '' }}">{{ $stockVal }}</span>
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.menus.index', ['category' => $selectedCategory, 'search' => $search, 'edit' => $menu->id]) }}"
                                           style="color:#0c4a39;font-weight:700;text-decoration:none;">
                                            Edit
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" style="text-align:center;padding:24px;color:#67776e;">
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

            <div class="mc-card mc-panel">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
                    <h2 style="margin:0;font-size:16px;font-weight:700;">
                        {{ ($formMenu && !$isCreateMode) ? 'Edit Menu: ' . $formMenu->name : 'Tambah Menu Baru' }}
                    </h2>
                    @if ($formMenu && !$isCreateMode)
                        <form method="POST" action="{{ route('admin.menus.destroy', $formMenu->id) }}"
                              onsubmit="return confirm('Hapus menu ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="border:1px solid #fecaca;background:#fef2f2;color:#dc2626;border-radius:8px;padding:6px 10px;cursor:pointer;">
                                <i class="fa-regular fa-trash-can"></i>
                            </button>
                        </form>
                    @endif
                </div>

                <form method="POST" enctype="multipart/form-data"
                      action="{{ ($formMenu && !$isCreateMode) ? route('admin.menus.update', $formMenu->id) : route('admin.menus.store') }}">
                    @csrf
                    @if ($formMenu && !$isCreateMode)
                        @method('PUT')
                    @endif

                    <div class="mc-upload">
                        <img src="{{ ($formMenu && !$isCreateMode) ? $formMenu->image_url : asset('images/Cappucino.png') }}"
                             alt="Preview" class="mc-thumb" style="width:52px;height:52px;">
                        <div style="flex:1;">
                            <div style="font-size:12px;font-weight:700;">Foto Produk Menu</div>
                            <div style="font-size:11px;color:#6b7b72;margin-bottom:5px;">Format JPG/PNG, maksimal 2 MB.</div>
                            <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp" style="font-size:11.5px;width:100%;">
                        </div>
                    </div>

                    <div class="mc-field">
                        <label>Nama Menu</label>
                        <input type="text" name="name" required
                               value="{{ old('name', ($formMenu && !$isCreateMode) ? $formMenu->name : '') }}">
                    </div>

                    <div class="mc-row-2 mc-field">
                        <div>
                            <label>Kategori</label>
                            <select name="category" required>
                                @foreach ($categories as $cat)
                                    @php $currentCat = old('category', ($formMenu && !$isCreateMode) ? $formMenu->category : 'Kopi'); @endphp
                                    <option value="{{ $cat }}" @selected($currentCat === $cat)>{{ $cat }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label>Varian</label>
                            <input type="text" name="temp_option" placeholder="Contoh: Iced / Hot"
                                   value="{{ old('temp_option', ($formMenu && !$isCreateMode) ? $formMenu->temp_option : '') }}">
                        </div>
                    </div>

                    <div class="mc-row-2 mc-field">
                        <div>
                            <label>Harga (Rp)</label>
                            <input type="number" name="price" min="0" step="500" required
                                   value="{{ old('price', ($formMenu && !$isCreateMode) ? $formMenu->price : '') }}">
                        </div>
                        <div>
                            <label>Stok Tersedia</label>
                            <input type="number" name="stock" min="0" required
                                   value="{{ old('stock', ($formMenu && !$isCreateMode) ? $formMenu->stock : 10) }}">
                        </div>
                    </div>

                    <div class="mc-field">
                        <label>Deskripsi Singkat</label>
                        <textarea name="description" rows="2">{{ old('description', ($formMenu && !$isCreateMode) ? $formMenu->description : '') }}</textarea>
                    </div>

                    <div class="mc-actions">
                        <a href="{{ route('admin.menus.index', ['category' => $selectedCategory, 'search' => $search]) }}" class="mc-btn-reset">Reset</a>
                        <button type="submit" class="mc-btn-save">Simpan Menu</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection