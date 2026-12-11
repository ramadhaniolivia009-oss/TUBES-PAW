<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bukti Pembayaran — Moods Station</title>
    <style>
        :root {
            --brand: #0a4f4a;
            --brand-dark: #073b37;
            --bg-outer: #3d3e3c;
            --surface: #ffffff;
            --surface-soft: #e9eceb;
            --surface-chip: #f2f3f2;
            --border: #dfe3e2;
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
            padding: 20px 18px 28px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            box-shadow: 0 18px 40px rgba(0, 0, 0, 0.28);
        }

        .header {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 22px;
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

        .upload-dropzone {
            position: relative;
            width: 100%;
            min-height: 176px;
            background: var(--surface-soft);
            border: 1.5px dashed #b9bfbd;
            border-radius: 12px;
            padding: 18px 16px;
            margin-bottom: 22px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            cursor: pointer;
            transition: border-color 0.2s ease, background 0.2s ease;
        }

        .upload-dropzone:hover,
        .upload-dropzone.dragover {
            border-color: var(--brand);
            background: #e2e8e6;
        }

        .upload-dropzone input[type="file"] {
            position: absolute;
            inset: 0;
            opacity: 0;
            cursor: pointer;
            width: 100%;
            height: 100%;
        }

        .upload-icon {
            width: 28px;
            height: 28px;
            margin-bottom: 8px;
            color: var(--text);
        }

        .upload-title {
            font-size: 13.5px;
            font-weight: 700;
            margin: 0 0 4px;
            color: var(--text);
        }

        .upload-hint {
            font-size: 11.5px;
            color: var(--muted);
            margin: 0;
        }

        .uploaded-preview {
            display: none;
            width: 100%;
            align-items: center;
            gap: 14px;
            text-align: left;
            position: relative;
        }

        .upload-dropzone.has-file .upload-empty {
            display: none;
        }

        .upload-dropzone.has-file .uploaded-preview {
            display: flex;
        }

        .receipt-thumb {
            width: 66px;
            height: 86px;
            object-fit: cover;
            border-radius: 6px;
            border: 1px solid #cfd5d3;
            background: #ffffff;
            flex-shrink: 0;
        }

        .receipt-meta {
            flex: 1;
            min-width: 0;
        }

        .receipt-filename {
            font-size: 13px;
            font-weight: 700;
            color: var(--text);
            margin: 0 0 3px;
            word-break: break-all;
        }

        .receipt-status {
            font-size: 11.5px;
            color: var(--muted);
            margin: 0;
        }

        .preview-link {
            position: relative;
            z-index: 2;
            align-self: flex-start;
            color: var(--text);
            text-decoration: none;
            font-size: 15px;
            padding: 2px 4px;
        }

        .section-block {
            margin-bottom: 18px;
        }

        .section-title {
            font-size: 13.5px;
            font-weight: 700;
            margin: 0 0 10px;
            color: var(--text);
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 13px;
            margin-bottom: 10px;
        }

        .info-label {
            color: var(--muted);
        }

        .info-value-bold {
            font-weight: 700;
            color: var(--text);
        }

        .info-value-time {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-weight: 700;
            color: var(--text);
        }

        .divider {
            border: none;
            border-top: 1px solid var(--border);
            margin: 12px 0 16px;
        }

        .payment-box {
            background: var(--surface-chip);
            border-radius: 10px;
            padding: 9px 14px;
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 10px;
        }

        .payment-number {
            font-size: 13.5px;
            font-weight: 500;
            color: #3a3e3c;
        }

        .helper-note {
            font-size: 11.5px;
            line-height: 1.45;
            color: var(--muted);
            margin: 0;
        }

        .mandiri-badge {
            width: 58px;
            height: 30px;
            flex-shrink: 0;
            display: block;
        }

        .submit-btn {
            display: block;
            width: 100%;
            text-align: center;
            text-decoration: none;
            background: var(--brand);
            color: #ffffff;
            border: none;
            border-radius: 999px;
            padding: 13px 18px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            margin-top: 16px;
        }

        .submit-btn:hover:not(:disabled) {
            background: var(--brand-dark);
        }

        .submit-btn:disabled {
            opacity: 0.7;
            cursor: not-allowed;
        }

        .success-header {
            text-align: center;
            margin: 12px 0 20px;
        }

        .check-double {
            width: 56px;
            height: 40px;
            margin: 0 auto 14px;
            display: block;
        }

        .success-title {
            font-size: 18px;
            font-weight: 700;
            margin: 0 0 8px;
            color: var(--text);
        }

        .success-subtitle {
            font-size: 12.5px;
            line-height: 1.5;
            color: var(--muted);
            margin: 0 auto;
            max-width: 280px;
        }

        .summary-card {
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 16px 14px;
            background: var(--surface);
        }

        .waiting-footer {
            text-align: center;
            font-size: 12px;
            color: var(--muted);
            margin-top: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }

        .error-box {
            background: #fff3f2;
            border: 1px solid #f3c2be;
            color: #8f221b;
            border-radius: 10px;
            padding: 10px 12px;
            font-size: 12px;
            margin-bottom: 14px;
        }
    </style>
</head>
<body>
@php
    $paymentMap = [
        'mandiri_2143' => '**** **** **** 2143',
        'qris'         => 'QRIS Instant Payment',
        'cash'         => 'Tunai / Kasir',
    ];
    $sessionPaymentKey = isset($order)
        ? session("order_payment_method_{$order->id}", 'mandiri_2143')
        : 'mandiri_2143';

    $totalAmount = isset($order) ? (int) ($order->total_amount ?? 41600) : (int) ($totalAmount ?? 41600);
    $estimatedTime =$estimatedTime ?? '10 - 15 menit';
    $paymentLabel =$paymentLabel ?? ($paymentMap[$sessionPaymentKey] ?? '**** **** **** 2143');
    $isSubmitted = !empty($proofSubmitted) || session('proof_uploaded', false);
    $uploadedFileName =$uploadedFileName ?? session('proof_filename', 'bukti_transfer.jpg');
    $uploadedFileUrl =$uploadedFileUrl ?? session('proof_url', '');
    $backUrl = isset($order) && \Illuminate\Support\Facades\Route::has('orders.information')
        ? route('orders.information')
        : (isset($order) && \Illuminate\Support\Facades\Route::has('orders.show')
            ? route('orders.show', $order)
            : (\Illuminate\Support\Facades\Route::has('orders.index') ? route('orders.index') : url()->previous()));
    $actionUrl = isset($order) && \Illuminate\Support\Facades\Route::has('orders.proof.store')
        ? route('orders.proof.store', $order)
        : '#';
    $statusUrl = isset($order) && \Illuminate\Support\Facades\Route::has('orders.status')
        ? route('orders.status', $order)
        : (\Illuminate\Support\Facades\Route::has('orders.show') && isset($order) ? route('orders.show', $order) : '#');
@endphp

<div class="phone-shell">
    @if ($isSubmitted)
        <div style="display: flex; flex-direction: column; justify-content: space-between; flex: 1;">
            <div>
                <div class="header">
                    <a href="{{ $backUrl }}" class="back-btn" aria-label="Kembali">&#8592;</a>
                    <h1 class="header-title">Bukti Pembayaran</h1>
                </div>

                <div class="success-header">
                    <svg class="check-double" viewBox="0 0 64 46" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <path d="M7 24L19 36L43 10" stroke="#0a4f4a" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M23 26L33 36L57 10" stroke="#0a4f4a" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <h2 class="success-title">Bukti Pembayaran Terkirim</h2>
                    <p class="success-subtitle">
                        Bukti pembayaran Anda sedang diverifikasi. Pesanan akan segera diproses.
                    </p>
                </div>

                <div class="summary-card">
                    <p class="section-title">Rincian Pembayaran</p>
                    <div class="info-row">
                        <span class="info-label">Total</span>
                        <span class="info-value-bold">Rp. {{ number_format($totalAmount, 0, ',', '.') }}</span>
                    </div>
                    <div class="info-row" style="margin-bottom: 0;">
                        <span class="info-label">Estimasi Waktu</span>
                        <span class="info-value-time">&#9201; {{ $estimatedTime }}</span>
                    </div>

                    <hr class="divider">

                    <p class="section-title">Metode Pembayaran</p>
                    <div class="payment-box" style="margin-bottom: 0;">
                        <svg class="mandiri-badge" viewBox="0 0 116 60" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Mandiri">
                            <rect width="116" height="60" rx="8" fill="#0d479a"/>
                            <path d="M29 19.5C34.5 11.5 43.5 11.5 50 18.5C56.5 25.5 64.5 25.5 71 17.5C75.5 12 81.5 11.5 87 15.5"
                                  fill="none" stroke="#f7b500" stroke-width="6.5" stroke-linecap="round"/>
                            <text x="58" y="47" text-anchor="middle" fill="#ffffff"
                                  font-family="Arial, Helvetica, sans-serif" font-size="19.5" font-weight="700" letter-spacing="-0.3">
                                mandiri
                            </text>
                        </svg>
                        <span class="payment-number">{{ $paymentLabel }}</span>
                    </div>
                </div>

                <div class="waiting-footer">
                    <span>&#9201;</span>
                    <span>Menunggu verifikasi kasir</span>
                </div>
            </div>

            <a href="{{ $statusUrl }}" class="submit-btn">Lihat Status</a>
        </div>
    @else
        <form action="{{ $actionUrl }}" method="POST" enctype="multipart/form-data" id="proof-form" style="display: flex; flex-direction: column; justify-content: space-between; flex: 1;">
            @csrf

            <div>
                <div class="header">
                    <a href="{{ $backUrl }}" class="back-btn" aria-label="Kembali">&#8592;</a>
                    <h1 class="header-title">Bukti Pembayaran</h1>
                </div>

                @if ($errors->any())
                    <div class="error-box">
                        @foreach ($errors->all() as$error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <div class="