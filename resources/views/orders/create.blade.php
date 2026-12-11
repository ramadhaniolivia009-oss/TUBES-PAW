<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran — Moods Station</title>
    <style>
        :root {
            --brand: #054c46;
            --brand-dark: #033833;
            --bg-outer: #3d3e3c;
            --surface: #ffffff;
            --surface-soft: #f2f3f4;
            --border: #dfe2e5;
            --text: #141615;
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
            margin-bottom: 18px;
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

        .section-title {
            font-size: 13.5px;
            font-weight: 700;
            margin: 0 0 10px;
            color: var(--text);
        }

        .item-list {
            border-top: 1px solid #eceeed;
            margin-bottom: 18px;
        }

        .order-item {
            display: flex;
            gap: 12px;
            padding: 14px 0;
            border-bottom: 1px solid #eceeed;
            align-items: center;
        }

        .item-thumb {
            width: 60px;
            height: 60px;
            border-radius: 10px;
            object-fit: cover;
            background: var(--surface-soft);
            flex-shrink: 0;
        }

        .item-body {
            flex: 1;
            min-width: 0;
        }

        .item-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 8px;
        }

        .item-name {
            font-size: 13.5px;
            font-weight: 700;
            margin: 0;
        }

        .item-variant {
            font-size: 11.5px;
            color: var(--muted);
            margin: 2px 0 6px;
        }

        .item-price {
            font-size: 13px;
            font-weight: 700;
            margin: 0;
        }

        .qty-control {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            flex-shrink: 0;
        }

        .qty-btn {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            border: 1px solid #c8cecb;
            background: #ffffff;
            color: var(--text);
            font-size: 14px;
            line-height: 1;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .qty-value {
            font-size: 13px;
            font-weight: 600;
            min-width: 14px;
            text-align: center;
        }

        .payment-select-box {
            position: relative;
            margin-bottom: 20px;
        }

        .payment-select {
            width: 100%;
            height: 54px;
            background: #f2f3f4;
            border: 1px solid transparent;
            border-radius: 10px;
            padding: 0 42px 0 84px;
            font-size: 13.5px;
            font-weight: 500;
            color: #4f5352;
            letter-spacing: 0.2px;
            appearance: none;
            -webkit-appearance: none;
            cursor: pointer;
            outline: none;
        }

        .mandiri-visual-badge {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            width: 60px;
            height: 30px;
            background: #003d79;
            border-radius: 5px;
            padding: 3px 5px 2px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            align-items: center;
            pointer-events: none;
            overflow: hidden;
        }

        .mandiri-wave {
            width: 34px;
            height: 8px;
            display: block;
            flex-shrink: 0;
        }

        .mandiri-word {
            color: #ffffff;
            font-size: 10.5px;
            font-weight: 800;
            letter-spacing: -0.4px;
            line-height: 1;
            margin-bottom: 1px;
        }

        .payment-chevron {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            width: 16px;
            height: 16px;
            color: #181a19;
            pointer-events: none;
        }

        .summary-rows {
            padding-top: 4px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-bottom: 10px;
            color: #3d4140;
        }

        .summary-row.discount-row {
            border-bottom: 1px solid #eceeed;
            padding-bottom: 14px;
            margin-bottom: 14px;
        }

        .summary-row.total {
            padding-top: 2px;
            color: var(--text);
            font-size: 13.5px;
            font-weight: 700;
        }

        .pay-btn {
            width: 100%;
            background: var(--brand);
            color: #ffffff;
            border: none;
            border-radius: 999px;
            padding: 13px 18px;
            font-size: 14.5px;
            font-weight: 700;
            cursor: pointer;
        }

        .pay-btn:hover {
            background: var(--brand-dark);
        }
    </style>
</head>
<body>
@php
    $defaultImage = asset('images/menu/Americano.png');

    $resolveImageUrl = function ($rawImage) use ($defaultImage) {
        if (!is_string($rawImage) || trim($rawImage) === '') {
            return $defaultImage;
        }

        $path = trim(str_replace('\\', '/', $rawImage));

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        $path = ltrim($path, '/');

        if (str_starts_with($path, 'public/')) {
            $path = substr($path, strlen('public/'));
        }

        if (!str_starts_with($path, 'images/menu/')) {
            $path = str_starts_with($path, 'images/')
                ? 'images/menu/' . substr($path, strlen('images/'))
                : 'images/menu/' . $path;
        }

        return asset($path);
    };

    if (request()->filled('table')) {
        session(['dine_in_table_number' => request()->string('table')->toString()]);
    }

    $items = !empty($cartItems) ? $cartItems : [
        ['item_name' => 'Americano', 'variant' => 'Iced/ Hot', 'image' => 'images/menu/Americano.png', 'unit_price' => 18600, 'quantity' => 1],
        ['item_name' => 'Teh Manis', 'variant' => 'Iced/Hot', 'image' => 'images/menu/Teh Manis.png', 'unit_price' => 6000, 'quantity' => 1],
        ['item_name' => 'Mie Goreng Telur', 'variant' => 'Makanan Ringan', 'image' => 'images/menu/Mie Goreng.png', 'unit_price' => 15800, 'quantity' => 1],
    ];

    $tableNumberValue = (string) ($tableNumber ?? session('dine_in_table_number', '08'));
    $discountValueNum = (int) ($discountAmount ?? session('dine_in_discount', 0));
    $selectedPayment = old('payment_method', $paymentMethod ?? session('dine_in_payment_method', 'mandiri_2143'));
    $nextRoute = \Illuminate\Support\Facades\Route::has('orders.information')
        ? route('orders.information')
        : route('orders.store');
@endphp

<div class="phone-shell">
    <form action="{{ $nextRoute }}" method="GET" id="payment-form" style="display: flex; flex-direction: column; justify-content: space-between; flex: 1;">
        <div>
            <div class="header">
                <a href="{{ url()->previous() ?: route('orders.index') }}" class="back-btn" aria-label="Kembali">&#8592;</a>
                <h1 class="header-title">Pembayaran</h1>
            </div>

            <input type="hidden" name="service_type" value="dine_in">
            <input type="hidden" name="table_number" value="{{ $tableNumberValue }}">
            <input type="hidden" name="discount_amount" id="discount-input" value="{{ $discountValueNum }}">

            <div class="item-list">
                @foreach ($items as $index => $item)
                    @php
                        $name = $item['item_name'] ?? 'Americano';
                        $variant = $item['variant'] ?? '';
                        $price = (int) ($item['unit_price'] ?? 0);
                        $qty = (int) ($item['quantity'] ?? 1);
                        $thumb = $resolveImageUrl($item['image'] ?? null);
                    @endphp
                    <div class="order-item" data-price="{{ $price }}">
                        <img
                            src="{{ $thumb }}"
                            alt="{{ $name }}"
                            class="item-thumb"
                            onerror="this.onerror=null;this.src='{{ $defaultImage }}';"
                        >

                        <div class="item-body">
                            <div class="item-top">
                                <div>
                                    <p class="item-name">{{ $name }}</p>
                                    @if ($variant !== '')
                                        <p class="item-variant">{{ $variant }}</p>
                                    @endif
                                </div>

                                <div class="qty-control">
                                    <button type="button" class="qty-btn btn-minus" aria-label="Kurangi jumlah">&minus;</button>
                                    <span class="qty-value">{{ $qty }}</span>
                                    <button type="button" class="qty-btn btn-plus" aria-label="Tambah jumlah">+</button>
                                </div>
                            </div>

                            <p class="item-price">Rp. {{ number_format($price, 0, ',', '.') }}</p>

                            <input type="hidden" name="items[{{ $index }}][item_name]" value="{{ $name }}">
                            <input type="hidden" name="items[{{ $index }}][variant]" value="{{ $variant }}">
                            <input type="hidden" name="items[{{ $index }}][unit_price]" value="{{ $price }}">
                            <input type="hidden" name="items[{{ $index }}][quantity]" class="qty-input" value="{{ $qty }}">
                            <input type="hidden" name="items[{{ $index }}][image]" value="{{ $item['image'] ?? '' }}">
                        </div>
                    </div>
                @endforeach
            </div>

            <p class="section-title">Metode Pembayaran</p>
            <div class="payment-select-box">
                <div class="mandiri-visual-badge" aria-hidden="true">
                    <svg class="mandiri-wave" viewBox="0 0 40 10" fill="none">
                        <path d="M2 7.5C6.5 2 11 2 15.5 7C20 11.5 24.5 2 29.5 2.5C33.5 2.8 36.2 5.2 38 7.5" stroke="#f7b500" stroke-width="2.4" stroke-linecap="round"/>
                    </svg>
                    <span class="mandiri-word">mandiri</span>
                </div>

                <select name="payment_method" id="payment_method" class="payment-select" aria-label="Metode Pembayaran">
                    <option value="mandiri_2143" @selected($selectedPayment === 'mandiri_2143')>
                        **** **** **** 2143
                    </option>
                    <option value="qris" @selected($selectedPayment === 'qris')>
                        QRIS Instant Payment
                    </option>
                    <option value="cash" @selected($selectedPayment === 'cash')>
                        Tunai / Kasir
                    </option>
                </select>

                <svg class="payment-chevron" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                    <path d="M5.5 8L10 12.5L14.5 8" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>

            <div class="summary-rows">
                <div class="summary-row">
                    <span>No. Meja</span>
                    <span>{{ $tableNumberValue }}</span>
                </div>
                <div class="summary-row">
                    <span id="subtotal-label">Subtotal ({{ collect($items)->sum('quantity') }} item)</span>
                    <span id="subtotal-value">Rp. 0</span>
                </div>
                <div class="summary-row discount-row">
                    <span>Diskon</span>
                    <span id="discount-value">Rp. {{ number_format($discountValueNum, 0, ',', '.') }}</span>
                </div>
                <div class="summary-row total">
                    <span>Total Pembayaran</span>
                    <span id="total-value">Rp. 0</span>
                </div>
            </div>
        </div>

        <button type="submit" class="pay-btn">Bayar</button>
    </form>
</div>

<script>
    (function () {
        const formatRupiah = (num) => 'Rp. ' + Math.max(0, Number(num || 0)).toLocaleString('id-ID');
        const subtotalLabel = document.getElementById('subtotal-label');
        const subtotalValue = document.getElementById('subtotal-value');
        const discountValue = document.getElementById('discount-value');
        const totalValue = document.getElementById('total-value');
        const discount = parseInt(document.getElementById('discount-input')?.value || '0', 10);

        function recalculateSummary() {
            let totalQty = 0;
            let subtotal = 0;

            document.querySelectorAll('.order-item').forEach((row) => {
                const price = parseInt(row.getAttribute('data-price') || '0', 10);
                const qtyInput = row.querySelector('.qty-input');
                const qtyText = row.querySelector('.qty-value');
                const qty = Math.max(0, parseInt(qtyInput.value || '0', 10));

                qtyInput.value = qty;
                qtyText.textContent = qty;
                totalQty += qty;
                subtotal += price * qty;
            });

            subtotalLabel.textContent = `Subtotal (${totalQty} item)`;
            subtotalValue.textContent = formatRupiah(subtotal);
            if (discountValue) discountValue.textContent = formatRupiah(discount);
            totalValue.textContent = formatRupiah(subtotal - discount);
        }

        document.querySelectorAll('.order-item').forEach((row) => {
            const minusBtn = row.querySelector('.btn-minus');
            const plusBtn = row.querySelector('.btn-plus');
            const qtyInput = row.querySelector('.qty-input');

            minusBtn?.addEventListener('click', () => {
                qtyInput.value = Math.max(0, parseInt(qtyInput.value || '0', 10) - 1);
                recalculateSummary();
            });

            plusBtn?.addEventListener('click', () => {
                qtyInput.value = parseInt(qtyInput.value || '0', 10) + 1;
                recalculateSummary();
            });
        });

        recalculateSummary();
    })();
</script>
</body>
</html>