@extends('layouts.app')

@section('title', 'Menu Mood Station Cafe')

@section('content')
@php
    $mode = $mode ?? request('mode', 'dine-in');
    $selectedCategory = $selectedCategory ?? request('category', 'Semua');
    $search = $search ?? request('search', '');
    $allCategories = array_merge(['Semua'], $categories ?? []);
@endphp

<div class="hero-header">
    <div class="hero-top">
        <div>
            <div class="table-label">No. Meja</div>
            <div class="table-value">Meja 8 ▾</div>
        </div>
        <div class="header-links">
            <a href="{{ route('menus.index', ['mode' => 'dine-in', 'category' => $selectedCategory, 'search' => $search]) }}"
               class="mini-link {{ $mode === 'dine-in' ? 'active' : '' }}">Dine In</a>
            <a href="{{ route('menus.index', ['mode' => 'delivery', 'category' => $selectedCategory, 'search' => $search]) }}"
               class="mini-link {{ $mode === 'delivery' ? 'active' : '' }}">Delivery</a>
            <a href="{{ route('admin.menus.index') }}" class="mini-link">Admin</a>
        </div>
    </div>
</div>

<form method="GET" action="{{ route('menus.index') }}" class="search-row">
    <input type="hidden" name="mode" value="{{ $mode }}">
    <input type="hidden" name="category" value="{{ $selectedCategory }}">
    <div class="search-box">
        <span>🔍</span>
        <input type="text" name="search" value="{{ $search }}" placeholder="Search menu...">
    </div>
    <button type="submit" class="filter-btn" title="Cari / Filter">⚙</button>
</form>

<div class="content-pad">
    <div class="promo-banner">
        <img src="{{ asset('images/Cappucino.png') }}" alt="Promo Ngopi Pagi Moods">
        <div class="promo-text">
            <div class="promo-badge">Promo</div>
            <div class="promo-title">Ngopi Pagi<br>Moods</div>
        </div>
    </div>

    <div class="cat-tabs">
        @foreach ($allCategories as $cat)
            <a href="{{ route('menus.index', ['mode' => $mode, 'category' => $cat, 'search' => $search]) }}"
               class="cat-pill {{ $selectedCategory === $cat ? 'active' : '' }}">
                {{ $cat }}
            </a>
        @endforeach
    </div>

    <div class="menu-grid">
        @forelse ($menus as $menu)
            <div class="menu-card">
                <a href="{{ route('menus.show', $menu->id) }}">
                    <img src="{{ $menu->image_url }}" alt="{{ $menu->name }}" class="menu-thumb">
                </a>
                <a href="{{ route('menus.show', $menu->id) }}" class="menu-title">{{ $menu->name }}</a>
                <div class="menu-sub">
                    {{ $menu->temp_option ?: ($menu->size_option ?: $menu->category) }}
                </div>
                <div class="menu-bottom">
                    <div>
                        <span class="price-caption">Mulai</span>
                        <span class="price-val">Rp. {{ number_format((float) $menu->price, 0, ',', '.') }}</span>
                    </div>
                    <button type="button"
                            class="add-btn"
                            onclick="addQuickItem('{{ addslashes($menu->name) }}', {{ (float) $menu->price }})"
                            title="Pilih menu">+</button>
                </div>
            </div>
        @empty
            <div class="empty-box">
                Belum ada menu pada kategori atau pencarian ini.<br>
                <a href="{{ route('admin.menus.create') }}" style="color:#0f5139; font-weight:700; display:inline-block; margin-top:8px;">
                    + Tambah menu di Admin
                </a>
            </div>
        @endforelse
    </div>

    <div style="margin-top: 14px;">
        {{ $menus->links() }}
    </div>
</div>

<div class="floating-cart">
    <div>
        <div style="font-size:12px; font-weight:700;" id="picked-count">0 Produk Terpilih</div>
        <div style="font-size:11px; color:#cbd5d0;" id="picked-total">Rp. 0</div>
    </div>
    <a href="{{ route('menus.index', ['mode' => $mode]) }}" class="cart-pill-btn">Lihat Pilihan</a>
</div>

<script>
    let pickedCount = 0;
    let pickedTotal = 0;

    function addQuickItem(name, price) {
        pickedCount += 1;
        pickedTotal += Number(price || 0);
        document.getElementById('picked-count').textContent = `${pickedCount} Produk Terpilih`;
        document.getElementById('picked-total').textContent = `Rp. ${pickedTotal.toLocaleString('id-ID')}`;
    }
</script>
@endsection