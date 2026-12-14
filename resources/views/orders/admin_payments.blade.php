<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan &amp; Pembayaran — Moods Station</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #F4F5F4;
        }
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-thumb {
            background: #CBD5E1;
            border-radius: 9999px;
        }
    </style>
</head>
<body class="text-[#1E293B] antialiased flex min-h-screen">

    @php
        $hasLogo = file_exists(public_path('images/menu/Logo-Mood.png'));
        $ordersCollection = isset($orders)
            ? (method_exists($orders, 'getCollection') ? $orders->getCollection() : collect($orders))
            : collect([
                (object) [
                    'id' => 2041,
                    'order_code' => '#ORD-2041',
                    'time_label' => '09:42 WIB',
                    'customer_name' => 'Nadia Kusuma',
                    'customer_phone' => '0812-3456-7890',
                    'service_type' => 'Dine-In · Meja 08',
                    'payment_method' => 'Mandiri',
                    'payment_last4' => '2143',
                    'payment_proof' => 'bukti_transfer.jpg',
                    'total_amount' => 41600,
                    'status' => 'perlu_cek',
                    'status_label' => 'Perlu Cek',
                    'action_label' => 'Periksa',
                    'items' => [
                        ['name' => '1x Caramel Latte (Iced)', 'note' => 'Catatan: Es sedikit, Less Sugar', 'price' => 13000],
                        ['name' => '1x Dimsum Ayam', 'note' => null, 'price' => 11000],
                        ['name' => '1x Choco Mood Cheesecake', 'note' => null, 'price' => 17600],
                    ],
                ],
                (object) [
                    'id' => 2040,
                    'order_code' => '#ORD-2040',
                    'time_label' => '09:31 WIB',
                    'customer_name' => 'Bima Santoso',
                    'customer_phone' => '0813-9876-5432',
                    'service_type' => 'Delivery · Arca',
                    'payment_method' => 'Mandiri',
                    'payment_last4' => '8821',
                    'payment_proof' => 'bukti_2040.jpg',
                    'total_amount' => 38000,
                    'status' => 'diproses',
                    'status_label' => 'Diproses',
                    'action_label' => 'Kelola',
                    'items' => [
                        ['name' => '1x Kopi Susu Gula Aren', 'note' => null, 'price' => 18000],
                        ['name' => '1x Kentang Goreng', 'note' => null, 'price' => 20000],
                    ],
                ],
                (object) [
                    'id' => 2039,
                    'order_code' => '#ORD-2039',
                    'time_label' => '09:18 WIB',
                    'customer_name' => 'Sinta Maharani',
                    'customer_phone' => '0856-1122-3344',
                    'service_type' => 'Pick Up · 10:00 WIB',
                    'payment_method' => 'BRI',
                    'payment_last4' => '5509',
                    'payment_proof' => 'bukti_2039.jpg',
                    'total_amount' => 24000,
                    'status' => 'siap_diambil',
                    'status_label' => 'Siap Diambil',
                    'action_label' => 'Kelola',
                    'items' => [
                        ['name' => '1x Matcha Latte', 'note' => null, 'price' => 24000],
                    ],
                ],
                (object) [
                    'id' => 2038,
                    'order_code' => '#ORD-2038',
                    'time_label' => '09:05 WIB',
                    'customer_name' => 'Dimas Wijaya',
                    'customer_phone' => '0819-4455-6677',
                    'service_type' => 'Dine-In · Meja 03',
                    'payment_method' => 'Mandiri',
                    'payment_last4' => '1092',
                    'payment_proof' => 'bukti_2038.jpg',
                    'total_amount' => 62000,
                    'status' => 'selesai',
                    'status_label' => 'Selesai',
                    'action_label' => 'Kelola',
                    'items' => [
                        ['name' => '2x Americano', 'note' => null, 'price' => 32000],
                        ['name' => '1x Croissant', 'note' => null, 'price' => 30000],
                    ],
                ],
                (object) [
                    'id' => 2037,
                    'order_code' => '#ORD-2037',
                    'time_label' => '08:47 WIB',
                    'customer_name' => 'Tari Putri',
                    'customer_phone' => '0878-7788-9900',
                    'service_type' => 'Delivery · Soehat',
                    'payment_method' => 'BRI',
                    'payment_last4' => '3310',
                    'payment_proof' => 'bukti_2037.jpg',
                    'total_amount' => 23000,
                    'status' => 'dibatalkan',
                    'status_label' => 'Dibatalkan',
                    'action_label' => 'Kelola',
                    'items' => [
                        ['name' => '1x Lemon Tea', 'note' => null, 'price' => 23000],
                    ],
                ],
            ]);
        $activeOrder = $ordersCollection->first();
    @endphp

    <!-- SIDEBAR -->
    <aside class="w-[240px] bg-[#16201B] text-white flex flex-col justify-between fixed inset-y-0 left-0 z-20">
        <div>
            <!-- HEADER LOGO BRAND -->
            <div class="px-5 py-5 flex items-center gap-3">
                @if ($hasLogo)
                    <img
                        src="{{ asset('images/menu/Logo-Mood.png') }}"
                        alt="Logo Mood Station"
                        class="w-10 h-10 rounded-full object-cover shrink-0 border border-white/15 bg-white"
                    >
                @else
                    <div class="w-10 h-10 rounded-full bg-[#D9821B] flex items-center justify-center font-bold text-lg text-[#16201B] shrink-0">
                        M
                    </div>
                @endif
                <div class="min-w-0">
                    <h1 class="font-bold text-[15px] leading-tight truncate">Mood Station</h1>
                    <p class="text-xs text-gray-400 truncate">Admin Cafe</p>
                </div>
            </div>

            <!-- NAVIGASI -->
            <nav class="px-3 space-y-1 mt-2">
                <a href="{{ url('/admin/dashboard') }}"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium text-gray-300 hover:bg-white/5 hover:text-white transition">
                    <i data-lucide="layout-grid" class="w-4 h-4 shrink-0"></i>
                    <span>Dashboard</span>
                </a>

                <a href="{{ \Illuminate\Support\Facades\Route::has('orders.index') ? route('orders.index') : url('/orders') }}"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold bg-[#0E5A44] text-white shadow-sm transition">
                    <i data-lucide="receipt" class="w-4 h-4 shrink-0"></i>
                    <span>Pesanan &amp; Bayar</span>
                </a>

                <a href="{{ \Illuminate\Support\Facades\Route::has('admin.menu.index') ? route('admin.menu.index') : url('/admin/menu') }}"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium text-gray-300 hover:bg-white/5 hover:text-white transition">
                    <i data-lucide="utensils" class="w-4 h-4 shrink-0"></i>
                    <span>Menu Cafe</span>
                </a>

                <a href="{{ url('/admin/categories-tables') }}"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium text-gray-300 hover:bg-white/5 hover:text-white transition">
                    <i data-lucide="armchair" class="w-4 h-4 shrink-0"></i>
                    <span>Kategori &amp; Meja</span>
                </a>

                <a href="{{ url('/admin/users') }}"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium text-gray-300 hover:bg-white/5 hover:text-white transition">
                    <i data-lucide="users" class="w-4 h-4 shrink-0"></i>
                    <span>User &amp; Akun</span>
                </a>
            </nav>
        </div>

        <!-- PROFIL ADMIN DI BAGIAN BAWAH SIDEBAR -->
        <div class="p-4 border-t border-white/10">
            <div class="flex items-center gap-3 px-1 py-1">
                @if ($hasLogo)
                    <img
                    src="{{ asset('images/menu/User.png') }}"
                    alt="Logo Profil Okta"
                    class="w-9 h-9 rounded-full object-cover shrink-0 border border-white/15 bg-white"
                    >
                @else
                    <div class="w-9 h-9 rounded-full bg-white/10 flex items-center justify-center text-xs font-semibold text-gray-200 shrink-0">
                        OK
                    </div>
                @endif
                <div class="min-w-0">
                    <p class="text-sm font-semibold leading-tight truncate">Okta</p>
                    <p class="text-[11px] text-gray-400 truncate">Admin Moods Station</p>
                </div>
            </div>
        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="flex-1 ml-[240px] p-7">
        @if (session('success'))
            <div class="mb-5 px-4 py-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold">
                {{ session('success') }}
            </div>
        @endif

        <!-- TOP BAR -->
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
            <div>
                <h2 class="text-2xl font-bold text-[#111827] tracking-tight">Pesanan &amp; Pembayaran</h2>
                <p class="text-sm text-gray-500 mt-0.5">Pantau pesanan masuk, verifikasi bukti transfer, dan kelola status layanan.</p>
            </div>
            <div class="w-full lg:w-[290px]">
                <input
                    id="searchInput"
                    type="text"
                    placeholder="Cari pesanan atau menu..."
                    oninput="filterOrders()"
                    class="w-full px-4 py-2.5 rounded-full bg-white border border-gray-200 text-xs text-gray-700 placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-[#0E5A44]/20 focus:border-[#0E5A44]"
                >
            </div>
        </div>

        <!-- SUMMARY CARDS -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-5">
            <div class="bg-white rounded-2xl border border-gray-200/80 p-5 shadow-2xs">
                <div class="flex items-center justify-between text-xs font-medium text-gray-500 mb-3">
                    <span>Pesanan Hari Ini</span>
                    <i data-lucide="clipboard-list" class="w-4 h-4 text-[#D9821B]"></i>
                </div>
                <div class="text-3xl font-bold text-[#111827]">{{ $todayOrdersCount ?? 38 }}</div>
                <p class="text-xs text-gray-400 mt-2">Dine-In, Pick Up &amp; Delivery</p>
            </div>

            <div class="bg-white rounded-2xl border border-gray-200/80 p-5 shadow-2xs">
                <div class="flex items-center justify-between text-xs font-medium text-gray-500 mb-3">
                    <span>Perlu Verifikasi Bayar</span>
                    <i data-lucide="mail" class="w-4 h-4 text-gray-500"></i>
                </div>
                <div class="text-3xl font-bold text-[#111827]">{{ $pendingVerifyCount ?? 4 }}</div>
                <p class="text-xs text-gray-400 mt-2">Bukti transfer menunggu cek</p>
            </div>

            <div class="bg-white rounded-2xl border border-gray-200/80 p-5 shadow-2xs">
                <div class="flex items-center justify-between text-xs font-medium text-gray-500 mb-3">
                    <span>Total Pendapatan</span>
                    <i data-lucide="banknote" class="w-4 h-4 text-[#0E5A44]"></i>
                </div>
                <div class="text-3xl font-bold text-[#111827]">Rp {{ number_format($totalRevenue ?? 1842000, 0, ',', '.') }}</div>
                <p class="text-xs text-gray-400 mt-2">Dari {{ $verifiedTransactionsCount ?? 34 }} transaksi terverifikasi</p>
            </div>
        </div>

        <!-- FILTER & CTA -->
        <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
            <div class="flex flex-wrap items-center gap-2" id="filterButtons">
                <button type="button" data-filter="all" onclick="setFilter('all')"
                        class="filter-btn px-4 py-2 rounded-full text-xs font-semibold bg-[#0E5A44] text-white transition">
                    Semua ({{ $ordersCollection->count() }})
                </button>
                <button type="button" data-filter="dine-in" onclick="setFilter('dine-in')"
                        class="filter-btn px-4 py-2 rounded-full text-xs font-medium bg-white text-gray-600 border border-gray-200 hover:bg-gray-50 transition">
                    Dine-In
                </button>
                <button type="button" data-filter="pick up" onclick="setFilter('pick up')"
                        class="filter-btn px-4 py-2 rounded-full text-xs font-medium bg-white text-gray-600 border border-gray-200 hover:bg-gray-50 transition">
                    Pick Up
                </button>
                <button type="button" data-filter="delivery" onclick="setFilter('delivery')"
                        class="filter-btn px-4 py-2 rounded-full text-xs font-medium bg-white text-gray-600 border border-gray-200 hover:bg-gray-50 transition">
                    Delivery
                </button>
            </div>

            <a href="{{ \Illuminate\Support\Facades\Route::has('orders.create') ? route('orders.create') : url('/orders/create') }}"
               class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-[#0E5A44] hover:bg-[#0B4736] text-xs font-semibold text-white transition">
                <span>+ Tambah Pesanan</span>
            </a>
        </div>

        <!-- TABLE & DETAIL PANEL -->
        <div class="grid grid-cols-1 xl:grid-cols-12 gap-5 items-start">
            <!-- TABEL PESANAN -->
            <div class="xl:col-span-7 bg-white rounded-2xl border border-gray-200/80 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-gray-100 text-xs font-semibold text-gray-500">
                                <th class="py-3.5 pl-5 pr-3">Pesanan</th>
                                <th class="py-3.5 px-3">Pelanggan &amp; Layanan</th>
                                <th class="py-3.5 px-3">Total</th>
                                <th class="py-3.5 px-3">Status</th>
                                <th class="py-3.5 pl-3 pr-5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-xs" id="ordersTableBody">
                            @foreach ($ordersCollection as $order)
                                @php
                                    $code = $order->order_code ?? ('#ORD-' . $order->id);
                                    $timeLabel = $order->time_label ?? optional($order->ordered_at ?? $order->created_at)->format('H:i \W\I\B');
                                    $serviceText = $order->service_type ?? 'Dine-In';
                                    $paymentBank = $order->payment_method ?? 'Mandiri';
                                    $last4 = $order->payment_last4 ?? '2143';
                                    $statusSlug = strtolower((string) ($order->status ?? 'perlu_cek'));
                                    $statusText = $order->status_label ?? strtoupper(str_replace('_', ' ', $statusSlug));
                                    $actionText = $order->action_label ?? ($statusSlug === 'perlu_cek' ? 'Periksa' : 'Kelola');
                                    $itemsList = $order->items ?? [];

                                    $badgeClass = match (true) {
                                        str_contains($statusSlug, 'cek') => 'bg-amber-50 text-amber-700 border-amber-200',
                                        str_contains($statusSlug, 'proses') => 'bg-blue-50 text-blue-600 border-blue-200',
                                        str_contains($statusSlug, 'siap') => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                        str_contains($statusSlug, 'selesai') => 'bg-green-50 text-green-700 border-green-200',
                                        str_contains($statusSlug, 'batal') => 'bg-red-50 text-red-600 border-red-200',
                                        default => 'bg-gray-100 text-gray-700 border-gray-200',
                                    };

                                    $payload = [
                                        'id' => $order->id ?? $loop->index,
                                        'code' => $code,
                                        'customer' => $order->customer_name ?? 'Pelanggan',
                                        'phone' => $order->customer_phone ?? '-',
                                        'service' => $serviceText,
                                        'bank' => $paymentBank,
                                        'last4' => $last4,
                                        'proof' => $order->payment_proof ?? 'bukti_transfer.jpg',
                                        'total' => (int) ($order->total_amount ?? 0),
                                        'status' => $statusSlug,
                                        'items' => $itemsList,
                                    ];
                                @endphp
                                <tr class="order-row hover:bg-gray-50/80 transition {{ $loop->first ? 'bg-gray-50/60' : '' }}"
                                    data-service="{{ strtolower($serviceText) }}"
                                    data-search="{{ strtolower($code . ' ' . ($order->customer_name ?? '') . ' ' . $serviceText . ' ' . $statusText) }}">
                                    <td class="py-3.5 pl-5 pr-3 align-top">
                                        <div class="font-bold text-gray-900 text-[13px]">{{ $code }}</div>
                                        <div class="text-[11px] text-gray-400 mt-0.5">{{ $timeLabel }}</div>
                                    </td>
                                    <td class="py-3.5 px-3 align-top">
                                        <div class="font-semibold text-gray-900 text-[13px]">{{ $order->customer_name ?? 'Pelanggan' }}</div>
                                        <div class="text-[11px] text-gray-500 mt-0.5">{{ $serviceText }}</div>
                                        <div class="text-[11px] text-gray-400">{{ $paymentBank }}</div>
                                    </td>
                                    <td class="py-3.5 px-3 align-top font-bold text-gray-900 whitespace-nowrap">
                                        Rp {{ number_format((int) ($order->total_amount ?? 0), 0, ',', '.') }}
                                    </td>
                                    <td class="py-3.5 px-3 align-top whitespace-nowrap">
                                        <span class="inline-block px-2.5 py-1 rounded-full text-[11px] font-semibold border {{ $badgeClass }}">
                                            {{ $statusText }}
                                        </span>
                                    </td>
                                    <td class="py-3.5 pl-3 pr-5 text-right align-top whitespace-nowrap">
                                        <button type="button"
                                                onclick='selectOrder(@json($payload))'
                                                class="font-semibold {{ $statusSlug === 'perlu_cek' ? 'text-[#0E5A44]' : 'text-gray-700' }} hover:underline">
                                            {{ $actionText }}
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- PANEL DETAIL PESANAN -->
            @php
                $first = $ordersCollection->first();
                $firstCode = $first->order_code ?? '#ORD-2041';
                $firstCustomer = $first->customer_name ?? 'Nadia Kusuma';
                $firstPhone = $first->customer_phone ?? '0812-3456-7890';
                $firstService = $first->service_type ?? 'Dine-In · Meja 08';
                $firstBank = $first->payment_method ?? 'Mandiri';
                $firstLast4 = $first->payment_last4 ?? '2143';
                $firstProof = $first->payment_proof ?? 'bukti_transfer.jpg';
                $firstTotal = (int) ($first->total_amount ?? 41600);
                $firstItems = $first->items ?? [];
                $destroyUrl = ($first && isset($first->id) && \Illuminate\Support\Facades\Route::has('orders.destroy'))
                    ? route('orders.destroy', $first->id)
                    : '#';
            @endphp
            <div class="xl:col-span-5 bg-white rounded-2xl border border-gray-200/80 p-5">
                <div class="flex items-start justify-between gap-3 pb-4 border-b border-gray-100">
                    <div>
                        <h3 id="detailCode" class="text-base font-bold text-gray-900">Detail {{ $firstCode }}</h3>
                        <p id="detailMeta" class="text-xs text-gray-500 mt-0.5">{{ $firstCustomer }} · {{ $firstPhone }} · {{ $firstService }}</p>
                    </div>
                    <form id="deleteOrderForm" action="{{ $destroyUrl }}" method="POST" onsubmit="return confirm('Hapus pesanan ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="p-2 rounded-lg border border-gray-200 text-gray-400 hover:text-red-600 hover:border-red-200 transition" title="Hapus Pesanan">
                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                        </button>
                    </form>
                </div>

                <!-- ITEM PESANAN & CATATAN -->
                <div class="mt-4">
                    <div class="text-xs font-semibold text-gray-700 mb-2">Item Pesanan &amp; Catatan</div>
                    <div id="detailItemsBox" class="rounded-xl bg-[#F8F9F9] p-3.5 space-y-3 border border-gray-100">
                        @foreach ($firstItems as $item)
                            <div class="flex items-start justify-between gap-3 text-xs">
                                <div>
                                    <div class="font-semibold text-gray-800">{{ $item['name'] }}</div>
                                    @if (!empty($item['note']))
                                        <div class="text-[11px] text-gray-400 mt-0.5">{{ $item['note'] }}</div>
                                    @endif
                                </div>
                                <div class="font-semibold text-gray-800 whitespace-nowrap">
                                    Rp {{ number_format((int) $item['price'], 0, ',', '.') }}
                                </div>
                            </div>
                        @endforeach

                        <div class="pt-3 border-t border-gray-200/80 flex items-center justify-between text-xs font-bold">
                            <span class="text-gray-700">Total Pembayaran</span>
                            <span id="detailTotal" class="text-[#0E5A44] text-sm">Rp {{ number_format($firstTotal, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>

                <!-- BUKTI PEMBAYARAN -->
                <div class="mt-4">
                    <div class="flex items-center justify-between text-xs mb-2">
                        <span class="font-semibold text-gray-700">Bukti Pembayaran</span>
                        <span id="detailProofName" class="text-gray-400">{{ $firstProof }}</span>
                    </div>
                    <div class="rounded-xl border border-gray-200/90 p-3.5">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="w-11 h-12 rounded-lg bg-gray-100 border border-gray-200 flex items-center justify-center text-[10px] font-bold text-gray-500 shrink-0">
                                STRUK
                            </div>
                            <div class="text-xs">
                                <div id="detailBankInfo" class="font-semibold text-gray-800">Bank {{ $firstBank }} · **** {{ $firstLast4 }}</div>
                                <div id="detailNominalInfo" class="text-[11px] text-gray-400 mt-0.5">Nominal cocok: Rp {{ number_format($firstTotal, 0, ',', '.') }}</div>
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <button type="button" onclick="setStatusValue('diproses')"
                                    class="px-3.5 py-2 rounded-lg bg-[#0E5A44] hover:bg-[#0B4736] text-white text-xs font-semibold transition">
                                Verifikasi Bayar
                            </button>
                            <button type="button" onclick="setStatusValue('dibatalkan')"
                                    class="px-3.5 py-2 rounded-lg bg-white hover:bg-red-50 border border-gray-200 text-red-600 text-xs font-semibold transition">
                                Tolak
                            </button>
                        </div>
                    </div>
                </div>

                <!-- FORM SIMPAN PERUBAHAN -->
                <form id="updateOrderForm" action="#" method="POST" class="mt-4 space-y-3">
                    @csrf
                    @method('PATCH')
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[11px] font-semibold text-gray-600 mb-1">Tipe Layanan</label>
                            <select id="detailServiceSelect" name="service_type"
                                    class="w-full px-3 py-2 rounded-lg border border-gray-200 bg-white text-xs text-gray-800 focus:outline-none focus:border-[#0E5A44]">
                                <option value="Dine-In · Meja 08" selected>Dine-In (Meja 08)</option>
                                <option value="Pick Up · 10:00 WIB">Pick Up</option>
                                <option value="Delivery · Arca">Delivery</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-gray-600 mb-1">Status Pesanan</label>
                            <select id="detailStatusSelect" name="status"
                                    class="w-full px-3 py-2 rounded-lg border border-gray-200 bg-white text-xs text-gray-800 focus:outline-none focus:border-[#0E5A44]">
                                <option value="perlu_cek">Menunggu Verifikasi</option>
                                <option value="diproses">Diproses</option>
                                <option value="siap_diambil">Siap Diambil</option>
                                <option value="selesai">Selesai</option>
                                <option value="dibatalkan">Dibatalkan</option>
                            </select>
                        </div>
                    </div>

                    <button type="submit"
                            class="w-full py-2.5 rounded-xl bg-[#0E5A44] hover:bg-[#0B4736] text-white text-xs font-semibold flex items-center justify-center gap-2 transition">
                        <i data-lucide="save" class="w-4 h-4"></i>
                        <span>Simpan Perubahan</span>
                    </button>
                </form>
            </div>
        </div>
    </main>

    <script>
        lucide.createIcons();

        let currentFilter = 'all';

        function formatRupiah(num) {
            return 'Rp ' + Number(num || 0).toLocaleString('id-ID');
        }

        function setFilter(filterKey) {
            currentFilter = filterKey;
            document.querySelectorAll('.filter-btn').forEach((btn) => {
                const active = btn.dataset.filter === filterKey;
                btn.className = active
                    ? 'filter-btn px-4 py-2 rounded-full text-xs font-semibold bg-[#0E5A44] text-white transition'
                    : 'filter-btn px-4 py-2 rounded-full text-xs font-medium bg-white text-gray-600 border border-gray-200 hover:bg-gray-50 transition';
            });
            filterOrders();
        }

        function filterOrders() {
            const query = (document.getElementById('searchInput')?.value || '').toLowerCase().trim();
            document.querySelectorAll('.order-row').forEach((row) => {
                const service = row.dataset.service || '';
                const haystack = row.dataset.search || '';
                const matchFilter = currentFilter === 'all' || service.includes(currentFilter);
                const matchSearch = !query || haystack.includes(query);
                row.style.display = (matchFilter && matchSearch) ? '' : 'none';
            });
        }

        function setStatusValue(val) {
            const select = document.getElementById('detailStatusSelect');
            if (select) {
                select.value = val;
            }
        }

        function selectOrder(data) {
            document.getElementById('detailCode').textContent = 'Detail ' + data.code;
            document.getElementById('detailMeta').textContent = `${data.customer} · ${data.phone} · ${data.service}`;
            document.getElementById('detailProofName').textContent = data.proof || 'bukti_transfer.jpg';
            document.getElementById('detailBankInfo').textContent = `Bank ${data.bank} · **** ${data.last4}`;
            document.getElementById('detailNominalInfo').textContent = 'Nominal cocok: ' + formatRupiah(data.total);

            const itemsContainer = document.getElementById('detailItemsBox');
            const itemsHtml = (data.items || []).map((item) => `
                <div class="flex items-start justify-between gap-3 text-xs">
                    <div>
                        <div class="font-semibold text-gray-800">${item.name}</div>
                        ${item.note ? `<div class="text-[11px] text-gray-400 mt-0.5">${item.note}</div>` : ''}
                    </div>
                    <div class="font-semibold text-gray-800 whitespace-nowrap">${formatRupiah(item.price)}</div>
                </div>
            `).join('');

            itemsContainer.innerHTML = `
                ${itemsHtml}
                <div class="pt-3 border-t border-gray-200/80 flex items-center justify-between text-xs font-bold">
                    <span class="text-gray-700">Total Pembayaran</span>
                    <span id="detailTotal" class="text-[#0E5A44] text-sm">${formatRupiah(data.total)}</span>
                </div>
            `;

            const statusSelect = document.getElementById('detailStatusSelect');
            if (statusSelect && [...statusSelect.options].some((o) => o.value === data.status)) {
                statusSelect.value = data.status;
            }

            if (data.id) {
                document.getElementById('updateOrderForm').action = `/orders/${data.id}`;
                document.getElementById('deleteOrderForm').action = `/orders/${data.id}`;
            }
        }
    </script>
</body>
</html>