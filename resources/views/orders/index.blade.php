@extends('layouts.app')

@section('title', 'Pesanan & Bayar')
@section('heading', 'Pesanan & Bayar')
@section('subheading', 'Kelola pesanan masuk, tipe layanan dine-in/pick-up, dan rincian item pesanan.')

@push('styles')
<style>
    .board-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.55fr) minmax(320px, 1fr);
        gap: 20px;
        align-items: start;
    }

    .card {
        background-color: var(--card-bg);
        border: 1px solid #cfd5d2;
        border-radius: 16px;
        padding: 20px 22px;
    }

    .card-top {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 14px;
    }

    .card-title {
        margin: 0;
        font-size: 1.02rem;
        font-weight: 700;
        color: var(--ink);
        line-height: 1.25;
    }

    .card-sub {
        margin: 4px 0 0;
        font-size: 0.74rem;
        color: var(--muted);
        line-height: 1.35;
    }

    .card-count {
        font-size: 0.72rem;
        color: var(--muted);
        white-space: nowrap;
    }

    .filter-bar {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
        margin-bottom: 14px;
    }

    .filter-select {
        padding: 6px 10px;
        border: 1px solid #d5dbd8;
        border-radius: 8px;
        font-size: 0.76rem;
        color: var(--ink);
        background-color: #ffffff;
    }

    .data-wrap {
        border: 1px solid #dfe4e1;
        border-radius: 12px;
        overflow-x: auto;
        background-color: #ffffff;
    }

    .data-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.78rem;
    }

    .data-table th {
        text-align: left;
        padding: 12px 14px;
        font-size: 0.7rem;
        font-weight: 600;
        color: var(--muted);
        border-bottom: 1px solid #e6eae8;
    }

    .data-table td {
        padding: 13px 14px;
        border-bottom: 1px solid #edf0ef;
        color: var(--ink);
        vertical-align: middle;
    }

    .data-table tr:last-child td {
        border-bottom: none;
    }

    .data-table tr.row-picked td {
        background-color: #f3faf6;
    }

    .action-link {
        color: var(--moods-green);
        font-weight: 600;
        font-size: 0.76rem;
        text-decoration: none;
    }

    .action-link:hover {
        text-decoration: underline;
    }

    .pill {
        display: inline-block;
        padding: 3px 10px;
        border-radius: 999px;
        font-size: 0.68rem;
        font-weight: 600;
    }

    .pill-pending { background: #fef3c7; color: #92400e; }
    .pill-processing { background: #e0f2fe; color: #075985; }
    .pill-completed { background: var(--moods-soft); color: var(--moods-soft-text); }
    .pill-cancelled { background: #fee4e2; color: #912018; }

    .trash-btn {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        border: 1px solid #f5c2be;
        background-color: #ffffff;
        color: #c92a2a;
        display: grid;
        place-items: center;
        cursor: pointer;
        flex-shrink: 0;
    }

    .trash-btn:hover {
        background-color: #fff5f5;
    }

    .form-group {
        margin-bottom: 13px;
    }

    .form-group label {
        display: block;
        font-size: 0.76rem;
        font-weight: 600;
        color: var(--ink);
        margin-bottom: 6px;
    }

    .form-input {
        width: 100%;
        padding: 9px 12px;
        border: 1px solid #d5dbd8;
        border-radius: 8px;
        font-size: 0.78rem;
        color: var(--ink);
        background-color: #ffffff;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }

    .form-input::placeholder {
        color: #9aa39f;
    }

    .form-input:focus {
        outline: none;
        border-color: var(--moods-green);
        box-shadow: 0 0 0 3px rgba(20, 77, 61, 0.08);
    }

    .form-note {
        font-size: 0.7rem;
        color: var(--muted);
        margin-top: 5px;
    }

    .item-box {
        border: 1px solid #dfe4e1;
        background-color: #fafcfb;
        border-radius: 12px;
        padding: 13px 14px;
        margin-bottom: 10px;
    }

    .item-box:last-child {
        margin-bottom: 0;
    }

    .form-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-top: 18px;
        padding-top: 15px;
        border-top: 1px solid #e6eae8;
    }

    .empty-state {
        text-align: center;
        padding: 28px 12px;
        color: var(--muted);
        font-size: 0.78rem;
    }

    @media (max-width: 1060px) {
        .board-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')
    @php
        $editingOrder = $selectedOrder ?? null;
        $formAction = $editingOrder ? route('orders.update', $editingOrder) : route('orders.store');
        $defaultItems = $editingOrder
            ? $editingOrder->items->map(function ($i) {
                $unit = $i->quantity > 0 ? round((float) $i->subtotal / $i->quantity) : 15000;
                return [
                    'menu_id' => $i->menu_id,
                    'quantity' => $i->quantity,
                    'unit_price' => $unit,
                    'note' => $i->note,
                ];
            })->toArray()
            : [['menu_id' => '', 'quantity' => 1, 'unit_price' => 15000, 'note' => '']];
        $itemsData = old('items', $defaultItems);
    @endphp

    <div class="board-grid">
        <section class="card">
            <div class="card-top">
                <h2 class="card-title">Daftar Pesanan</h2>
                <span class="card-count">{{ $orders->total() }} pesanan terdaftar</span>
            </div>

            <form method="GET" action="{{ route('orders.index') }}" class="filter-bar">
                @if (request()->filled('search'))
                    <input type="hidden" name="search" value="{{ request('search') }}">
                @endif

                <select name="service_type" class="filter-select">
                    <option value="">Semua Layanan</option>
                    <option value="dine-in" @selected(request('service_type') === 'dine-in')>Dine-in</option>
                    <option value="pick-up" @selected(request('service_type') === 'pick-up')>Pick-up</option>
                </select>

                <select name="status" class="filter-select">
                    <option value="">Semua Status</option>
                    <option value="pending" @selected(request('status') === 'pending')>Pending</option>
                    <option value="processing" @selected(request('status') === 'processing')>Processing</option>
                    <option value="completed" @selected(request('status') === 'completed')>Completed</option>
                    <option value="cancelled" @selected(request('status') === 'cancelled')>Cancelled</option>
                </select>

                <button type="submit" class="btn btn-light btn-sm">Filter</button>
                @if (request()->filled('service_type') || request()->filled('status') || request()->filled('search'))
                    <a href="{{ route('orders.index') }}" class="btn btn-light btn-sm">Reset</a>
                @endif
            </form>

            <div class="data-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Pelanggan</th>
                            <th>Layanan</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($orders as $order)
                            <tr class="{{ $editingOrder && $editingOrder->id === $order->id ? 'row-picked' : '' }}">
                                <td><strong>ORD-{{ str_pad((string) $order->id, 3, '0', STR_PAD_LEFT) }}</strong></td>
                                <td>{{ $order->user->name ?? 'User #' . $order->user_id }}</td>
                                <td>
                                    {{ $order->service_type === 'dine-in' ? 'Dine-in' : 'Pick-up' }}
                                    @if ($order->service_type === 'dine-in' && $order->table_id)
                                        <span class="card-count">· Meja #{{ $order->table_id }}</span>
                                    @endif
                                </td>
                                <td><strong>Rp {{ number_format((float) $order->total_price, 0, ',', '.') }}</strong></td>
                                <td><span class="pill pill-{{ $order->status }}">{{ ucfirst($order->status) }}</span></td>
                                <td>
                                    <a href="{{ route('orders.index', array_merge(request()->query(), ['selected' => $order->id])) }}" class="action-link">
                                        Edit
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="empty-state">
                                    Belum ada pesanan. Gunakan panel di sebelah kanan untuk membuat pesanan baru.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div style="margin-top: 14px;">
                {{ $orders->links() }}
            </div>
        </section>

        <aside class="card">
            <div class="card-top">
                <div>
                    <h2 class="card-title">
                        {{ $editingOrder ? 'Kelola ORD-' . str_pad((string) $editingOrder->id, 3, '0', STR_PAD_LEFT) : 'Buat Pesanan Baru' }}
                    </h2>
                    <p class="card-sub">
                        {{ $editingOrder ? 'Ubah status, layanan, atau item pesanan.' : 'Isi data pelanggan, layanan, dan item.' }}
                    </p>
                </div>

                @if ($editingOrder)
                    <form action="{{ route('orders.destroy', $editingOrder) }}" method="POST" onsubmit="return confirm('Hapus pesanan ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="trash-btn" title="Hapus Pesanan" aria-label="Hapus Pesanan">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                                <polyline points="3 6 5 6 21 6"></polyline>
                                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                            </svg>
                        </button>
                    </form>
                @endif
            </div>

            <form action="{{ $formAction }}" method="POST">
                @csrf
                @if ($editingOrder)
                    @method('PUT')
                @endif

                <div class="form-group">
                    <label for="user_id">Pelanggan</label>
                    <select name="user_id" id="user_id" class="form-input" required>
                        <option value="">-- Pilih Pelanggan --</option>
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}" @selected((string) old('user_id', $editingOrder->user_id ?? '') === (string) $user->id)>
                                {{ $user->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="service_type">Tipe Layanan</label>
                    <select name="service_type" id="service_type" class="form-input" required>
                        <option value="dine-in" @selected(old('service_type', $editingOrder->service_type ?? 'dine-in') === 'dine-in')>Dine-in</option>
                        <option value="pick-up" @selected(old('service_type', $editingOrder->service_type ?? '') === 'pick-up')>Pick-up</option>
                    </select>
                </div>

                <div class="form-group" id="table-field">
                    <label for="table_id">Nomor / ID Meja</label>
                    @if ($tables->isNotEmpty())
                        <select name="table_id" id="table_id" class="form-input">
                            <option value="">-- Pilih Meja --</option>
                            @foreach ($tables as $table)
                                <option value="{{ $table->id }}" @selected((string) old('table_id', $editingOrder->table_id ?? '') === (string) $table->id)>
                                    Meja #{{ $table->id }}
                                </option>
                            @endforeach
                        </select>
                    @else
                        <input type="number" name="table_id" id="table_id" class="form-input"
                               value="{{ old('table_id', $editingOrder->table_id ?? '') }}" placeholder="Contoh: 1">
                    @endif
                    <div class="form-note">Wajib diisi saat layanan Dine-in.</div>
                </div>

                <div class="form-group">
                    <label for="status">Status Pesanan</label>
                    <select name="status" id="status" class="form-input">
                        <option value="pending" @selected(old('status', $editingOrder->status ?? 'pending') === 'pending')>Pending</option>
                        <option value="processing" @selected(old('status', $editingOrder->status ?? '') === 'processing')>Processing</option>
                        <option value="completed" @selected(old('status', $editingOrder->status ?? '') === 'completed')>Completed</option>
                        <option value="cancelled" @selected(old('status', $editingOrder->status ?? '') === 'cancelled')>Cancelled</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Item Pesanan</label>
                    @foreach ($itemsData as $idx => $item)
                        <div class="item-box">
                            <div class="form-group">
                                <label>Menu</label>
                                @if ($menus->isNotEmpty())
                                    <select name="items[{{ $idx }}][menu_id]" class="form-input" required>
                                        <option value="">-- Pilih Menu --</option>
                                        @foreach ($menus as $menu)
                                            <option value="{{ $menu->id }}" @selected((string) ($item['menu_id'] ?? '') === (string) $menu->id)>
                                                {{ $menu->name }} (Rp {{ number_format((float) ($menu->price ?? 0), 0, ',', '.') }})
                                            </option>
                                        @endforeach
                                    </select>
                                @else
                                    <input type="number" name="items[{{ $idx }}][menu_id]" class="form-input"
                                           value="{{ $item['menu_id'] ?? '' }}" placeholder="ID Menu (contoh: 1)" required>
                                @endif
                            </div>

                            <div class="form-group">
                                <label>Jumlah Porsi</label>
                                <input type="number" name="items[{{ $idx }}][quantity]" min="1" class="form-input"
                                       value="{{ $item['quantity'] ?? 1 }}" required>
                            </div>

                            @if ($menus->isEmpty())
                                <div class="form-group">
                                    <label>Harga Satuan Sementara (Rp)</label>
                                    <input type="number" name="items[{{ $idx }}][unit_price]" min="0" class="form-input"
                                           value="{{ $item['unit_price'] ?? 15000 }}">
                                </div>
                            @endif

                            <div class="form-group" style="margin-bottom: 0;">
                                <label>Catatan</label>
                                <input type="text" name="items[{{ $idx }}][note]" class="form-input"
                                       value="{{ $item['note'] ?? '' }}" placeholder="Contoh: less sugar">
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="form-footer">
                    <a href="{{ route('orders.index') }}" class="btn btn-light">Buat Baru</a>
                    <button type="submit" class="btn btn-emerald">
                        <svg viewBox="0 0 24 24"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path><polyline points="17 21 17 13 7 13 7 21"></polyline><polyline points="7 3 7 8 15 8"></polyline></svg>
                        <span>Simpan Data</span>
                    </button>
                </div>
            </form>
        </aside>
    </div>
@endsection

@push('scripts')
<script>
    (function () {
        const serviceSelect = document.getElementById('service_type');
        const tableField = document.getElementById('table-field');
        const tableInput = document.getElementById('table_id');

        function syncTableField() {
            if (!serviceSelect || !tableField) return;
            const isDineIn = serviceSelect.value === 'dine-in';
            tableField.style.display = isDineIn ? 'block' : 'none';
            if (!isDineIn && tableInput) {
                tableInput.value = '';
            }
        }

        if (serviceSelect) {
            serviceSelect.addEventListener('change', syncTableField);
            syncTableField();
        }
    })();
</script>
@endpush