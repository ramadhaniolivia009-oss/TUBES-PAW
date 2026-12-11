<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran — Moods Station</title>
    <style>
        :root {
            --brand: #0a4f4a;
            --brand-dark: #073b37;
            --bg-outer: #3d3e3c;
            --surface: #ffffff;
            --surface-soft: #f2f3f2;
            --border: #dfe3e2;
            --text: #181a19;
            --muted: #6e7370;
        }

        * {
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
            padding: 9px 12px;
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
            margin: 0 0 8px;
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
        .field-group textarea,
        .field-group select {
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
            border-top: 1px solid var(--border);
            margin-bottom: 16px;
        }

        .order-item {
            display: flex;
            gap: 12px;
            padding: 14px 0;
            border-bottom: 1px solid var(--border);
            align-items: flex-start;
        }

        .item-thumb {
            width: 68px;
            height: 68px;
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
            font-size: 12px;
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

        .payment-select-box {
            position: relative;
            margin-bottom: 18px;
        }

        .payment-select {
            width: 100%;
            background: var(--surface-soft);
            border: 1px solid transparent;
            border-radius: 10px;
            padding: 11px 14px;
            font-size: 13px;
            font-weight: 600;
            color: var(--text);
            cursor: pointer;
        }

        .summary-rows {
            border-top: 1px solid var(--border);
            padding-top: 12px;
            margin-bottom: 18px;
            font-size: 12.5px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 7px;
            color: var(--muted);
        }

        .summary-row.total {
            margin-top: 10px;
            padding-top: 10px;
            border-top: 1px solid var(--border);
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
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
        }

        .pay-btn:hover {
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
            'product_id' => 1,
            'item_name' => 'Americano',
            'variant' => 'Iced/ Hot',
            'image' => asset('images/americano.png'),
            'unit_price' => 18600,
            'quantity' => 1,
        ],
        [
            'product_id' => 2,
            'item_name' => 'Americano',
            'variant' => 'Iced/ Hot',
            'image' => asset('images/americano.png'),
            'unit_price' => 18600,
            'quantity' => 1,
        ],
    ];

    $selectedMode = old('order_mode', 'take_away');
    $selectedServiceType = old('service_type', $selectedMode === 'pick_up' ? 'pick_up' : 'delivery');
@endphp

<div class="phone-shell">
    <form action="{{ route('orders.store') }}" method="POST" id="payment-form">
        @csrf

        <div class="header">
            <a href="{{ url()->previous() ?: route('orders.index') }}" class="back-btn" aria-label="Kembali">&#8592;</a>
            <h1 class="header-title">Pembayaran</h1>
        </div>

        @if ($errors->any())
            <div class="error-box">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <div class="segmented" role="tablist" aria-label="Mode Pengambilan">
            <label id="tab-take-away" class="{{ $selectedMode === 'take_away' ? 'active' : '' }}">
                <input type="radio" name="order_mode" value="take_away" @checked($selectedMode === 'take_away')>
                Take Away
            </label>
            <label id="tab-pick-up" class="{{ $selectedMode === 'pick_up' ? 'active' : '' }}">
                <input type="radio" name="order_mode" value="pick_up" @checked($selectedMode === 'pick_up')>
                Pick Up
            </label>
        </div>

        <input type="hidden" name="service_type" id="service_type" value="{{ $selectedServiceType }}">

        <div class="address-box" id="delivery-section">
            <p class="section-title">Alamat Pengantaran</p>
            <p class="address-heading" id="address-label-preview">{{ old('address_label', 'Arcawinangun Estate') }}</p>
            <p class="address-detail" id="address-detail-preview">
                {{ old('delivery_address', 'Arcawinangun Estate blok AD3 no 7, Purwokerto Timur, Banyumas, Jawa Tengah') }}
            </p>
            <button type="button" class="outline-btn" id="toggle-edit-address">
                &#9998; Edit Alamat
            </button>

            <div class="edit-panel {{ $errors->hasAny(['delivery_address', 'customer_name', 'customer_whatsapp', 'customer_email']) ? 'open' : '' }}" id="edit-address-panel">
                <div class="field-group">
                    <label for="address_label">Label Tempat</label>
                    <input type="text" id="address_label" name="address_label" value="{{ old('address_label', 'Arcawinangun Estate') }}">
                </div>
                <div class="field-group">
                    <label for="delivery_address">Alamat Lengkap</label>
                    <textarea id="delivery_address" name="delivery_address" rows="2">{{ old('delivery_address', 'Arcawinangun Estate blok AD3 no 7, Purwokerto Timur, Banyumas, Jawa Tengah') }}</textarea>
                </div>
                <div class="field-group">
                    <label for="customer_name">Nama Penerima</label>
                    <input type="text" id="customer_name" name="customer_name" value="{{ old('customer_name', 'Pelanggan Moods') }}" required>
                </div>
                <div class="field-group">
                    <label for="customer_whatsapp">No. WhatsApp</label>
                    <input type="text" id="customer_whatsapp" name="customer_whatsapp" value="{{ old('customer_whatsapp', '081234567890') }}" required>
                </div>
                <div class="field-group">
                    <label for="customer_email">Email</label>
                    <input type="email" id="customer_email" name="customer_email" value="{{ old('customer_email', 'customer@moodsstation.id') }}" required>
                </div>
            </div>
        </div>

        <div class="address-box" id="pickup-section" style="display: none;">
            <p class="section-title">Detail Pick Up</p>
            <p class="address-detail">Ambil langsung pesananmu di outlet Moods Station sesuai jam pilihan.</p>
            <div class="field-group">
                <label for="pickup_time">Jam Pengambilan</label>
                <input type="text" id="pickup_time" name="pickup_time" value="{{ old('pickup_time', '19:00') }}" placeholder="Contoh: 19:00">
            </div>
        </div>

        <div class="item-list">
            @foreach ($items as $index => $item)
                @php
                    $name = $item['item_name'] ?? 'Americano';
                    $variant = $item['variant'] ?? 'Iced/ Hot';
                    $price = (int) ($item['unit_price'] ?? 18600);
                    $qty = (int) ($item['quantity'] ?? 1);
                    $thumb = $item['image'] ?? asset('images/americano.png');
                    $itemNote = old("manual_items.$index.note", $item['note'] ?? '');
                @endphp
                <div class="order-item" data-index="{{ $index }}" data-price="{{ $price }}">
                    <img src="{{ $thumb }}" alt="{{ $name }}" class="item-thumb" onerror="this.style.display='none'">

                    <div class="item-body">
                        <div class="item-top">
                            <div>
                                <p class="item-name">{{ $name }}</p>
                                <p class="item-variant">{{ $variant }}</p>
                            </div>

                            <div class="qty-control">
                                <button type="button" class="qty-btn btn-minus" aria-label="Kurangi jumlah">&minus;</button>
                                <span class="qty-value">{{ $qty }}</span>
                                <button type="button" class="qty-btn btn-plus" aria-label="Tambah jumlah">+</button>
                            </div>
                        </div>

                        <p class="item-price">Rp {{ number_format($price, 0, ',', '.') }}</p>

                        <button type="button" class="note-trigger" data-note-toggle="{{ $index }}">
                            &#128196; Tambahkan Catatan
                        </button>

                        <div class="note-input-wrap {{ $itemNote !== '' ? 'open' : '' }}" id="note-wrap-{{ $index }}">
                            <input
                                type="text"
                                name="manual_items[{{ $index }}][note]"
                                value="{{ $itemNote }}"
                                placeholder="Contoh: less ice, no sugar"
                                style="width: 100%; margin-top: 6px; padding: 6px 8px; border: 1px solid var(--border); border-radius: 7px; font-size: 12px;"
                            >
                        </div>

                        <input type="hidden" name="manual_items[{{ $index }}][item_name]" value="{{ $name }}">
                        <input type="hidden" name="manual_items[{{ $index }}][unit_price]" value="{{ $price }}">
                        <input type="hidden" name="manual_items[{{ $index }}][quantity]" class="qty-input" value="{{ $qty }}">
                    </div>
                </div>
            @endforeach
        </div>

        <input type="hidden" name="notes" id="combined_notes" value="{{ old('notes') }}">

        <p class="section-title">Metode Pembayaran</p>
        <div class="payment-select-box">
            <select name="payment_method" id="payment_method" class="payment-select" aria-label="Metode Pembayaran">
                <option value="mandiri_2143" @selected(old('payment_method', 'mandiri_2143') === 'mandiri_2143')>
                    Mandiri &nbsp; **** **** **** 2143
                </option>
                <option value="qris" @selected(old('payment_method') === 'qris')>
                    QRIS Instant Payment
                </option>
                <option value="cash" @selected(old('payment_method') === 'cash')>
                    Tunai / Kasir
                </option>
            </select>
        </div>

        <div class="summary-rows">
            <div class="summary-row">
                <span id="subtotal-label">Subtotal ({{ collect($items)->sum('quantity') }} item)</span>
                <span id="subtotal-value">Rp 0</span>
            </div>
            <div class="summary-row">
                <span>Diskon</span>
                <span id="discount-value">Rp 0</span>
            </div>
            <div class="summary-row total">
                <span>Total Pembayaran</span>
                <span id="total-value">Rp 0</span>
            </div>
        </div>

        <button type="submit" class="pay-btn">Bayar</button>
    </form>
</div>

<script>
    (function () {
        const formatRupiah = (num) => 'Rp ' + Number(num || 0).toLocaleString('id-ID');

        const modeRadios = document.querySelectorAll('input[name="order_mode"]');
        const tabTakeAway = document.getElementById('tab-take-away');
        const tabPickUp = document.getElementById('tab-pick-up');
        const serviceTypeInput = document.getElementById('service_type');
        const deliverySection = document.getElementById('delivery-section');
        const pickupSection = document.getElementById('pickup-section');

        function syncMode() {
            const mode = document.querySelector('input[name="order_mode"]:checked')?.value || 'take_away';
            tabTakeAway.classList.toggle('active', mode === 'take_away');
            tabPickUp.classList.toggle('active', mode === 'pick_up');

            if (mode === 'pick_up') {
                serviceTypeInput.value = 'pick_up';
                deliverySection.style.display = 'none';
                pickupSection.style.display = 'block';
            } else {
                serviceTypeInput.value = 'delivery';
                deliverySection.style.display = 'block';
                pickupSection.style.display = 'none';
            }
        }

        modeRadios.forEach((radio) => radio.addEventListener('change', syncMode));
        syncMode();

        const toggleEditBtn = document.getElementById('toggle-edit-address');
        const editPanel = document.getElementById('edit-address-panel');
        const labelInput = document.getElementById('address_label');
        const addressInput = document.getElementById('delivery_address');
        const labelPreview = document.getElementById('address-label-preview');
        const addressPreview = document.getElementById('address-detail-preview');

        if (toggleEditBtn && editPanel) {
            toggleEditBtn.addEventListener('click', function () {
                editPanel.classList.toggle('open');
                if (labelInput && labelPreview) {
                    labelPreview.textContent = labelInput.value;
                }
                if (addressInput && addressPreview) {
                    addressPreview.textContent = addressInput.value;
                }
            });
        }

        document.querySelectorAll('[data-note-toggle]').forEach((btn) => {
            btn.addEventListener('click', function () {
                const idx = this.getAttribute('data-note-toggle');
                const wrap = document.getElementById('note-wrap-' + idx);
                if (wrap) {
                    wrap.classList.toggle('open');
                    const input = wrap.querySelector('input');
                    if (wrap.classList.contains('open') && input) {
                        input.focus();
                    }
                }
            });
        });

        const subtotalLabel = document.getElementById('subtotal-label');
        const subtotalValue = document.getElementById('subtotal-value');
        const discountValue = document.getElementById('discount-value');
        const totalValue = document.getElementById('total-value');
        const combinedNotesInput = document.getElementById('combined_notes');
        const discount = 0;

        function recalculateSummary() {
            let totalQty = 0;
            let subtotal = 0;
            const notes = [];

            document.querySelectorAll('.order-item').forEach((row) => {
                const price = parseInt(row.getAttribute('data-price') || '0', 10);
                const qtyInput = row.querySelector('.qty-input');
                const qtyText = row.querySelector('.qty-value');
                const noteField = row.querySelector('.note-input-wrap input');

                const qty = Math.max(0, parseInt(qtyInput.value || '0', 10));
                qtyInput.value = qty;
                qtyText.textContent = qty;

                totalQty += qty;
                subtotal += price * qty;

                if (noteField && noteField.value.trim() !== '') {
                    const itemName = row.querySelector('.item-name')?.textContent?.trim() || 'Item';
                    notes.push(`${itemName}: ${noteField.value.trim()}`);
                }
            });

            const finalTotal = Math.max(0, subtotal - discount);
            subtotalLabel.textContent = `Subtotal (${totalQty} item)`;
            subtotalValue.textContent = formatRupiah(subtotal);
            discountValue.textContent = formatRupiah(discount);
            totalValue.textContent = formatRupiah(finalTotal);

            if (combinedNotesInput) {
                combinedNotesInput.value = notes.join(' | ');
            }
        }

        document.querySelectorAll('.order-item').forEach((row) => {
            const minusBtn = row.querySelector('.btn-minus');
            const plusBtn = row.querySelector('.btn-plus');
            const qtyInput = row.querySelector('.qty-input');

            minusBtn?.addEventListener('click', function () {
                const current = parseInt(qtyInput.value || '0', 10);
                qtyInput.value = Math.max(0, current - 1);
                recalculateSummary();
            });

            plusBtn?.addEventListener('click', function () {
                const current = parseInt(qtyInput.value || '0', 10);
                qtyInput.value = current + 1;
                recalculateSummary();
            });
        });

        document.querySelectorAll('.note-input-wrap input').forEach((input) => {
            input.addEventListener('input', recalculateSummary);
        });

        recalculateSummary();
    })();
</script>
</body>
</html>