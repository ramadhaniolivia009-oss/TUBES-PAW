<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pesanan — Moods Station</title>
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
        $hasLogo = file_exists(public_path('logo.png'));
    @endphp

    <!-- SIDEBAR -->
    <aside class="w-[250px] bg-[#16201B] text-white flex flex-col justify-between fixed inset-y-0 left-0 z-20">
        <div>
            <div class="p-6 flex items-center gap-3 border-b border-white/10">
                @if ($hasLogo)
                    <img
                        src="{{ asset('logo.png') }}"
                        alt="Logo Mood Station"
                        class="w-10 h-10 rounded-full object-cover shrink-0 border border-white/15 bg-white"
                    >
                @else
                    <div class="w-10 h-10 rounded-full bg-[#D9821B] flex items-center justify-center font-bold text-lg text-[#16201B] shrink-0">
                        M
                    </div>
                @endif
                <div>
                    <h1 class="font-bold text-base leading-tight">Mood Station</h1>
                    <p class="text-xs text-gray-400">Admin Cafe</p>
                </div>
            </div>

            <nav class="p-4 space-y-1.5 mt-2">
                <a href="{{ url('/admin/dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-full text-sm font-medium text-gray-300 hover:bg-white/5 hover:text-white transition">
                    <i data-lucide="layout-grid" class="w-4 h-4"></i>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('orders.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-full text-sm font-semibold bg-[#0E5A44] text-white shadow-sm">
                    <i data-lucide="receipt" class="w-4 h-4"></i>
                    <span>Daftar Pesanan</span>
                </a>
                <a href="{{ \Illuminate\Support\Facades\Route::has('admin.menu.index') ? route('admin.menu.index') : url('/admin/menu') }}" class="flex items-center gap-3 px-4 py-3 rounded-full text-sm font-medium text-gray-300 hover:bg-white/5 hover:text-white transition">
                    <i data-lucide="utensils" class="w-4 h-4"></i>
                    <span>Menu Cafe</span>
                </a>
                <a href="{{ route('kitchen.orders.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-full text-sm font-medium text-gray-300 hover:bg-white/5 hover:text-white transition">
                    <i data-lucide="chef-hat" class="w-4 h-4"></i>
                    <span>Panel Dapur</span>
                </a>
            </nav>
        </div>

        <div class="p-4 border-t border-white/10">
            <div class="flex items-center gap-3 px-2 py-2">
                <div class="w-9 h-9 rounded-full bg-white/10 flex items-center justify-center text-xs font-semibold text-gray-200 shrink-0">
                    OK
                </div>
                <div class="overflow-hidden">
                    <p class="text-sm font-semibold truncate">Okta</p>
                    <p class="text-[11px] text-gray-400 truncate">Admin Moods Station</p>
                </div>
            </div>
        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="flex-1 ml-[250px] p-8">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-7">
            <div>
                <h2 class="text-2xl font-bold text-[#111827]">Daftar Pesanan</h2>
                <p class="text-sm text-gray-500 mt-1">Pantau ID transaksi, tanggal, jam, dan status pemesanan.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2.5">
                <a href="{{ route('kitchen.orders.index') }}" class="px-4 py-2 rounded-lg bg-white border border-gray-300 text-xs font-semibold text-gray-700 hover:bg-gray-50 transition">
                    Panel Dapur / Admin
                </a>
                <a href="{{ route('orders.create') }}" class="px-4 py-2 rounded-lg bg-[#0E5A44] hover:bg-[#0B4736] text-xs font-semibold text-white transition">
                    + Checkout Baru
                </a>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-gray-200/80 shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-gray-100 text-[11px] font-bold text-gray-500 uppercase tracking-wider">
                            <th class="py-4 pl-6 pr-3">ID Transaksi</th>
                            <th class="py-4 px-3">Tanggal &amp; Jam</th>
                            <th class="py-4 px-3">Pelanggan</th>
                            <th class="py-4 px-3">Tipe Layanan</th>
                            <th class="py-4 px-3">Total</th>
                            <th class="py-4 px-3">Status</th>
                            <th class="py-4 pl-3 pr-6 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-sm">
                        @forelse ($orders as $order)
                            <tr class="hover:bg-gray-50/70 transition">
                                <td class="py-3.5 pl-6 pr-3 font-bold text-gray-800 text-[13px]">{{ $order->order_code }}</td>
                                <td class="py-3.5 px-3 text-xs text-gray-600">{{ optional($order->ordered_at ?? $order->created_at)->format('d/m/Y H:i') }}</td>
                                <td class="py-3.5 px-3 text-xs text-gray-700">{{ $order->customer_name }}</td>
                                <td class="py-3.5 px-3 text-xs text-gray-600">{{ strtoupper(str_replace('_', ' ', $order->service_type)) }}</td>
                                <td class="py-3.5 px-3 text-xs font-semibold text-gray-800 whitespace-nowrap">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                                <td class="py-3.5 px-3 text-xs font-semibold text-gray-700">{{ strtoupper(str_replace('_', ' ', $order->status)) }}</td>
                                <td class="py-3.5 pl-3 pr-6 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('orders.show', $order) }}" class="px-3 py-1.5 rounded-lg border border-gray-300 text-xs font-semibold text-gray-700 hover:bg-gray-50 transition">
                                            Detail &amp; Status
                                        </a>
                                        <form action="{{ route('orders.destroy', $order) }}" method="POST" onsubmit="return confirm('Batalkan / hapus pesanan ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-red-50 border border-red-200 text-xs font-semibold text-red-600 hover:bg-red-100 transition">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-8 text-center text-xs text-gray-400">
                                    Belum ada pesanan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if (method_exists($orders, 'links'))
                <div class="px-6 py-4 border-t border-gray-100">
                    {{ $orders->links() }}
                </div>
            @endif
        </div>
    </main>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>