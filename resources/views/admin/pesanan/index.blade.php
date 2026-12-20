<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Pesanan & Pembayaran - Mood Station Admin Cafe</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        sidebar: '#1E2524',
                        topbar: '#1E2524',
                        brand: {
                            DEFAULT: '#0E4F3E',
                            hover: '#0A3B2E',
                            light: '#E6F2EE',
                        },
                        surface: '#ECEFED',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-surface text-slate-800 h-screen flex overflow-hidden">

    <!-- SIDEBAR -->
    <aside class="w-64 bg-sidebar text-slate-300 flex flex-col justify-between shrink-0">
        <div>
            <div class="p-6 flex items-center gap-3">
                <img src="{{ asset('images/mood-station-logo.png') }}"
                     alt="Logo Mood Station"
                     class="w-10 h-10 rounded-full object-cover border-2 border-amber-500/80 shrink-0">
                <div>
                    <h1 class="text-white font-bold text-base leading-tight">Mood Station</h1>
                    <p class="text-xs text-slate-400">Admin Cafe</p>
                </div>
            </div>

            <nav class="px-3 mt-2 space-y-1.5">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-full text-sm font-medium hover:bg-white/5 hover:text-white transition">
                    <i data-lucide="layout-grid" class="w-4 h-4"></i>
                    Dashboard
                </a>
                <a href="{{ route('admin.orders.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-full text-sm font-medium bg-brand text-white shadow-sm">
                    <i data-lucide="receipt" class="w-4 h-4"></i>
                    Pesanan & Bayar
                </a>
                <a href="{{ route('admin.menus.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-full text-sm font-medium hover:bg-white/5 hover:text-white transition">
                    <i data-lucide="utensils" class="w-4 h-4"></i>
                    Menu Cafe
                </a>
                <a href="{{ route('admin.users.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-full text-sm font-medium hover:bg-white/5 hover:text-white transition">
                    <i data-lucide="users" class="w-4 h-4"></i>
                    User & Akun
                </a>
            </nav>
        </div>

        <div class="p-4 border-t border-white/10 flex items-center justify-between gap-2">
            <div class="flex items-center gap-3 overflow-hidden">
                <div class="w-9 h-9 rounded-full bg-white/10 flex items-center justify-center text-slate-300 shrink-0">
                    <i data-lucide="user" class="w-4 h-4"></i>
                </div>
                <div class="overflow-hidden">
                    <p class="text-sm font-semibold text-white truncate">Okta</p>
                    <p class="text-xs text-slate-400 truncate">Admin Moods Station</p>
                </div>
            </div>
            <form method="POST" action="{{ route('auth.logout') }}">
                @csrf
                <button type="submit" title="Logout" class="p-2 rounded-lg text-slate-400 hover:text-white hover:bg-white/10 transition">
                    <i data-lucide="log-out" class="w-4 h-4"></i>
                </button>
            </form>
        </div>
    </aside>

    <!-- MAIN WRAPPER -->
    <div class="flex-1 flex flex-col min-w-0 overflow-hidden">

        <!-- TOPBAR -->
        <header class="bg-topbar text-white px-8 py-5 flex items-center justify-between gap-4 shrink-0">
            <div>
                <h2 class="text-xl font-bold tracking-tight">Pesanan & Pembayaran</h2>
                <p class="text-xs text-slate-400 mt-0.5">Pantau pesanan masuk, verifikasi bukti transfer, dan kelola status layanan.</p>
            </div>

            <div class="relative w-72">
                <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-4 top-1/2 -translate-y-1/2"></i>
                <input id="searchInput" type="text" placeholder="Cari pesanan atau menu..."
                    class="w-full bg-white text-slate-800 placeholder-slate-400 text-xs rounded-full pl-10 pr-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-brand">
            </div>
        </header>

        <!-- KONTEN UTAMA -->
        <main class="flex-1 overflow-y-auto p-6 lg:p-8 space-y-5">

            <!-- 3 KPI CARDS -->
            <section class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm">
                    <div class="flex items-start justify-between">
                        <span class="text-xs font-semibold text-slate-600">Pesanan Hari Ini</span>
                        <span class="text-brand"><i data-lucide="shopping-bag" class="w-4 h-4"></i></span>
                    </div>
                    <div class="text-3xl font-bold text-slate-900 mt-2">{{ $totalHariIni ?? 0 }}</div>
                    <p class="text-[11px] text-slate-500 mt-2">Dine-In, Pick Up & Delivery</p>
                </div>

                <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm">
                    <div class="flex items-start justify-between">
                        <span class="text-xs font-semibold text-slate-600">Perlu Verifikasi Bayar</span>
                        <span class="text-amber-600"><i data-lucide="clipboard-check" class="w-4 h-4"></i></span>
                    </div>
                    <div class="text-3xl font-bold text-slate-900 mt-2">{{ $perluVerifikasi ?? 0 }}</div>
                    <p class="text-[11px] text-slate-500 mt-2">Bukti transfer menunggu cek</p>
                </div>

                <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm">
                    <div class="flex items-start justify-between">
                        <span class="text-xs font-semibold text-slate-600">Total Pendapatan</span>
                        <span class="text-emerald-700"><i data-lucide="banknote" class="w-4 h-4"></i></span>
                    </div>
                    <div class="text-3xl font-bold text-slate-900 mt-2">Rp {{ number_format((int) ($totalPendapatan ?? 0), 0, ',', '.') }}</div>
                    <p class="text-[11px] text-slate-500 mt-2">Dari transaksi terverifikasi</p>
                </div>
            </section>

            <!-- FILTER & TAMBAH PESANAN -->
            <section class="flex flex-wrap items-center justify-between gap-3">
                <div class="flex flex-wrap items-center gap-2" id="filterTabs">
                    <button data-filter="Semua" class="filter-btn px-4 py-1.5 rounded-full text-xs font-semibold bg-brand text-white transition">
                        Semua ({{ count($orders ?? []) }})
                    </button>
                    <button data-filter="Dine-In" class="filter-btn px-4 py-1.5 rounded-full text-xs font-semibold bg-white text-slate-600 border border-slate-200 hover:bg-slate-50 transition">
                        Dine-In
                    </button>
                    <button data-filter="Pick Up" class="filter-btn px-4 py-1.5 rounded-full text-xs font-semibold bg-white text-slate-600 border border-slate-200 hover:bg-slate-50 transition">
                        Pick Up
                    </button>
                    <button data-filter="Delivery" class="filter-btn px-4 py-1.5 rounded-full text-xs font-semibold bg-white text-slate-600 border border-slate-200 hover:bg-slate-50 transition">
                        Delivery
                    </button>
                </div>

                <a href="{{ route('admin.menus.index') }}" class="inline-flex items-center gap-2 bg-brand hover:bg-brand-hover text-white text-xs font-semibold px-4 py-2 rounded-lg shadow-sm transition">
                    <i data-lucide="plus" class="w-4 h-4"></i>
                    Tambah Pesanan
                </a>
            </section>

            <!-- GRID TABEL + DETAIL -->
            <section class="grid grid-cols-1 xl:grid-cols-12 gap-5 items-start">
                <div class="xl:col-span-7 bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="border-b border-slate-100 text-[11px] font-semibold text-slate-500">
                                    <th class="py-3.5 px-5">Pesanan</th>
                                    <th class="py-3.5 px-4">Pelanggan & Layanan</th>
                                    <th class="py-3.5 px-4 text-right">Total</th>
                                    <th class="py-3.5 px-4 text-center">Status</th>
                                    <th class="py-3.5 px-5 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="orderTableBody" class="divide-y divide-slate-100 text-xs"></tbody>
                        </table>
                    </div>
                </div>

                <aside id="detailPanel" class="xl:col-span-5 bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 space-y-5">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <h3 id="detailOrderId" class="text-base font-bold text-slate-900">Detail Pesanan</h3>
                            <p id="detailCustomerMeta" class="text-[11px] text-slate-500 mt-0.5">Pilih pesanan di tabel</p>
                        </div>
                        <button type="button" onclick="hapusPesanan()" title="Hapus Pesanan" class="p-2 rounded-lg border border-slate-200 text-rose-500 hover:bg-rose-50 transition">
                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                        </button>
                    </div>

                    <div>
                        <p class="text-[11px] font-semibold text-slate-600 mb-2">Item Pesanan & Catatan</p>
                        <div class="bg-slate-50/80 rounded-xl p-4 border border-slate-100 space-y-3">
                            <div id="detailItems" class="space-y-2.5 text-xs"></div>
                            <div class="pt-3 border-t border-slate-200 flex items-center justify-between">
                                <span class="text-xs font-bold text-slate-800">Total Pembayaran</span>
                                <span id="detailTotal" class="text-sm font-bold text-brand">Rp 0</span>
                            </div>
                        </div>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <p class="text-[11px] font-semibold text-slate-600">Bukti Pembayaran</p>
                            <span id="detailProofFile" class="text-[10px] text-slate-400">bukti_transfer.jpg</span>
                        </div>
                        <div class="bg-slate-50 rounded-xl p-3 border border-slate-200/80 flex items-center gap-3">
                            <img id="detailProofImg" src="https://via.placeholder.com/80x100/e2e8f0/475569?text=Struk"
                                 alt="Bukti Transfer"
                                 class="w-12 h-14 object-cover rounded-lg border border-slate-200 shrink-0">
                            <div class="flex-1 min-w-0">
                                <p id="detailBank" class="text-xs font-bold text-slate-800">-</p>
                                <p id="detailMatchAmount" class="text-[11px] text-slate-500 mt-0.5">-</p>
                                <div class="flex items-center gap-2 mt-2">
                                    <button type="button" onclick="updateStatus('Diproses')" class="bg-brand hover:bg-brand-hover text-white text-[11px] font-semibold px-3 py-1.5 rounded-md transition">
                                        Verifikasi Bayar
                                    </button>
                                    <button type="button" onclick="updateStatus('Dibatalkan')" class="bg-white hover:bg-rose-50 text-rose-600 border border-slate-200 text-[11px] font-semibold px-3 py-1.5 rounded-md transition">
                                        Tolak
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3 pt-1">
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-600 mb-1.5">Tipe Layanan</label>
                            <select id="detailServiceSelect" class="w-full text-xs border border-slate-200 rounded-lg px-3 py-2 bg-white focus:outline-none focus:ring-2 focus:ring-brand">
                                <option value="Dine-In">Dine-In</option>
                                <option value="Pick Up">Pick Up</option>
                                <option value="Delivery">Delivery</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-600 mb-1.5">Status Pesanan</label>
                            <select id="detailStatusSelect" class="w-full text-xs border border-slate-200 rounded-lg px-3 py-2 bg-white focus:outline-none focus:ring-2 focus:ring-brand">
                                <option value="Perlu Cek">Menunggu Verifikasi</option>
                                <option value="Diproses">Diproses</option>
                                <option value="Siap Diambil">Siap Diambil</option>
                                <option value="Selesai">Selesai</option>
                                <option value="Dibatalkan">Dibatalkan</option>
                            </select>
                        </div>
                    </div>

                    <div class="flex justify-end pt-1">
                        <button type="button" onclick="simpanPerubahan()" class="inline-flex items-center gap-2 bg-brand hover:bg-brand-hover text-white text-xs font-semibold px-5 py-2.5 rounded-lg shadow-sm transition">
                            <i data-lucide="save" class="w-4 h-4"></i>
                            Simpan Perubahan
                        </button>
                    </div>
                </aside>
            </section>
        </main>
    </div>

    <script>
        lucide.createIcons();

        let orders = @json($orders ?? []);
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

        const statusBadge = {
            'Perlu Cek': 'bg-amber-100 text-amber-800',
            'Diproses': 'bg-sky-100 text-sky-800',
            'Siap Diambil': 'bg-emerald-100 text-emerald-800',
            'Selesai': 'bg-green-100 text-green-800',
            'Dibatalkan': 'bg-rose-100 text-rose-700',
        };

        let activeFilter = 'Semua';
        let selectedOrderId = orders[0]?.id ?? null;

        const formatRp = (num) => 'Rp ' + Number(num || 0).toLocaleString('id-ID');

        function renderTable() {
            const keyword = document.getElementById('searchInput').value.toLowerCase();
            const tbody = document.getElementById('orderTableBody');

            const filtered = orders.filter(o => {
                const matchFilter = activeFilter === 'Semua' || o.type === activeFilter;
                const matchSearch = (o.id || '').toLowerCase().includes(keyword) ||
                                    (o.customer || '').toLowerCase().includes(keyword);
                return matchFilter && matchSearch;
            });

            if (!filtered.length) {
                tbody.innerHTML = `<tr><td colspan="5" class="py-8 text-center text-slate-400">Belum ada data pesanan.</td></tr>`;
                return;
            }

            tbody.innerHTML = filtered.map(o => `
                <tr onclick="selectOrder('${o.id}')" class="cursor-pointer transition ${o.id === selectedOrderId ? 'bg-brand-light/40' : 'hover:bg-slate-50'}">
                    <td class="py-3.5 px-5">
                        <div class="font-bold text-slate-800">#${o.id}</div>
                        <div class="text-[11px] text-slate-400">${o.time}</div>
                    </td>
                    <td class="py-3.5 px-4">
                        <div class="font-bold text-slate-800">${o.customer}</div>
                        <div class="text-[11px] text-slate-400">${o.type} · ${o.serviceDetail}</div>
                    </td>
                    <td class="py-3.5 px-4 text-right">
                        <div class="font-bold text-slate-800">${formatRp(o.total)}</div>
                        <div class="text-[11px] text-slate-400">${o.bank}</div>
                    </td>
                    <td class="py-3.5 px-4 text-center">
                        <span class="inline-block px-2.5 py-1 rounded-full text-[10px] font-semibold ${statusBadge[o.status] || 'bg-slate-100 text-slate-700'}">
                            ${o.status}
                        </span>
                    </td>
                    <td class="py-3.5 px-5 text-right">
                        <span class="text-xs font-semibold text-brand">${o.actionLabel}</span>
                    </td>
                </tr>
            `).join('');
        }

        function selectOrder(id) {
            selectedOrderId = id;
            const o = orders.find(x => x.id === id);
            if (!o) {
                renderTable();
                return;
            }

            document.getElementById('detailOrderId').textContent = `Detail #${o.id}`;
            document.getElementById('detailCustomerMeta').textContent = `${o.customer} · ${o.phone} · ${o.serviceDetail}`;
            document.getElementById('detailTotal').textContent = formatRp(o.total);
            document.getElementById('detailProofFile').textContent = o.proofFile || 'bukti_transfer.jpg';
            document.getElementById('detailBank').textContent = o.bankAccount;
            document.getElementById('detailMatchAmount').textContent = `Nominal cocok: ${formatRp(o.total)}`;
            document.getElementById('detailServiceSelect').value = o.type;
            document.getElementById('detailStatusSelect').value = o.status;

            if (o.proofUrl) {
                document.getElementById('detailProofImg').src = o.proofUrl;
            }

            document.getElementById('detailItems').innerHTML = (o.items || []).map(item => `
                <div class="flex items-start justify-between gap-2">
                    <div>
                        <p class="font-bold text-slate-800">${item.name}</p>
                        ${item.note ? `<p class="text-[11px] text-slate-400 mt-0.5">${item.note}</p>` : ''}
                    </div>
                    <span class="font-semibold text-slate-700 shrink-0">${formatRp(item.price)}</span>
                </div>
            `).join('') || '<p class="text-slate-400">Tidak ada rincian item.</p>';

            renderTable();
        }

        async function patchOrder(order, payload) {
            const res = await fetch(`/admin/pesanan/${order.db_id}/status`, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
                body: JSON.stringify(payload),
            });

            if (!res.ok) {
                alert('Gagal menyimpan perubahan.');
                return false;
            }
            return true;
        }

        async function updateStatus(status) {
            const o = orders.find(x => x.id === selectedOrderId);
            if (!o) return;
            if (await patchOrder(o, { status })) {
                o.status = status;
                o.actionLabel = status === 'Perlu Cek' ? 'Periksa' : 'Kelola';
                selectOrder(o.id);
                alert(`Status #${o.id} diubah menjadi ${status}.`);
            }
        }

        async function simpanPerubahan() {
            const o = orders.find(x => x.id === selectedOrderId);
            if (!o) return;
            const service_type = document.getElementById('detailServiceSelect').value;
            const status = document.getElementById('detailStatusSelect').value;

            if (await patchOrder(o, { service_type, status })) {
                o.type = service_type;
                o.status = status;
                o.actionLabel = status === 'Perlu Cek' ? 'Periksa' : 'Kelola';
                selectOrder(o.id);
                alert(`Perubahan #${o.id} tersimpan.`);
            }
        }

        async function hapusPesanan() {
            const o = orders.find(x => x.id === selectedOrderId);
            if (!o || !confirm(`Hapus pesanan #${o.id}?`)) return;

            const res = await fetch(`/admin/pesanan/${o.db_id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
            });

            if (!res.ok) {
                alert('Gagal menghapus pesanan.');
                return;
            }

            orders = orders.filter(x => x.id !== o.id);
            selectedOrderId = orders[0]?.id ?? null;
            selectOrder(selectedOrderId);
            alert('Pesanan dihapus.');
        }

        document.querySelectorAll('.filter-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                activeFilter = btn.dataset.filter;
                document.querySelectorAll('.filter-btn').forEach(b => {
                    b.className = 'filter-btn px-4 py-1.5 rounded-full text-xs font-semibold bg-white text-slate-600 border border-slate-200 hover:bg-slate-50 transition';
                });
                btn.className = 'filter-btn px-4 py-1.5 rounded-full text-xs font-semibold bg-brand text-white transition';
                renderTable();
            });
        });

        document.getElementById('searchInput').addEventListener('input', renderTable);

        selectOrder(selectedOrderId);
    </script>
</body>
</html>