<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informasi — Moods Station</title>
    <style>
        :root {
            --brand: #0a4f4a;
            --brand-dark: #073b37;
            --bg-outer: #3d3e3c;
            --surface: #ffffff;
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
            margin-bottom: 20px;
        }

        .back-btn {
            text-decoration: none;
            color: var(--text);
            font-size: 20px;
            line-height: 1;
            padding: 4px 6px;
        }

        .header-title {
            flex: 1;
            text-align: center;
            margin: 0;
            margin-right: 26px;
            font-size: 16px;
            font-weight: 700;
        }

        .section-title {
            font-size: 14px;
            font-weight: 700;
            margin: 0 0 12px;
        }

        .field-group {
            margin-bottom: 14px;
        }

        .field-label {
            display: block;
            font-size: 12.5px;
            color: var(--muted);
            margin-bottom: 6px;
        }

        .field-input {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid var(--border);
            border-radius: 10px;
            font-size: 13.5px;
            color: var(--text);
            background: #fff;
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

        .mandiri-badge {
            width: 58px;
            height: 30px;
            flex-shrink: 0;
            display: block;
        }

        .helper-note {
            font-size: 11.5px;
            line-height: 1.45;
            color: var(--muted);
            margin: 0;
        }

        .submit-btn {
            display: block;
            width: 100%;
            background: var(--brand);
            color: #fff;
            border: none;
            border-radius: 999px;
            padding: 13px 18px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            margin-top: 16px;
        }

        .submit-btn:hover {
            background: var(--brand-dark);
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
    $items = !empty($cartItems) ? $cartItems : [
        [
            'item_name' => 'Americano',
            'unit_price' => 18600,
            'quantity' => 2,
        ],
    ];
    $totalAmount = (int) ($totalAmount ?? 37200);
    $estimatedTime = $estimatedTime ?? '10 - 15 menit';
    $tableNumber = $tableNumber ?? '08';
    $discountAmount = (int) ($discountAmount ?? 0);
    $selectedPaymentMethod = old('payment_method', $paymentMethod ?? 'mandiri_2143');
    $backUrl = \Illuminate\Support\Facades\Route::has('orders.create')
        ? route('orders.create')
        : (\Illuminate\Support\Facades\Route::has('orders.index') ? route('orders.index') : url()->previous());
@endphp

<div class="phone-shell">
    <form action="{{ route('orders.store') }}" method="POST" style="display: flex; flex-direction: column; justify-content: space-between; flex: 1;">
        @csrf

        <div>
            <div class="header">
                <a href="{{ $backUrl }}" class="back-btn" aria-label="Kembali">&#8592;</a>
                <h1 class="header-title">Informasi</h1>
            </div>

            @if ($errors->any())
                <div class="error-box">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <p class="section-title">Informasi Diri &amp; Pembayaran</p>

            <div class="field-group">
                <label class="field-label" for="customer_name">Nama</label>
                <input type="text" id="customer_name" name="customer_name" class="field-input"
                       value="{{ old('customer_name', 'Pelanggan Moods') }}" required>
            </div>

            <div class="field-group">
                <label class="field-label" for="customer_whatsapp">No. WA</label>
                <input type="text" id="customer_whatsapp" name="customer_whatsapp" class="field-input"
                       value="{{ old('customer_whatsapp', '081234567890') }}" required>
            </div>

            <div class="field-group">
                <label class="field-label" for="customer_email">Email</label>
                <input type="email" id="customer_email" name="customer_email" class="field-input"
                       value="{{ old('customer_email', 'customer@moodsstation.id') }}" required>
            </div>

            <input type="hidden" name="service_type" value="{{ old('service_type', 'delivery') }}">
            <input type="hidden" name="table_number" value="{{ old('table_number', $tableNumber) }}">
            <input type="hidden" name="discount_amount" value="{{ old('discount_amount', $discountAmount) }}">
            <input type="hidden" name="delivery_address" value="{{ old('delivery_address', 'Arcawinangun Estate') }}">

            @foreach ($items as $idx => $item)
                <input type="hidden" name="manual_items[{{ $idx }}][item_name]" value="{{ $item['item_name'] }}">
                <input type="hidden" name="manual_items[{{ $idx }}][unit_price]" value="{{ (int) $item['unit_price'] }}">
                <input type="hidden" name="manual_items[{{ $idx }}][quantity]" value="{{ (int) $item['quantity'] }}">
            @endforeach

            <p class="section-title" style="margin-top: 18px;">Rincian Pembayaran</p>
            <div class="info-row">
                <span class="info-label">Total</span>
                <span class="info-value-bold">Rp. {{ number_format($totalAmount, 0, ',', '.') }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Estimasi Waktu</span>
                <span class="info-value-bold">{{ $estimatedTime }}</span>
            </div>

            <p class="section-title" style="margin-top: 18px;">Metode Pembayaran</p>
            <div class="payment-box">
                <svg class="mandiri-badge" viewBox="0 0 116 60" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Mandiri">
                    <rect width="116" height="60" rx="8" fill="#0d479a"/>
                    <path d="M29 19.5C34.5 11.5 43.5 11.5 50 18.5C56.5 25.5 64.5 25.5 71 17.5C75.5 12 81.5 11.5 87 15.5"
                          fill="none" stroke="#f7b500" stroke-width="6.5" stroke-linecap="round"/>
                    <text x="58" y="47" text-anchor="middle" fill="#ffffff"
                          font-family="Arial, Helvetica, sans-serif" font-size="19.5" font-weight="700" letter-spacing="-0.3">
                        mandiri
                    </text>
                </svg>
                <select name="payment_method" class="field-input" style="margin: 0; padding: 8px 10px;">
                    <option value="mandiri_2143" {{ $selectedPaymentMethod === 'mandiri_2143' ? 'selected' : '' }}>**** **** **** 2143</option>
                    <option value="qris" {{ $selectedPaymentMethod === 'qris' ? 'selected' : '' }}>QRIS Instant Payment</option>
                    <option value="cash" {{ $selectedPaymentMethod === 'cash' ? 'selected' : '' }}>Tunai / Kasir</option>
                </select>
            </div>
            <p class="helper-note">
                Pastikan metode pembayaran yang dipilih sudah benar sebelum melanjutkan transaksi.
            </p>
        </div>

        <button type="submit" class="submit-btn">Lanjutkan</button>
    </form>
</div>
</body>
</html>