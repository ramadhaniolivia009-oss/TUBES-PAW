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

        .segmented {
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: var(--surface-soft);
            border-radius: 10px;
            padding: 4px;
            margin-bottom: 18px;
        }

        .segmented label {
            position: relative;
            cursor: pointer;
            text-align: center;
            padding: 9px 10px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            color: var(--muted);
            transition: all 0.2s ease;
        }

        .segmented input[type="radio"] {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .segmented label.active {
            background: var(--brand);
            color: #ffffff;
        }

        .section-title {
            font-size: 13.5px;
            font-weight: 700;
            margin: 0 0 10px;
            color: var(--text);
        }

        .address-box {
            margin-bottom: 18px;
        }

        .address-heading {
            font-size: 13px;
            font-weight: 700;
            margin: 0 0 3px;
        }

        .address-detail {
            font-size: 12px;
            line-height: 1.45;
            color: var(--muted);
            margin: 0 0 10px;
        }

        .outline-btn {
            width: 100%;
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 8px 12px;
            font-size: 12.5px;
            font-weight: 600;
            color: var(--text);
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }

        .edit-panel {
            display: none;
            margin-top: 10px;
            padding: 10px;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: #fafbfa;
        }

        .edit-panel.open {
            display: block;
        }

        .field-group {
            margin-bottom: 10px;
        }

        .field-group label {
            display: block;
            font-size: 11.5px;
            font-weight: 600;
            color: var(--muted);
            margin-bottom: 4px;
        }

        .field-group input,
        .field-group textarea {
            width: 100%;
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 8px 10px;
            font-size: 12.5px;
            font-family: inherit;
            color: var(--text);
            background: #ffffff;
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
            margin: 0 0 8px;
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

        .note-trigger {
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 5px 10px;
            font-size: 11.5px;
            color: var(--muted);
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .note-input-wrap {
            display: none;
            margin-top: 8px;
        }

        .note-input-wrap.open {
            display: block;
        }

        .note-input-wrap input {
            width: 100%;
            padding: 6px 8px;
            border: 1px solid var(--border);
            border-radius: 7px;
            font-size: 12px;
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

    $queryMode = request()->query('mode');

    if ($queryMode === 'dine_in') {
        $isDineInFlow = true;
    } elseif (in_array($queryMode, ['take_away', 'pick_up'], true)) {
        $isDineInFlow = false;
    } else {
        $isDineInFlow = (isset($isDineIn) && (bool) $isDineIn)
            || old('service_type') === 'dine_in';
    }

    // Tambahan: item khusus mode take_away / pick_up saat $cartItems kosong
    $items = !empty($cartItems) ? $cartItems : (
        $isDineInFlow
            ? [
                ['item_name' => 'Americano', 'variant' => 'Iced/ Hot', 'image' => 'images/menu/Americano.png', 'unit_price' => 18600, 'quantity' => 1],
                ['item_name' => 'Teh Manis', 'variant' => 'Iced/Hot', 'image' => 'images/menu/Teh Manis.png', 'unit_price' => 6000, 'quantity' => 1],
                ['item_name' => 'Mie Goreng Telur', 'variant' => 'Makanan Ringan', 'image' => 'images/menu/Mie Goreng.png', 'unit_price' => 15800, 'quantity' => 1],
            ]
            : [
                ['item_name' => 'Caramel Latte', 'variant' => 'Hot', 'image' => 'images/menu/Caramel Latte.png', 'unit_price' => 9000, 'quantity' => 1],
                ['item_name' => 'Dimsum', 'variant' => 'Snack', 'image' => 'images/menu/Dimsum.png', 'unit_price' => 11000, 'quantity' => 1],
                ['item_name' => 'Choco Mood', 'variant' => 'Dessert', 'image' => 'images/menu/Choco Mood.png', 'unit_price' => 23000, 'quantity' => 1],
            ]
    );

    $selectedTakeAwayMode = old('take_away_mode', request()->query('submode') === 'pick_up' ? 'pick_up' : 'take_away');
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

            <input type="hidden" name="service_type" id="service_type_input" value="{{ $isDineInFlow ? 'dine_in' : ($selectedTakeAwayMode === 'pick_up' ? 'pick_up' : 'delivery') }}">
            <input type="hidden" name="table_number" value="{{ $tableNumberValue }}">
            <input type="hidden" name="discount_amount" id="discount-input" value="{{ $discountValueNum }}">

            @unless ($isDineInFlow)
                <div class="segmented" role="tablist" aria-label="Mode Pengambilan">
                    <label id="tab-take-away" class="{{ $selectedTakeAwayMode === 'take_away' ? 'active' : '' }}">
                        <input type="radio" name="take_away_mode" value="take_away" @checked($selectedTakeAwayMode === 'take_away')>
                        Take Away
                    </label>
                    <label id="tab-pick-up" class="{{ $selectedTakeAwayMode === 'pick_up' ? 'active' : '' }}">
                        <input type="radio" name="take_away_mode" value="pick_up" @checked($selectedTakeAwayMode === 'pick_up')>
                        Pick Up
                    </label>
                </div>

                <div class="address-box" id="take-away-address-box">
                    <p class="section-title">Alamat Pengantaran</p>
                    <p class="address-heading" id="address-label-preview">{{ old('address_label', 'Arcawinangun Estate') }}</p>
                    <p class="address-detail" id="address-detail-preview">
                        {{ old('delivery_address', 'Arcawinangun Estate blok AD3 no 7, Purwokerto Timur, Banyumas, Jawa Tengah') }}
                    </p>
                    <button type="button" class="outline-btn" id="toggle-edit-address">
                        &#9998; Edit Alamat
                    </button>

                    <div class="edit-panel" id="edit-address-panel">
                        <div class="field-group">
                            <label for="address_label">Label Tempat</label>
                            <input type="text" id="address_label" name="address_label" value="{{ old('address_label', 'Arcawinangun Estate') }}">
                        </div>
                        <div class="field-group">
                            <label for="delivery_address">Alamat Lengkap</label>
                            <textarea id="delivery_address" name="delivery_address" rows="2">{{ old('delivery_address', 'Arcawinangun Estate blok AD3 no 7, Purwokerto Timur, Banyumas, Jawa Tengah') }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="address-box" id="pick-up-location-box" style="display: none;">
                    <p class="section-title">Lokasi Pengambilan</p>
                    <p class="address-heading">Moods Station Cafe</p>
                    <p class="address-detail">
                        Gg. Banowati, Jl. Dr. Angka (seberang/samping Triplo Komputer), Glempang, Purwokerto Lor, Kec. Purwokerto Tim., Kabupaten Banyumas, Jawa Tengah
                    </p>
                </div>
            @endunless

            <div class="item-list">
                @foreach ($items as $index => $item)
                    @php
                        $name = $item['item_name'] ?? 'Caramel Latte';
                        $variant = $item['variant'] ?? '';
                        $price = (int) ($item['unit_price'] ?? 0);
                        $qty = (int) ($item['quantity'] ?? 1);
                        $thumb = $resolveImageUrl($item['image'] ?? null);
                        $itemNote = old("items.$index.note", $item['note'] ?? '');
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

                            <button type="button" class="note-trigger" data-note-toggle="{{ $index }}">
                                &#128196; Tambahkan Catatan
                            </button>

                            <div class="note-input-wrap {{ $itemNote !== '' ? 'open' : '' }}" id="note-wrap-{{ $index }}">
                                <input
                                    type="text"
                                    name="items[{{ $index }}][note]"
                                    value="{{ $itemNote }}"
                                    placeholder="Contoh: less ice, no sugar"
                                >
                            </div>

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
                @if ($isDineInFlow)
                    <div class="summary-row">
                        <span>No. Meja</span>
                        <span>{{ $tableNumberValue }}</span>
                    </div>
                @endif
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

        const modeRadios = document.querySelectorAll('input[name="take_away_mode"]');
        const tabTakeAway = document.getElementById('tab-take-away');
        const tabPickUp = document.getElementById('tab-pick-up');
        const serviceTypeInput = document.getElementById('service_type_input');
        const takeAwayAddressBox = document.getElementById('take-away-address-box');
        const pickUpLocationBox = document.getElementById('pick-up-location-box');

        function syncTakeAwayMode() {
            if (!modeRadios.length) return;
            const current = document.querySelector('input[name="take_away_mode"]:checked')?.value || 'take_away';
            tabTakeAway?.classList.toggle('active', current === 'take_away');
            tabPickUp?.classList.toggle('active', current === 'pick_up');

            if (current === 'pick_up') {
                if (serviceTypeInput) serviceTypeInput.value = 'pick_up';
                if (takeAwayAddressBox) takeAwayAddressBox.style.display = 'none';
                if (pickUpLocationBox) pickUpLocationBox.style.display = 'block';
            } else {
                if (serviceTypeInput) serviceTypeInput.value = 'delivery';
                if (takeAwayAddressBox) takeAwayAddressBox.style.display = 'block';
                if (pickUpLocationBox) pickUpLocationBox.style.display = 'none';
            }
        }

        modeRadios.forEach((radio) => radio.addEventListener('change', syncTakeAwayMode));
        syncTakeAwayMode();

        const toggleEditBtn = document.getElementById('toggle-edit-address');
        const editPanel = document.getElementById('edit-address-panel');
        const labelInput = document.getElementById('address_label');
        const addressInput = document.getElementById('delivery_address');
        const labelPreview = document.getElementById('address-label-preview');
        const addressPreview = document.getElementById('address-detail-preview');

        toggleEditBtn?.addEventListener('click', () => editPanel?.classList.toggle('open'));
        labelInput?.addEventListener('input', function () {
            if (labelPreview) labelPreview.textContent = this.value;
        });
        addressInput?.addEventListener('input', function () {
            if (addressPreview) addressPreview.textContent = this.value;
        });

        document.querySelectorAll('[data-note-toggle]').forEach((btn) => {
            btn.addEventListener('click', function () {
                const idx = this.getAttribute('data-note-toggle');
                const wrap = document.getElementById('note-wrap-' + idx);
                if (wrap) {
                    wrap.classList.toggle('open');
                    const input = wrap.querySelector('input');
                    if (wrap.classList.contains('open') && input) input.focus();
                }
            });
        });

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