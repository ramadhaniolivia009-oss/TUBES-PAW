@extends('admin.layout')

@section('title', 'Mutasi - Gudang Moods')
@section('page-title', 'Mutasi')

@php
    $activePage = 'mutasi';
@endphp

@section('content')

<style>
    .ms-mutation-info {
        border: 1px solid #dcebe3;
        background: #f5fbf7;
        padding: 11px;
        border-radius: 8px;
        font-size: 10px;
        margin-bottom: 13px;
    }

    .ms-date-box {
        border: 1px solid #e5eae7;
        padding: 12px;
        border-radius: 8px;
        font-size: 11px;
        margin-bottom: 12px;
        text-align: center;
    }

    .ms-mutation-tabs {
        display: flex;
        gap: 6px;
        margin-bottom: 12px;
    }

    .ms-mutation-tabs button {
        flex: 1;
        border: 1px solid #e3e9e5;
        background: white;
        padding: 9px 3px;
        border-radius: 20px;
        font-size: 10px;
    }

    .ms-mutation-tabs button.active {
        background: #07594c;
        color: white;
        border-color: #07594c;
    }

    .ms-mutation-stats {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 7px;
        margin-bottom: 13px;
    }

    .ms-mutation-stat {
        border: 1px solid #e7ece9;
        border-radius: 8px;
        padding: 10px 7px;
        min-width: 0;
    }

    .ms-mutation-stat small {
        display: block;
        font-size: 9px;
        color: #77817b;
    }

    .ms-mutation-stat strong {
        display: block;
        font-size: 19px;
        margin: 8px 0 4px;
    }

    .ms-mutation-stat span {
        font-size: 9px;
        color: #89928d;
    }

    .ms-in { color: #159b68; }
    .ms-out { color: #d94e57; }
    .ms-diff { color: #d94e57; }

    .ms-mutation-actions {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 8px;
        margin-bottom: 15px;
    }

    .ms-mutation-actions button {
        padding: 10px 5px;
        border: 1px solid #e1e8e4;
        background: white;
        border-radius: 6px;
        font-size: 10px;
    }

    .ms-activity-title {
        font-size: 12px;
        font-weight: bold;
        margin-bottom: 12px;
    }

    .ms-activity-item {
        border-left: 2px solid #dce9e2;
        padding: 0 0 15px 12px;
        margin-left: 4px;
        position: relative;
    }

    .ms-activity-item::before {
        content: "";
        position: absolute;
        left: -5px;
        top: 2px;
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #159b68;
    }

    .ms-activity-item:last-child {
        border-left-color: transparent;
    }

    .ms-activity-heading {
        display: flex;
        justify-content: space-between;
        gap: 5px;
        font-size: 10px;
        margin-bottom: 7px;
    }

    .ms-activity-item strong {
        font-size: 11px;
    }

    .ms-activity-item p {
        font-size: 10px;
        color: #77817b;
        margin: 6px 0;
    }

    .ms-activity-value {
        float: right;
        color: #d94e57;
        font-size: 11px;
        font-weight: bold;
    }
</style>

<div class="ms-mutation-info">
    <span class="ms-dot"></span>
    68 Transaksi POS otomatis hari ini.
    <span style="float:right;color:#159b68;">● Aktif</span>
</div>

<div class="ms-date-box">
    ‹ &nbsp;&nbsp; ▣ Minggu, 01 Nov 2026
    <span style="color:#89928d;">(Hari ini)</span>
    &nbsp;&nbsp; ›
</div>

<div class="ms-mutation-tabs">
    <button type="button" class="active">Semua (72)</button>
    <button type="button">Keluar / POS (68)</button>
    <button type="button">Masuk / Supplier (3)</button>
</div>

<div class="ms-mutation-stats">

    <div class="ms-mutation-stat">
        <small>MASUK</small>
        <strong class="ms-in">+85</strong>
        <span>Unit</span>
        <small>Supplier PO</small>
    </div>

    <div class="ms-mutation-stat">
        <small>KELUAR POS</small>
        <strong class="ms-out">-142</strong>
        <span>Unit</span>
        <small>Kasir POS</small>
    </div>

    <div class="ms-mutation-stat">
        <small>SELISIH</small>
        <strong class="ms-diff">-3</strong>
        <span>Unit</span>
        <small>Booster/Spoil</small>
    </div>

</div>

<div class="ms-mutation-actions">
    <button type="button">♧ Unduh Rekap</button>
    <button type="button">☷ Filter Menu POS</button>
</div>

<section class="ms-admin-card">

    <div class="ms-activity-title">
        AKTIVITAS BAHAN HARI INI
        <span style="float:right;font-size:9px;color:#89928d;">
            15:42 WIB
        </span>
    </div>

    <div class="ms-activity-item">

        <div class="ms-activity-heading">
            <strong>POS #1042</strong>
            <span style="color:#89928d;">15:42 WIB</span>
        </div>

        <strong>Es Kopi Susu Aren ×4</strong>

        <p>Espresso Blend</p>
        <span class="ms-activity-value">-72 gr</span>

        <p>Fresh Milk Greenfields</p>
        <span class="ms-activity-value">-480 ml</span>

        <p>Sirup Gula Aren Organik</p>
        <span class="ms-activity-value">-80 ml</span>

    </div>

    <div class="ms-activity-item">

        <div class="ms-activity-heading">
            <strong>POS #1041</strong>
            <span style="color:#89928d;">15:38 WIB</span>
        </div>

        <strong>Kasir 02 (Dinda)</strong>

        <p>Mocha J08 × Dine In</p>
        <span class="ms-activity-value">-2 Kotak</span>

    </div>

</section>

@endsection