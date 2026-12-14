@extends('admin.layout')

@section('title', 'Opname - Gudang Moods')
@section('page-title', 'Stok Opname')

@php
    $activePage = 'opname';
@endphp

@section('content')

<style>
    .ms-opname-session {
        background: #f3faf6;
        border: 1px solid #dcebe3;
        border-radius: 9px;
        padding: 13px;
        margin-bottom: 13px;
    }

    .ms-session-label {
        font-size: 9px;
        color: #77817b;
        margin-bottom: 7px;
    }

    .ms-session-title {
        font-size: 13px;
        font-weight: bold;
        color: #07594c;
    }

    .ms-session-info {
        font-size: 10px;
        color: #77817b;
        margin-top: 7px;
    }

    .ms-progress {
        height: 7px;
        background: #e3eae5;
        border-radius: 10px;
        overflow: hidden;
        margin-top: 12px;
    }

    .ms-progress-bar {
        width: 65%;
        height: 100%;
        background: #159b68;
        border-radius: 10px;
    }

    .ms-opname-stats {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 7px;
        margin-bottom: 13px;
    }

    .ms-opname-stat {
        border: 1px solid #e7ece9;
        border-radius: 8px;
        padding: 10px 7px;
    }

    .ms-opname-stat small {
        display: block;
        font-size: 9px;
        color: #77817b;
    }

    .ms-opname-stat strong {
        display: block;
        font-size: 18px;
        margin: 7px 0;
    }

    .ms-opname-stat span {
        font-size: 9px;
    }

    .ms-opname-search {
        width: 100%;
        padding: 11px;
        border: 1px solid #e5eae7;
        border-radius: 7px;
        margin-bottom: 10px;
        font-size: 11px;
    }

    .ms-scan-button {
        width: 100%;
        padding: 12px;
        background: #07594c;
        color: white;
        border: none;
        border-radius: 7px;
        font-size: 11px;
        font-weight: bold;
        margin-bottom: 13px;
    }

    .ms-opname-item {
        border: 1px solid #e8ece9;
        border-radius: 9px;
        padding: 12px;
        margin-bottom: 9px;
    }

    .ms-opname-item-top {
        display: flex;
        justify-content: space-between;
        gap: 8px;
    }

    .ms-opname-item strong {
        font-size: 11px;
    }

    .ms-opname-item small {
        display: block;
        color: #89928d;
        font-size: 9px;
        margin-top: 5px;
    }

    .ms-count-input {
        width: 75px;
        padding: 8px;
        border: 1px solid #dfe7e2;
        border-radius: 6px;
        text-align: center;
        font-size: 12px;
    }

    .ms-difference {
        margin-top: 10px;
        padding-top: 9px;
        border-top: 1px solid #edf0ee;
        font-size: 10px;
        display: flex;
        justify-content: space-between;
    }

    .ms-opname-note {
        width: 100%;
        min-height: 65px;
        border: 1px solid #e5eae7;
        border-radius: 7px;
        padding: 10px;
        font-family: inherit;
        font-size: 10px;
        resize: vertical;
    }

    .ms-opname-actions {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 8px;
        margin-top: 12px;
    }

    .ms-opname-actions button {
        padding: 11px 5px;
        border: 1px solid #dfe7e2;
        border-radius: 6px;
        background: white;
        font-size: 10px;
    }

    .ms-opname-actions .primary {
        background: #07594c;
        color: white;
        border-color: #07594c;
    }
</style>

<section class="ms-opname-session">

    <div class="ms-session-label">SESI OPNAME AKTIF</div>

    <div class="ms-session-title">
        Audit Stok Mingguan
    </div>

    <div class="ms-session-info">
        13 Desember 2026 · Gudang Utama
    </div>

    <div class="ms-session-info">
        Progress pemeriksaan: 65%
    </div>

    <div class="ms-progress">
        <div class="ms-progress-bar"></div>
    </div>

</section>

<section class="ms-opname-stats">

    <div class="ms-opname-stat">
        <small>SESUAI</small>
        <strong style="color:#159b68;">85</strong>
        <span>Item</span>
    </div>

    <div class="ms-opname-stat">
        <small>KURANG</small>
        <strong style="color:#d94e57;">8</strong>
        <span>Item</span>
    </div>

    <div class="ms-opname-stat">
        <small>LEBIH</small>
        <strong style="color:#d69b26;">3</strong>
        <span>Item</span>
    </div>

</section>

<section>

    <input
        type="text"
        class="ms-opname-search"
        placeholder="⌕ Cari nama bahan atau SKU..."
    >

    <button type="button" class="ms-scan-button">
        ▣ Scan Barcode Rak / SKU
    </button>

</section>

<section>

    <div class="ms-opname-item">

        <div class="ms-opname-item-top">
            <div>
                <strong>Fresh Milk Pasteurisasi 1L</strong>
                <small>RM-082 · Chiller A1</small>
                <small>Stok sistem: 15 Kotak</small>
            </div>

            <div>
                <input type="number" class="ms-count-input" value="14">
            </div>
        </div>

        <div class="ms-difference">
            <span>Selisih stok</span>
            <strong style="color:#d94e57;">-1 Kotak</strong>
        </div>

    </div>

    <div class="ms-opname-item">

        <div class="ms-opname-item-top">
            <div>
                <strong>Sirup Karamel Monin 750ml</strong>
                <small>RM-043 · Rak B2</small>
                <small>Stok sistem: 8 Botol</small>
            </div>

            <div>
                <input type="number" class="ms-count-input" value="8">
            </div>
        </div>

        <div class="ms-difference">
            <span>Selisih stok</span>
            <strong style="color:#159b68;">0 Botol</strong>
        </div>

    </div>

</section>

<section class="ms-admin-card">

    <h2>Catatan Selisih</h2>

    <textarea
        class="ms-opname-note"
        placeholder="Tuliskan alasan selisih stok, misalnya bahan rusak atau terbuang..."
    ></textarea>

    <div class="ms-opname-actions">
        <button type="button">Simpan Draf</button>
        <button type="button" class="primary">
            Selesaikan & Sinkronkan
        </button>
    </div>

</section>

@endsection