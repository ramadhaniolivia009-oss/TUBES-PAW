<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $menu->name }} - Mood Station Cafe</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        body {
            background-color: #101214;
            color: #ffffff;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            justify-content: center;
            min-height: 100vh;
        }
        .mobile-shell {
            width: 100%;
            max-width: 430px;
            background-color: #181A1C;
            min-height: 100vh;
            position: relative;
            display: flex;
            flex-direction: column;
            padding-bottom: 100px;
            overflow-x: hidden;
        }
        .hero-image-wrap {
            position: relative;
            width: 100%;
            height: 310px;
            background-color: #242629;
            overflow: hidden;
        }
        .hero-image-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            filter: brightness(0.78) contrast(1.05);
        }
        .hero-gradient {
            position: absolute;
            inset: 0;
            background: linear-gradient(
                to bottom,
                rgba(24, 26, 28, 0.25) 0%,
                rgba(24, 26, 28, 0.1) 55%,
                rgba(24, 26, 28, 0.95) 92%,
                #181A1C 100%
            );
        }
        .back-btn {
            position: absolute;
            top: 22px;
            left: 20px;
            z-index: 10;
            width: 38px;
            height: 38px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            text-decoration: none;
            border-radius: 50%;
            background: rgba(0, 0, 0, 0.25);
            transition: background 0.2s;
        }
        .back-btn:hover {
            background: rgba(255, 255, 255, 0.15);
        }
        .detail-body {
            padding: 0 24px;
            margin-top: -22px;
            position: relative;
            z-index: 5;
        }
        .menu-heading {
            font-family: Georgia, 'Times New Roman', serif;
            font-size: 26px;
            font-weight: 500;
            text-align: center;
            color: #F5F5F5;
            margin-bottom: 18px;
            letter-spacing: 0.3px;
        }
        .menu-desc {
            font-family: Georgia, 'Times New Roman', serif;
            font-size: 14.5px;
            line-height: 1.65;
            color: #E2E4E6;
            margin-bottom: 24px;
        }
        .price-info {
            font-size: 13px;
            color: #9CA3AF;
            margin-bottom: 18px;
        }
        .section-title {
            font-family: Georgia, 'Times New Roman', serif;
            font-size: 19px;
            font-weight: 600;
            color: #FFFFFF;
            margin-bottom: 12px;
        }
        .option-row {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 24px;
        }
        .pill-btn {
            padding: 7px 18px;
            border-radius: 999px;
            font-size: 12.5px;
            font-weight: 600;
            border: 1px solid rgba(255, 255, 255, 0.75);
            background-color: transparent;
            color: #FFFFFF;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .pill-btn.active {
            background-color: #064E40;
            border-color: #064E40;
            color: #FFFFFF;
        }
        .option-divider {
            width: 1px;
            height: 24px;
            background-color: rgba(255, 255, 255, 0.5);
            margin: 0 2px;
        }
        .bottom-bar {
            position: fixed;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 100%;
            max-width: 430px;
            background-color: #181A1C;
            padding: 16px 24px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            z-index: 20;
        }
        .qty-control {
            display: flex;
            align-items: center;
            gap: 14px;
        }
        .qty-circle {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background-color: #FFFFFF;
            color: #181A1C;
            border: none;
            font-size: 20px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: transform 0.1s;
        }
        .qty-circle:active {
            transform: scale(0.94);
        }
        .qty-number {
            font-family: Georgia, 'Times New Roman', serif;
            font-size: 18px;
            font-weight: 700;
            color: #FFFFFF;
            min-width: 16px;
            text-align: center;
        }
        .submit-cart-btn {
            flex: 1;
            height: 48px;
            border-radius: 999px;
            background-color: #064E40;
            color: #FFFFFF;
            border: none;
            font-family: Georgia, 'Times New Roman', serif;
            font-size: 15.5px;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            cursor: pointer;
            transition: background 0.2s;
        }
        .submit-cart-btn:hover {
            background-color: #086352;
        }
        .toast-notif {
            position: fixed;
            top: 20px;
            left: 50%;
            transform: translateX(-50%);
            background-color: #064E40;
            color: #fff;
            padding: 10px 18px;
            border-radius: 999px;
            font-size: 13px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.4);
            display: none;
            z-index: 50;
        }
    </style>
