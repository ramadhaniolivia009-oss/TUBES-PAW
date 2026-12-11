<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Pemesanan — Moods Station</title>
    <style>
        :root {
            --brand: #0a4f4a;
            --brand-dark: #073b37;
            --bg-outer: #3d3e3c;
            --surface: #ffffff;
            --surface-soft: #f3f5f4;
            --border: #dfe3e2;
            --step-inactive: #c9cecc;
            --text: #181a19;
            --muted: #6e7370;
        }

        *, *::before, *::after {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: var(--bg-outer);
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            color: var(--text);
            display: flex;
            justify-content: center;
        }

        .phone-shell {
            width: 100%;
            max-width: 430px;
            min-height: 100vh;
            background: var(--surface);
            padding: 20px 22px 32px;
            box-shadow: 0 18px 40px rgba(0, 0, 0, 0.28);
        }

        .header {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 24px;
        }

        .back-btn {
            text-decoration: none;
            color: var(--text);
            font-size: 20px;
            line-height: 1;
            padding: 4px 6px;
            border-radius: 8px;
        }

        .header-title {
            flex: 1;
            text-align: center;
            margin: 0;
            margin-right: 26px;
            font-size: 16px;
            font-weight: 700;
        }

        .stepper {
            position: relative;
            padding-left: 34px;
            margin-bottom: 28px;
        }

        .step-item {
            position: relative;
            display: flex;
            align-items: center;
            min-height: 54px;
        }

        .step-item:not(:last-child)::after {
            content: "";
            position: absolute;
            left: -22px;
            top: 24px;
            bottom: -14px;
            width: 2px;
            background: var(--step-inactive);
        }

        .step-item.done:not(:last-child)::after {
            background: var(--brand);
        }

        .step-marker {
            position: absolute;
            left: -34px;
            width: 26px;
            height: 26px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: transparent;
        }

        .step-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: var(--step-inactive);
        }

        .step-item.active .step-dot,
        .step-item.done .step-dot {
            background: var(--brand);
        }

        .step-item.active.is-final .step-marker {
            background: var(--brand);
            color: #ffffff;
        }

        .step-item.active.is-final .step-dot {
            display: none;
        }

        .step-check-icon {
            display: none;
            width: 14px;
            height: 14px;
        }

        .step-item.active.is-final .step-check-icon {
            display: block;
        }

        .step-label {
            font-size: 13.5px;
            font-weight: 500;
            color: var(--muted);
        }

        .step-item.active .step-label,
        .step-item.done .step-label {
            color: var(--text);
            font-weight: 600;
        }

        .eta-block {
            text-align: center;
            margin-bottom: 18px;
        }

        .eta-title {
            font-size: 15px;
            font-weight: 700;
            margin: 0 0 4px;
            color: var(--text);
        }

        .eta-destination {
            font-size: 12px;
            color: var(--muted);
            margin: 0;
        }

        .eta-destination strong {
            color: #4f5452;
            font-weight: 600;
        }

        .progress-segments {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 6px;
            margin-bottom: 20px;
        }

        .progress-seg {
            height: 4px;
            border-radius: 999px;
            background: #e3e6e5;
        }

        .progress-seg.filled {
            background: var(--brand);
        }

        .delivery-card {
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 14px;
            display: flex;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 18px;
            background: var(--surface);
        }

        .delivery-icon-box {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            background: var(--surface-soft);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            color: var(--brand);
            font-size: 16px;
            font-weight: 700;
        }

        .delivery-card-title {
            font-size: 13px;
            font-weight: 700;
            margin: 0 0 4px;
            color: var(--text);
        }

        .delivery-card-desc {
            font-size: 11.5px;
            line-height: 1.45;
            color: var(--muted);
            margin: 0;
        }

        .driver-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding-top: 4px;
        }

        .driver-info {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
        }

        .driver-avatar {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            object-fit: cover;
            background: #e5e8e7;
            flex-shrink: 0;
        }

        .driver-name {
            font-size: 13.5px;
            font-weight: 700;
            margin: 0 0 2px;
            color: var(--text);
        }

        .driver-role {
            font-size: 12px;
            color: var(--muted);
            margin: 0;
        }

        .call-btn {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            border: 1px solid var(--border);
            background: var(--surface);
            color: var(--brand);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            font-size: 16px;
            flex-shrink: 0;
        }

        .call-btn:hover {
            background: var(--surface-soft);
        }
    </style>
