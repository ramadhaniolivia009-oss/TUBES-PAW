@extends('layouts.app')

@section('title', 'Menu Mood Station Cafe')

@section('content')
@php
    $mode = $mode ?? 'dine-in';
    $selectedCategory = $selectedCategory ?? 'Semua';
    $search = $search ?? '';
    $location = $location ?? 'Purwokerto Selatan';
    $allCategories = array_merge(['Semua'], $categories ?? []);
@endphp

<div class="hero-header">
    <div class="hero-top">
        <div>
            @if ($mode === 'delivery')
                <div class="table-label">Lokasi</div>
                <div class="table-value" style="cursor: pointer;" onclick="toggleLocationBox()" title="Ubah lokasi pengantaran">
                    <span id="current-location-label">{{ $location }}</span> ⌄
                </div>
            @else
                <div class="table-label">No. Meja</div>
                <div class="table-value">Meja 8 ⌄</div>
            @endif
        </div>
        <button type="button" class="cart-icon-btn" onclick="document.getElementById('floating-bar').scrollIntoView({ behavior: 'smooth' })" title="Keranjang">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="9" cy="21" r="1"></circle>
                <circle cx="20" cy="21" r="1"></circle>
                <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
            </svg>
        </button>
    </div>

    @if ($mode === 'delivery')
        <form method="GET" action="{{ route('menus.index') }}" id="location-picker-form" style="display: none; margin-top: 10px; gap: 6px; align-items: center;">
            <input type="hidden" name="mode" value="delivery">
            <input type="hidden" name="category" value="{{ $selectedCategory }}">
            <input type="hidden" name="search" value="{{ $search }}">
            <input type="text"
                   name="location"
                   value="{{ $location }}"
                   placeholder="Masukkan lokasi pengantaran"
                   style="flex: 1; padding: 7px 11px; border-radius: 10px; border: 1px solid rgba(255,255,255,0.2); background: rgba(0,0,0,0.25); color: #fff; font-size: 12px;">
            <button type="submit"
                    style="padding: 7px 12px; border-radius: 10px; border: none; background: #fff; color: #163327; font-size: 12px; font-weight: 700; cursor: pointer;">
                Simpan
            </button>
        </form>
    @endif
</div>

<form method="GET" action="{{ route('menus.index') }}" class="search-row">
    <input type="hidden" name="mode" value="{{ $mode }}">
    <input type="hidden" name="category" value="{{ $selectedCategory }}">
    @if ($mode === 'delivery')
        <input type="hidden" name="location" value="{{ $location }}">
    @endif
    <div class="search-box">
        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="#8b9993" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="11" cy="11" r="8"></circle>
            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
        </svg>
        <input type="text" name="search" value="{{ $search }}" placeholder="Search">
    </div>
    <button type="submit" class="filter-btn" title="Cari / Filter">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <line x1="4" y1="21" x2="4" y2="14"></line>
            <line x1="4" y1="10" x2="4" y2="3"></line>
            <line x1="12" y1="21" x2="12" y2="12"></line>
            <line x1="12" y1="8" x2="12" y2="3"></line>
            <line x1="20" y1="21" x2="20" y2="16"></line>
            <line x1="20" y1="12" x2="20" y2="3"></line>
            <line x1="1" y1="14" x2="7" y2="14"></line>
            <line x1="9" y1="8" x2="15" y2="8"></line>
            <line x1="17" y1="16" x2="23" y2="16"></line>
        </svg>
    </button>
</form>

