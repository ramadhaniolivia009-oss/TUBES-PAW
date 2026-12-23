@extends('layouts.admin')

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
    .admin-hero {
        background: #17352a;
        color: #fff;
        padding: 22px 28px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        flex-wrap: wrap;
    }
    .admin-hero h1 { margin: 0; font-size: 24px; font-weight: 700; }
    .admin-hero p { margin: 4px 0 0; font-size: 12.5px; color: #c7d6cf; }
    .admin-search {
        display: flex;
        align-items: center;
        gap: 8px;
        background: #fff;
        border-radius: 999px;
        padding: 9px 16px;
        width: 310px;
        max-width: 100%;
    }
    .admin-search input {
        border: 0;
        outline: 0;
        width: 100%;
        min-width: 0;
        font-size: 13px;
        color: #16241d;
    }
    .admin-body { padding: 22px 28px 36px; min-width: 0; }
    .cat-row { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 14px; }
    .cat-pill {
        padding: 7px 14px;
        border-radius: 999px;
        border: 1px solid #d4dcd7;
        background: #fff;
        color: #24362d;
        font-size: 12.5px;
        font-weight: 600;
        text-decoration: none;
        white-space: nowrap;
    }
    .cat-pill.active { background: #0f4c38; border-color: #0f4c38; color: #fff; }
    .btn-add {
        display: inline-flex;
        align-items: center;
        padding: 10px 16px;
        border-radius: 8px;
        background: #0f4c38;
        color: #fff;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        margin-bottom: 18px;
    }
    .menu-layout {
        display: grid;
        grid-template-columns: minmax(0, 1.35fr) minmax(320px, 420px);
        gap: 22px;
        align-items: start;
    }
    .menu-layout > * { min-width: 0; }
    @media (max-width: 1180px) {
        .menu-layout { grid-template-columns: minmax(0, 1fr); }
    }
    .panel-card {
        background: #fff;
        border: 1px solid #dfe6e2;
        border-radius: 16px;
        box-shadow: 0 2px 10px rgba(15, 35, 25, 0.04);
        min-width: 0;
    }
    .menu-table { width: 100%; border-collapse: collapse; font-size: 13px; }
    .menu-table th {
        text-align: left;
        padding: 13px 16px;
        font-size: 12px;
        color: #5b6b62;
        border-bottom: 1px solid #edf2ef;
        white-space: nowrap;
    }
    .menu-table td {
        padding: 12px 16px;
        border-bottom: 1px solid #f1f5f3;
        vertical-align: middle;
    }
    .thumb {
        width: 44px;
        height: 44px;
        border-radius: 8px;
        object-fit: cover;
        border: 1px solid #e2e8e4;
        flex-shrink: 0;
    }
    .stock-badge {
        display: inline-flex;
        min-width: 28px;
        height: 24px;
        padding: 0 8px;
        align-items: center;
        justify-content: center;
        border-radius: 999px;
        font-size: 11.5px;
        font-weight: 700;
        background: #fef3c7;
        color: #b45309;
    }
    .stock-badge.ok { background: #dcfce7; color: #15803d; }
    .form-wrap { padding: 20px; }
    .upload-box {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px;
        border: 1px dashed #cfd8d3;
        border-radius: 12px;
        background: #fafcfb;
        margin-bottom: 14px;
        min-width: 0;
    }
    .upload-box > div { min-width: 0; }
    .field { margin-bottom: 12px; }
    .field label { display: block; font-size: 12px; font-weight: 600; margin-bottom: 5px; }
    .field input, .field select, .field textarea {
        width: 100%;
        min-width: 0;
        padding: 9px 12px;
        border-radius: 8px;
        border: 1px solid #cfd8d3;
        font-size: 13px;
        background: #fff;
    }
    .row-2 {
        display: grid;
        grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
        gap: 12px;
    }
    .row-2 > div { min-width: 0; }
    .actions { display: flex; justify-content: flex-end; gap: 8px; margin-top: 14px; }
    .btn-reset {
        padding: 8px 14px;
        border-radius: 8px;
        border: 1px solid #cfd8d3;
        background: #fff;
        color: #16241d;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
    }
    .btn-save {
        padding: 8px 16px;
        border-radius: 8px;
        border: 0;
        background: #0f4c38;
        color: #fff;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
    }
</style>

<div class="admin-hero">
    <div>
        <h1>Menu Cafe</h1>
        <p>Kelola daftar menu, varian, harga, stok harian, dan foto produk.</p>
    </div>

    <form method="GET" action="{{ route('admin.menus.index') }}" class="admin-search">
        <input type="hidden" name="category" value="{{ $selectedCategory }}">
        <input type="text" name="search" value="{{ $search }}" placeholder="Cari pesanan atau menu...">
    </form>
</div>

<div class="admin-body">
    @if (session('success'))
        <div style="padding:10px 14px;border-radius:10px;background:#dcfce7;color:#166534;font-size:13px;margin-bottom:14px;">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div style="padding:10px 14px;border-radius:10px;background:#fee2e2;color:#991b1b;font-size:13px;margin-bottom:14px;">
            <ul style="margin:0;padding-left:18px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="cat-row">
        <a href="{{ route('admin.menus.index', ['category' => 'Semua', 'search' => $search]) }}"
           class="cat-pill {{ $selectedCategory === 'Semua' ? 'active' : '' }}">
            Semua ({{ $totalAllCount }})
        </a>
        @foreach ($categories as $cat)
            <a href="{{ route('admin.menus.index', ['category' => $cat, 'search' => $search]) }}"
               class="cat-pill {{ $selectedCategory === $cat ? 'active' : '' }}">
                {{ $cat }} ({{ $categoryCounts[$cat] ?? 0 }})
            </a>
        @endforeach
    </div>

    <a href="{{ route('admin.menus.index', ['category' => $selectedCategory, 'search' => $search, 'create' => 1]) }}"
       class="btn-add">+ Tambah Menu Baru</a>

    <div class="menu-layout">
        <div class="panel-card" style="overflow:hidden;">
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
                                    <div style="display:flex;align-items:center;gap:12px;min-width:0;">
                                        <img src="{{ $menu->image_url }}" alt="{{ $menu->name }}" class="thumb">
                                        <div style="min-width:0;">
                                            <div style="font-weight:700;">{{ $menu->name }}</div>
                                            <div style="font-size:11.5px;color:#6b7b72;">{{ $variantText }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $menu->category }}</td>
                                <td style="font-weight:600;white-space:nowrap;">Rp {{ number_format((float) $menu->price, 0, ',', '.') }}</td>
                                <td><span class="stock-badge {{ $stockVal > 5 ? 'ok' : '' }}">{{ $stockVal }}</span></td>
                                <td>
                                    <a href="{{ route('admin.menus.index', ['category' => $selectedCategory, 'search' => $search, 'edit' => $menu->id]) }}"
                                       style="color:#0f4c38;font-weight:700;text-decoration:none;">Edit</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="padding:24px;text-align:center;color:#6b7b72;">Belum ada menu.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div style="padding:12px 16px;">{{ $menus->links() }}</div>
        </div>

        <div class="panel-card form-wrap">
            <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;margin-bottom:14px;">
                <h2 style="margin:0;font-size:16px;font-weight:700;">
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
                          onsubmit="return confirm('Hapus menu {{ addslashes($formMenu->name) }}?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" style="border:1px solid #fecaca;background:#fef2f2;color:#dc2626;border-radius:8px;padding:6px 10px;font-size:12px;cursor:pointer;">
                            Hapus
                        </button>
                    </form>
                @endif
            </div>

            <form method="POST" enctype="multipart/form-data"
                  action="{{ $formMenu ? route('admin.menus.update', $formMenu->id) : route('admin.menus.store') }}">
                @csrf
                @if ($formMenu) @method('PUT') @endif

                <div class="upload-box">
                    <img id="menu-preview"
                         src="{{ $formMenu && $formMenu->image_url ? $formMenu->image_url : asset('images/Cappucino.png') }}"
                         alt="Preview" class="thumb" style="width:60px;height:60px;">
                    <div style="flex:1;">
                        <div style="font-size:12px;font-weight:700;">Foto Produk Menu</div>
                        <div style="font-size:11px;color:#6b7b72;margin-bottom:6px;">Format JPG/PNG, maksimal 2 MB.</div>
                        <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp" style="font-size:11.5px;width:100%;"
                               onchange="previewMenuPhoto(this)">
                    </div>
                </div>

                <div class="field">
                    <label>Nama Menu</label>
                    <input type="text" name="name" required value="{{ old('name', $formMenu->name ?? '') }}">
                </div>

                <div class="row-2 field">
                    <div>
                        <label>Kategori</label>
                        <select name="category" required>
                            @foreach ($categories as $cat)
                                @php $currentCat = old('category', $formMenu->category ?? ($selectedCategory !== 'Semua' ? $selectedCategory : ($categories[0] ?? 'Kopi'))); @endphp
                                <option value="{{ $cat }}" {{ $currentCat === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label>Varian</label>
                        <input type="text" name="temp_option" placeholder="Contoh: Iced / Hot"
                               value="{{ old('temp_option', $formMenu->temp_option ?? '') }}">
                    </div>
                </div>

                <div class="row-2 field">
                    <div>
                        <label>Harga (Rp)</label>
                        <input type="number" name="price" min="0" step="500" required
                               value="{{ old('price', $formMenu->price ?? '') }}">
                    </div>
                    <div>
                        <label>Stok Tersedia</label>
                        <input type="number" name="stock" min="0" required
                               value="{{ old('stock', $formMenu->stock ?? 10) }}">
                    </div>
                </div>

                <div class="field">
                    <label>Deskripsi Singkat</label>
                    <textarea name="description" rows="2">{{ old('description', $formMenu->description ?? '') }}</textarea>
                </div>

                <div class="actions">
                    <a href="{{ route('admin.menus.index', ['category' => $selectedCategory, 'search' => $search]) }}"
                       class="btn-reset">Reset</a>
                    <button type="submit" class="btn-save">Simpan Menu</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function previewMenuPhoto(input) {
        if (!input.files || !input.files[0]) return;
        const reader = new FileReader();
        reader.onload = (e) => {
            const img = document.getElementById('menu-preview');
            if (img) img.src = e.target.result;
        };
        reader.readAsDataURL(input.files[0]);
    }
</script>
@endsection