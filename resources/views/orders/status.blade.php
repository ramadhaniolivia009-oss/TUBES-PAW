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
            --line-muted: #d2d6d4;
            --dot-muted: #c5c9c7;
            --border: #e5e8e7;
            --text: #181a19;
            --muted: #767b78;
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
            padding: 22px 22px 32px;
            display: flex;
            flex-direction: column;
            box-shadow: 0 18px 40px rgba(0, 0, 0, 0.28);
        }

        .header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 34px;
        }

        .back-btn {
            text-decoration: none;
            color: var(--text);
            font-size: 21px;
            line-height: 1;
            padding: 4px 6px;
            border-radius: 8px;
        }

        .header-title {
            flex: 1;
            text-align: center;
            margin: 0;
            margin-right: 28px;
            font-size: 16.5px;
            font-weight: 700;
            color: var(--text);
        }

        .stepper-wrap {
            padding: 6px 18px 26px;
        }

        .step-item {
            position: relative;
            display: flex;
            align-items: center;
            gap: 24px;
            min-height: 76px;
        }

        .step-item:last-child {
            min-height: 54px;
        }

        .step-item:not(:last-child)::after {
            content: "";
            position: absolute;
            left: 19px;
            top: 42px;
            bottom: -14px;
            width: 2.5px;
            background: var(--line-muted);
        }

        /* Garis tetap teal selama langkah saat ini >= step berikutnya */
        .step-item.is-line-active:not(:last-child)::after {
            background: var(--brand);
        }

        .step-node {
            position: relative;
            z-index: 1;
            width: 40px;
            height: 40px;
            border-radius: 999px;
            background: var(--dot-muted);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .step-item.is-completed .step-node,
        .step-item.is-active .step-node {
            background: var(--brand);
        }

        .step-label {
            font-size: 13.5px;
            font-weight: 500;
            color: #555957;
            line-height: 1.35;
        }

        .step-item.is-active .step-label {
            font-weight: 700;
            color: var(--text);
        }

        .step-item.is-completed .step-label {
            font-weight: 600;
            color: #262928;
        }

        .eta-section {
            text-align: center;
            margin-top: 8px;
            margin-bottom: 22px;
        }

        .eta-title {
            margin: 0 0 6px;
            font-size: 16.5px;
            font-weight: 700;
            color: var(--text);
        }

        .eta-subtitle {
            margin: 0 0 18px;
            font-size: 13px;
            color: var(--muted);
        }

        .eta-subtitle strong {
            color: #3d413f;
            font-weight: 600;
        }

        .progress-segments {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 8px;
            padding: 0 4px;
        }

        .segment-bar {
            height: 4px;
            border-radius: 999px;
            background: #e3e6e5;
        }

        .segment-bar.is-filled {
            background: var(--brand);
        }

        .delivery-card {
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 16px;
            display: flex;
            align-items: center;
            gap: 14px;
            background: var(--surface);
            box-shadow: 0 6px 18px rgba(15, 23, 20, 0.04);
            margin-bottom: 24px;
        }

        .delivery-icon-box {
            width: 56px;
            height: 56px;
            border-radius: 12px;
            background: var(--surface-soft);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            color: var(--brand);
        }

        .delivery-text {
            flex: 1;
            min-width: 0;
        }

        .delivery-heading {
            margin: 0 0 5px;
            font-size: 14px;
            font-weight: 700;
            color: var(--text);
        }

        .delivery-desc {
            margin: 0;
            font-size: 12px;
            line-height: 1.45;
            color: #8b908d;
        }

        .driver-row {
            margin-top: auto;
            padding-top: 8px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .driver-info {
            display: flex;
            align-items: center;
            gap: 14px;
            min-width: 0;
        }

        .driver-avatar {
            width: 52px;
            height: 52px;
            border-radius: 12px;
            object-fit: cover;
            background: var(--surface-soft);
            border: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            color: var(--brand);
            flex-shrink: 0;
        }

        .driver-name {
            margin: 0 0 3px;
            font-size: 14.5px;
            font-weight: 700;
            color: var(--text);
        }

        .driver-role {
            margin: 0;
            font-size: 12.5px;
            color: #8b908d;
        }

        .call-btn {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            border: 1.5px solid #d5dedc;
            background: var(--surface);
            color: var(--brand);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            flex-shrink: 0;
            transition: background 0.15s ease, border-color 0.15s ease;
        }

        .call-btn:hover {
            background: #eef6f5;
            border-color: var(--brand);
        }
    </style>
</head>
<body>
@php
    $currentStep = isset($currentStep) ? max(1, min(3, (int) $currentStep)) : 1;
    $etaText = $etaText ?? '10 menit menuju';
    $destinationText = $destinationText
        ?? (isset($order) && !empty($order->delivery_address)
            ? $order->delivery_address
            : (isset($order) && !empty($order->pickup_time)
                ? 'Pick Up (' . $order->pickup_time . ')'
                : 'Arcawinangun Estate'));
    $driverName = $driverName ?? 'James Chao';
    $driverRole = $driverRole ?? 'Driver';
    $driverPhone = $driverPhone ?? '081234567890';
    $driverAvatarUrl = $driverAvatarUrl ?? null;

    $backUrl = isset($order) && \Illuminate\Support\Facades\Route::has('orders.proof')
        ? route('orders.proof', $order)
        : (\Illuminate\Support\Facades\Route::has('orders.index') ? route('orders.index') : url()->previous());

    $steps = [
        1 => 'Order diterima dapur',
        2 => 'Sedang disiapkan',
        3 => 'Order siap diantar',
    ];

    $totalSegments = 5;
    $filledSegments = match ($currentStep) {
        1 => 1,
        2 => 3,
        default => 4,
    };
@endphp

<div class="phone-shell">
    <div>
        <div class="header">
            <a href="{{ $backUrl }}" class="back-btn" aria-label="Kembali">&#8592;</a>
            <h1 class="header-title">Status Pemesanan</h1>
        </div>

        <div class="stepper-wrap">
            @foreach ($steps as $stepNumber => $stepLabel)
                @php
                    $isCompleted = $stepNumber < $currentStep;
                    $isActive = $stepNumber === $currentStep;
                    $isLineActive = $stepNumber < $currentStep;
                    $itemClass = trim(
                        ($isCompleted ? 'is-completed ' : '') .
                        ($isActive ? 'is-active ' : '') .
                        ($isLineActive ? 'is-line-active' : '')
                    );
                @endphp
                <div class="step-item {{ $itemClass }}">
                    <div class="step-node" aria-hidden="true">
                        @if ($stepNumber === 3)
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12.5 9.5 17 19 7.5"/>
                                <path d="M5 20h14"/>
                            </svg>
                        @endif
                    </div>
                    <div class="step-label">{{ $stepLabel }}</div>
                </div>
            @endforeach
        </div>

        <div class="eta-section">
            <h2 class="eta-title">{{ $etaText }}</h2>
            <p class="eta-subtitle">Diantar ke <strong>{{ $destinationText }}</strong></p>

            <div class="progress-segments" aria-hidden="true">
                @for ($i = 1; $i <= $totalSegments; $i++)
                    <span class="segment-bar {{ $i <= $filledSegments ? 'is-filled' : '' }}"></span>
                @endfor
            </div>
        </div>

        <div class="delivery-card">
            <div class="delivery-icon-box" aria-hidden="true">
                <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="6.5" cy="17.5" r="2.5"/>
                    <circle cx="17.5" cy="17.5" r="2.5"/>
                    <path d="M9 17.5h6"/>
                    <path d="M12 17.5V12l3.5-3h3l1.5 4.5"/>
                    <path d="M6.5 15 9 9h4"/>
                    <rect x="3" y="6.5" width="5.5" height="4.5" rx="1"/>
                </svg>
            </div>
            <div class="delivery-text">
                <h3 class="delivery-heading">Mengantar Pesananmu</h3>
                <p class="delivery-desc">Kami akan mengirimkan pesanan Anda dalam waktu sesingkat mungkin.</p>
            </div>
        </div>
    </div>

    <div class="driver-row">
        <div class="driver-info">
            @if (!empty($driverAvatarUrl))
                <img src="{{ $driverAvatarUrl }}" alt="{{ $driverName }}" class="driver-avatar">
            @else
                <div class="driver-avatar" aria-hidden="true">
                    {{ strtoupper(substr($driverName, 0, 1)) }}
                </div>
            @endif

            <div>
                <p class="driver-name">{{ $driverName }}</p>
                <p class="driver-role">{{ $driverRole }}</p>
            </div>
        </div>

        <a href="tel:{{ preg_replace('/[^0-9+]/', '', $driverPhone) }}" class="call-btn" aria-label="Hubungi {{ $driverName }}">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
            </svg>
        </a>
    </div>
</div>
</body>
</html>