</head>
<body>
@php
    $currentStep = (int) ($currentStep ?? (isset($order) ? ($order->status_step ?? 1) : 1));
    $etaText = $etaText ?? '10 menit menuju';
    $destinationText = $destinationText ?? (isset($order) && !empty($order->address_label) ? $order->address_label : 'Arcawinangun Estate');
    $driverName = $driverName ?? 'James Chao';
    $driverRole = $driverRole ?? 'Driver';
    $driverPhone = $driverPhone ?? '081234567890';
    $driverAvatar = $driverAvatar ?? asset('images/driver-default.png');
    $filledSegments = $currentStep >= 3 ? 2 : ($currentStep === 2 ? 1 : 1);
    $backUrl = isset($order) && \Illuminate\Support\Facades\Route::has('orders.show')
        ? route('orders.show', $order)
        : (\Illuminate\Support\Facades\Route::has('orders.index') ? route('orders.index') : url()->previous());
@endphp

<div class="phone-shell">
    <div class="header">
        <a href="{{ $backUrl }}" class="back-btn" aria-label="Kembali">&#8592;</a>
        <h1 class="header-title">Status Pemesanan</h1>
    </div>

    <div class="stepper">
        <div class="step-item {{ $currentStep > 1 ? 'done' : ($currentStep === 1 ? 'active' : '') }}">
            <span class="step-marker"><span class="step-dot"></span></span>
            <span class="step-label">Order diterima dapur</span>
        </div>

        <div class="step-item {{ $currentStep > 2 ? 'done' : ($currentStep === 2 ? 'active' : '') }}">
            <span class="step-marker"><span class="step-dot"></span></span>
            <span class="step-label">Sedang disiapkan</span>
        </div>

        <div class="step-item is-final {{ $currentStep >= 3 ? 'active done' : '' }}">
            <span class="step-marker">
                <span class="step-dot"></span>
                <svg class="step-check-icon" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M3 8.5L6.5 12L13 4.5"/>
                </svg>
            </span>
            <span class="step-label">Order siap diantar</span>
        </div>
    </div>

    <div class="eta-block">
        <p class="eta-title">{{ $etaText }}</p>
        <p class="eta-destination">Diantar ke <strong>{{ $destinationText }}</strong></p>
    </div>

    <div class="progress-segments" aria-hidden="true">
        @for ($i = 1; $i <= 5; $i++)
            <div class="progress-seg {{ $i <= $filledSegments ? 'filled' : '' }}"></div>
        @endfor
    </div>

    <div class="delivery-card">
        <div class="delivery-icon-box" aria-hidden="true">&#8623;</div>
        <div>
            <p class="delivery-card-title">Mengantar Pesananmu</p>
            <p class="delivery-card-desc">
                Kami akan mengirimkan pesanan Anda dalam waktu sesingkat mungkin.
            </p>
        </div>
    </div>

    <div class="driver-row">
        <div class="driver-info">
            <img
                src="{{ $driverAvatar }}"
                alt="{{ $driverName }}"
                class="driver-avatar"
                onerror="this.style.display='none';"
            >
            <div>
                <p class="driver-name">{{ $driverName }}</p>
                <p class="driver-role">{{ $driverRole }}</p>
            </div>
        </div>

        <a href="tel:{{ preg_replace('/[^0-9+]/', '', $driverPhone) }}" class="call-btn" aria-label="Hubungi Driver">
            &#9742;
        </a>
    </div>
</div>
</body>
</html>