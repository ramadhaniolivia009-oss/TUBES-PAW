@extends('admin.layout')

@section('title', 'Stok Bahan - Gudang Moods')
@section('page-title', 'Stok Bahan')

@php
    $activePage = 'stok';
@endphp

@section('content')

<section class="ms-total-card">

    <div class="ms-small-label">TOTAL BAHAN BAKU AKTIF</div>

    <div class="ms-total-number">
        148 <small>SKU</small>
    </div>

    <div class="ms-asset">
        Nilai Aset: Rp 42.850.000
    </div>

    <div class="ms-stock-stats">

        <div class="ms-stock-stat">
            <span class="ms-critical">● KRITIS</span>
            <strong>4</strong>
            <small>Segera Order</small>
        </div>

        <div class="ms-stock-stat">
            <span class="ms-warning">● MENIPIS</span>
            <strong>9</strong>
            <small>Dekat Batas</small>
        </div>

        <div class="ms-stock-stat">
            <span class="ms-safe">● AMAN</span>
            <strong>135</strong>
            <small>Stok Cukup</small>
        </div>

    </div>
</section>

<section>

    <input
        type="text"
        class="ms-search"
        placeholder="⌕ Cari nama bahan..."
    >

    <div class="ms-filters">
        <button class="ms-filter active">Semua 148</button>
        <button class="ms-filter">● Kritis</button>
        <button class="ms-filter">● Menipis</button>
        <button class="ms-filter">● Aman</button>
        <button class="ms-filter">Dairy & Susu</button>
    </div>

</section>

<section>

    <article class="ms-material">

        <div class="ms-material-top">

            <div class="ms-material-image">🥛</div>

            <div class="ms-material-info">
                <strong>Fresh Milk Pasteurisasi 1L</strong>
                <small>RM-082 · Chiller A1 / Dairy</small>
            </div>

            <div class="ms-material-stock">
                0 <small>/ 15 Kotak</small>
            </div>

        </div>

        <div class="ms-material-bottom">
            <small class="ms-critical">● Habis (Min. 15)</small>
            <small>Terakhir kasir: 8 menit lalu</small>
        </div>

        <div style="text-align:right;margin-top:8px;">
            <button type="button">Sesuaikan</button>
        </div>

    </article>

    <article class="ms-material">

        <div class="ms-material-top">

            <div class="ms-material-image">🍯</div>

            <div class="ms-material-info">
                <strong>Sirup Karamel Monin 750ml</strong>
                <small>RM-043 · Rak B2 / Sirup</small>
            </div>

            <div class="ms-material-stock">
                8 <small>/ 15 Botol</small>
            </div>

        </div>

        <div class="ms-material-bottom">
            <small class="ms-warning">● Menipis</small>
            <small>Stok perlu diperiksa</small>
        </div>

        <div style="text-align:right;margin-top:8px;">
            <button type="button">Sesuaikan</button>
        </div>

    </article>

</section>

<div class="ms-actions">
    <button type="button">♧ Sesuaikan Massal</button>
    <button type="button" class="primary">＋ Tambah Bahan</button>
</div>

@endsection