</head>
<body>
@php
    $isDrink = in_array(strtolower($menu->category), ['kopi', 'non-kopi', 'minuman'], true);
    $mode = request('mode', 'dine-in');
@endphp

<div class="mobile-shell">
    <div class="toast-notif" id="toastNotif"></div>

    <div class="hero-image-wrap">
        <a href="{{ route('menus.index', ['mode' => $mode]) }}" class="back-btn" title="Kembali ke Menu">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="19" y1="12" x2="5" y2="12"></line>
                <polyline points="12 19 5 12 12 5"></polyline>
            </svg>
        </a>
        <img src="{{ $menu->image_url }}" alt="{{ $menu->name }}">
        <div class="hero-gradient"></div>
    </div>

    <div class="detail-body">
        <h1 class="menu-heading">{{ $menu->name }}</h1>

        <p class="menu-desc">
            {{ $menu->description ?: 'Diciptakan melalui campuran saksama dari bahan pilihan terbaik kami untuk cita rasa otentik dan nikmat.' }}
        </p>

        <div class="price-info">
            Harga Satuan: <strong style="color:#fff;">Rp. {{ number_format((float) $menu->price, 0, ',', '.') }}</strong>
        </div>

        @if ($isDrink)
            <div class="section-title">Kebutuhan</div>
            <div class="option-row" id="primary-options">
                <button type="button" class="pill-btn active" onclick="selectOption(this, 'primary-options')">Iced</button>
                <div class="option-divider"></div>
                <button type="button" class="pill-btn" onclick="selectOption(this, 'primary-options')">Hot</button>
            </div>
        @else
            <div class="section-title">Preparation</div>
            <div class="option-row" id="primary-options">
                <button type="button" class="pill-btn active" onclick="selectOption(this, 'primary-options')">Sedang</button>
                <div class="option-divider"></div>
                <button type="button" class="pill-btn" onclick="selectOption(this, 'primary-options')">Tidak Pedas</button>
                <button type="button" class="pill-btn" onclick="selectOption(this, 'primary-options')">Pedas</button>
            </div>
        @endif

        <div class="section-title">Ukuran</div>
        <div class="option-row" id="size-options">
            <button type="button" class="pill-btn active" onclick="selectOption(this, 'size-options')">Reguler</button>
            <div class="option-divider"></div>
            <button type="button" class="pill-btn" onclick="selectOption(this, 'size-options')">Large</button>
        </div>
    </div>

    <div class="bottom-bar">
        <div class="qty-control">
            <button type="button" class="qty-circle" onclick="changeQty(-1)">−</button>
            <span class="qty-number" id="qtyValue">1</span>
            <button type="button" class="qty-circle" onclick="changeQty(1)">+</button>
        </div>

        <button type="button" class="submit-cart-btn" onclick="submitSelection()">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="9" cy="21" r="1"></circle>
                <circle cx="20" cy="21" r="1"></circle>
                <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
            </svg>
            <span>Tambahkan</span>
        </button>
    </div>
</div>

<script>
    let qty = 1;
    const unitPrice = {{ (float) $menu->price }};
    const menuName = @json($menu->name);
    const backUrl = @json(route('menus.index', ['mode' => $mode]));

    function selectOption(btn, groupId) {
        const group = document.getElementById(groupId);
        group.querySelectorAll('.pill-btn').forEach(el => el.classList.remove('active'));
        btn.classList.add('active');
    }

    function changeQty(delta) {
        qty = Math.max(1, qty + delta);
        document.getElementById('qtyValue').textContent = qty;
    }

    function submitSelection() {
        const primaryOpt = document.querySelector('#primary-options .pill-btn.active')?.textContent.trim() || '';
        const sizeOpt = document.querySelector('#size-options .pill-btn.active')?.textContent.trim() || '';
        const total = qty * unitPrice;

        const toast = document.getElementById('toastNotif');
        toast.textContent = `${qty}x ${menuName} (${primaryOpt}, ${sizeOpt}) • Rp. ${total.toLocaleString('id-ID')}`;
        toast.style.display = 'block';

        setTimeout(() => {
            window.location.href = backUrl;
        }, 900);
    }
</script>
</body>
</html>