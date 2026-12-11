@extends('layouts.app')

@section('title', $menu->name . ' — Mood Station Cafe')

@section('content')
<div class="topbar">
    <div>
        <h1>{{ $menu->name }}</h1>
        <p class="muted">Kategori: {{ $menu->category }}</p>
    </div>
    <a class="btn" href="{{ route('menus.index') }}">Kembali ke Menu</a>
</div>

<div class="card">
    <div class="grid">
        <div class="full">
            <img
                src="{{ $menu->image_url }}"
                alt="{{ $menu->name }}"
                style="max-width: 300px; width: 100%; border-radius: 12px; display: block;"
            >
        </div>
        <div>
            <strong>Harga</strong>
            <p class="metric">Rp {{ number_format((float) $menu->price, 0, ',', '.') }}</p>
        </div>
        <div>
            <strong>Opsi Iced / Hot</strong>
            <p>{{ $menu->temp_option ?: '-' }}</p>
        </div>
        <div>
            <strong>Ukuran</strong>
            <p>{{ $menu->size_option ?: '-' }}</p>
        </div>
        <div>
            <strong>Tingkat Kepedasan</strong>
            <p>{{ $menu->spice_level ?: '-' }}</p>
        </div>
        <div class="full">
            <strong>Deskripsi</strong>
            <p>{{ $menu->description ?: 'Tidak ada deskripsi.' }}</p>
        </div>
    </div>
</div>
@endsection