<div class="content-pad">
    <div class="promo-banner">
        <img src="{{ asset('images/Cappucino.png') }}" alt="Promo Ngopi Pagi Moods">
        <div class="promo-text">
            <span class="promo-badge">Promo</span>
            <div class="promo-lines">
                <span class="promo-line">Ngopi Pagi</span>
                <span class="promo-line">Moods</span>
            </div>
        </div>
    </div>

    <div class="cat-tabs">
        @foreach ($allCategories as $cat)
            <a href="{{ route('menus.index', array_filter(['mode' => $mode, 'category' => $cat, 'search' => $search, 'location' => $mode === 'delivery' ? $location : null])) }}"
               class="cat-pill {{ $selectedCategory === $cat ? 'active' : '' }}">
                {{ $cat }}
            </a>
        @endforeach
    </div>

    <div class="menu-grid">
        @forelse ($menus as $menu)
            @php $stockVal = $menu->stock ?? 0; @endphp
            <div class="menu-card">
                <a href="{{ route('menus.show', ['menu' => $menu->id, 'mode' => $mode]) }}">
                    <img src="{{ $menu->image_url }}" alt="{{ $menu->name }}" class="menu-thumb">
                </a>
                <a href="{{ route('menus.show', ['menu' => $menu->id, 'mode' => $mode]) }}" class="menu-title">{{ $menu->name }}</a>
                <div class="menu-sub">
                    {{ $menu->temp_option ?: ($menu->size_option ?: $menu->category) }} •
                    Stok: {{ $stockVal > 0 ? $stockVal : 'Habis' }}
                </div>
                <div class="menu-bottom">
                    <div>
                        <span class="price-caption">Mulai</span>
                        <span class="price-val">Rp. {{ number_format((float) $menu->price, 0, ',', '.') }}</span>
                    </div>
                    @if ($stockVal > 0)
                        <button type="button"
                                class="add-btn"
                                onclick="addQuickItem({{ $menu->id }}, '{{ addslashes($menu->name) }}', {{ (float) $menu->price }}, {{ $stockVal }})"
                                title="Pilih menu">+</button>
                    @else
                        <button type="button"
                                class="add-btn"
                                disabled
                                style="opacity: 0.45; cursor: not-allowed;"
                                title="Stok habis">×</button>
                    @endif
                </div>
            </div>
        @empty
            <div class="empty-box">
                Belum ada menu pada kategori atau pencarian ini.
            </div>
        @endforelse
    </div>

    <div style="margin-top: 14px;">
        {{ $menus->links() }}
    </div>
</div>

<div class="floating-cart" id="floating-bar">
    <div>
        <div style="font-size:12px; font-weight:700;" id="picked-count">0 Produk Terpilih</div>
        <div style="font-size:11px; color:#cbd5d0;" id="picked-total">Rp. 0</div>
    </div>
    <a href="{{ $menus->first() ? route('menus.show', ['menu' => $menus->first()->id, 'mode' => $mode]) : route('menus.index', ['mode' => $mode]) }}"
       id="lihat-pilihan-btn"
       class="cart-pill-btn">Lihat Pilihan</a>
</div>

<script>
    let pickedCount = 0;
    let pickedTotal = 0;
    const pickedPerMenu = {};
    const baseMenuUrl = "{{ url('/menu') }}";
    const currentMode = "{{ $mode }}";

    function toggleLocationBox() {
        const form = document.getElementById('location-picker-form');
        if (!form) return;
        form.style.display = (form.style.display === 'none' || !form.style.display) ? 'flex' : 'none';
    }

    function addQuickItem(id, name, price, maxStock = 999999) {
        const currentPicked = pickedPerMenu[id] || 0;
        if (currentPicked >= Number(maxStock)) {
            alert(`Stok ${name} hanya tersisa ${maxStock}.`);
            return;
        }

        pickedPerMenu[id] = currentPicked + 1;
        pickedCount += 1;
        pickedTotal += Number(price || 0);
        document.getElementById('picked-count').textContent = `${pickedCount} Produk Terpilih`;
        document.getElementById('picked-total').textContent = `Rp. ${pickedTotal.toLocaleString('id-ID')}`;

        const detailBtn = document.getElementById('lihat-pilihan-btn');
        if (detailBtn && id) {
            detailBtn.href = `${baseMenuUrl}/${id}?mode=${encodeURIComponent(currentMode)}`;
        }
    }
</script>
@endsection