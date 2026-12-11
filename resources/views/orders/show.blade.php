<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informasi — Moods Station</title>
    <style>
        :root {
            --brand: #054c46;
            --brand-hover: #043934;
            --bg-outer: #3d3e3c;
            --surface: #ffffff;
            --card-soft: #f2f3f4;
            --border: #dfe2e5;
            --text: #111312;
            --label: #2c2f2e;
            --muted: #9a9ea3;
        }

        *, *::before, *::after {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: var(--bg-outer);
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            color: var(--text);
            display: flex;
            justify-content: center;
        }

        .phone-shell {
            width: 100%;
            max-width: 414px;
            min-height: 100vh;
            background: var(--surface);
            padding: 22px 20px 30px;
            display: flex;
            flex-direction: column;
        }

        .info-form {
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .top-bar {
            display: flex;
            align-items: center;
            margin-bottom: 26px;
        }

        .back-link {
            text-decoration: none;
            color: var(--text);
            font-size: 22px;
            line-height: 1;
            padding: 2px 6px 2px 0;
        }

        .page-title {
            flex: 1;
            text-align: center;
            margin: 0;
            margin-right: 26px;
            font-size: 16px;
            font-weight: 700;
            color: var(--text);
        }

        .section-heading {
            font-size: 14px;
            font-weight: 700;
            margin: 0 0 14px;
            color: var(--text);
        }

        .input-group {
            margin-bottom: 14px;
        }

        .input-group label {
            display: block;
            font-size: 13px;
            font-weight: 400;
            color: var(--label);
            margin-bottom: 6px;
        }

        .input-control {
            width: 100%;
            height: 40px;
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 0 12px;
            font-size: 13.5px;
            font-family: inherit;
            color: var(--text);
            background: #ffffff;
            outline: none;
        }

        .input-control:focus {
            border-color: var(--brand);
        }

        .summary-block {
            margin-top: 12px;
            margin-bottom: 24px;
        }

        .summary-line {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
            font-size: 13.5px;
        }

        .summary-line .label {
            color: #383b3a;
        }

        .summary-line .value {
            font-weight: 700;
            color: var(--text);
        }

        .payment-card {
            background: var(--card-soft);
            border-radius: 10px;
            padding: 15px 16px;
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 10px;
        }

        .mandiri-badge {
            background: #003d79;
            color: #ffffff;
            font-weight: 800;
            font-size: 12.5px;
            letter-spacing: -0.3px;
            padding: 6px 10px 8px;
            border-radius: 5px;
            line-height: 1;
            position: relative;
            overflow: hidden;
            flex-shrink: 0;
        }

        .mandiri-badge::after {
            content: "";
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            height: 3.5px;
            background: #f5a623;
        }

        .card-masked {
            font-size: 13px;
            color: #555958;
            letter-spacing: 0.3px;
        }

        .payment-note {
            margin: 0;
            font-size: 12px;
            line-height: 1.45;
            color: var(--muted);
        }

        .submit-wrap {
            margin-top: auto;
            padding-top: 32px;
        }

        .btn-continue {
            width: 100%;
            height: 48px;
            border: none;
            border-radius: 999px;
            background: var(--brand);
            color: #ffffff;
            font-size: 14.5px;
            font-weight: 700;
            cursor: pointer;
        }

        .btn-continue:hover {
            background: var(--brand-hover);
        }

        .flash-success {
            background: #eefaf4;
            border: 1px solid #bce8d0;
            color: #145333;
            border-radius: 8px;
            padding: 8px 12px;
            font-size: 12px;
            margin-bottom: 14px;
        }
    </style>
</head>
<body>
@php
    $orderObj = $order ?? null;

    $customerName = old(
        'customer_name',
        data_get($orderObj, 'customer_name')
            ?? data_get($orderObj, 'name')
            ?? ''
    );

    $customerWa = old(
        'customer_whatsapp',
        data_get($orderObj, 'customer_whatsapp')
            ?? data_get($orderObj, 'whatsapp')
            ?? data_get($orderObj, 'phone')
            ?? ''
    );

    $customerEmail = old(
        'customer_email',
        data_get($orderObj, 'customer_email')
            ?? data_get($orderObj, 'email')
            ?? ''
    );

    $rawTotal = data_get($orderObj, 'total_amount')
        ?? data_get($orderObj, 'total_price')
        ?? data_get($orderObj, 'total')
        ?? $totalAmount
        ?? 41600;

    $totalAmount = (int) $rawTotal;
    $estimatedTime = $estimatedTime ?? data_get($orderObj, 'estimated_time') ?? '10 - 15 menit';
    $maskedCard = $maskedCard ?? '**** **** **** 2143';

    $nextAction = \Illuminate\Support\Facades\Route::has('orders.index')
        ? route('orders.index')
        : url('/orders');
@endphp

<div class="phone-shell">
    <form action="{{ $nextAction }}" method="GET" class="info-form">
        <div class="top-bar">
            <a href="{{ \Illuminate\Support\Facades\Route::has('orders.create') ? route('orders.create') : url('/orders/checkout') }}" class="back-link" aria-label="Kembali">&#8592;</a>
            <h1 class="page-title">Informasi</h1>
        </div>

        @if (session('success'))
            <div class="flash-success">{{ session('success') }}</div>
        @endif

        <p class="section-heading">Informasi Diri &amp; Pembayaran</p>

        <div class="input-group">
            <label for="customer_name">Nama</label>
            <input
                type="text"
                id="customer_name"
                name="customer_name"
                class="input-control"
                value="{{ $customerName }}"
            >
        </div>

        <div class="input-group">
            <label for="customer_whatsapp">No. WA</label>
            <input
                type="text"
                id="customer_whatsapp"
                name="customer_whatsapp"
                class="input-control"
                value="{{ $customerWa }}"
            >
        </div>

        <div class="input-group">
            <label for="customer_email">Email</label>
            <input
                type="email"
                id="customer_email"
                name="customer_email"
                class="input-control"
                value="{{ $customerEmail }}"
            >
        </div>

        <div class="summary-block">
            <p class="section-heading">Rincian Pembayaran</p>
            <div class="summary-line">
                <span class="label">Total</span>
                <span class="value">Rp. {{ number_format($totalAmount, 0, ',', '.') }}</span>
            </div>
            <div class="summary-line">
                <span class="label">Estimasi Waktu</span>
                <span class="value">{{ $estimatedTime }}</span>
            </div>
        </div>

        <div>
            <p class="section-heading">Metode Pembayaran</p>
            <div class="payment-card">
                <span class="mandiri-badge">mandiri</span>
                <span class="card-masked">{{ $maskedCard }}</span>
            </div>
            <p class="payment-note">
                Pastikan metode pembayaran yang dipilih sudah benar sebelum melanjutkan transaksi.
            </p>
        </div>

        <div class="submit-wrap">
            <button type="submit" class="btn-continue">Lanjutkan</button>
        </div>
    </form>
</div>
</body>
</html>