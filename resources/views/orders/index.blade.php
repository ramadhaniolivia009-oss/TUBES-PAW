@extends('layouts.app')

@section('title', 'Pesanan & Bayar')
@section('heading', 'Pesanan & Bayar')
@section('subheading', 'Kelola pesanan masuk, tipe layanan dine-in/pick-up, dan rincian item pesanan.')

@push('styles')
<style>
    .board-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.56fr) minmax(320px, 1fr);
        gap: 22px;
        align-items: start;
    }

    .panel-card {
        background-color: #ffffff;
        border: 1px solid #d5dbd8;
        border-radius: 18px;
        padding: 22px 24px;
    }

    .panel-top {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 14px;
    }

    .panel-title {
        margin: 0;
        font-size: 1.05rem;
        font-weight: 700;
        color: #171c1a;
        letter-spacing: -0.01em;
        line-height: 1.25;
    }

    .panel-sub {
        margin: 4px 0 0;
        font-size: 0.76rem;
        color: #6c7571;
        line-height: 1.35;
    }

    .panel-meta {
        font-size: 0.74rem;
        color: #6c7571;
        white-space: nowrap;
    }

    .filter-strip {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
        margin-bottom: 14px;
    }

    .filter-control {
        padding: 7px 11px;
        border: 1px solid #d5dbd8;
        border-radius: 8px;
        font-size: 0.76rem;
        color: #171c1a;
        background-color: #ffffff;
    }

    .table-frame {
        border: 1px solid #d5dbd8;
        border-radius: 14px;
        overflow-x: auto;
        background-color: #ffffff;
    }

    .orders-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.8rem;
    }

    .orders-table th {
        text-align: left;
        padding: 13px 16px;
        font-size: 0.74rem;
        font-weight: 600;
        color: #5f6864;
        border-bottom: 1px solid #e4e8e6;
        white-space: nowrap;
    }

    .orders-table td {
        padding: 14px 16px;
        border-bottom: 1px solid #ecefed;
        color: #171c1a;
        vertical-align: middle;
    }

    .orders-table tbody tr:last-child td {
        border-bottom: none;
    }

    .orders-table tbody tr.row-picked td {
        background-color: #f2faf6;
    }

    .cell-code {
        font-size: 0.74rem;
        color: #4f5854;
        font-weight: 500;
        white-space: nowrap;
    }

    .cell-main {
        font-weight: 700;
        color: #171c1a;
    }

    .cell-sub {
        color: #6c7571;
        font-size: 0.74rem;
    }

    .edit-link {
        color: #144d3d;
        font-weight: 700;
        font-size: 0.78rem;
        text-decoration: none;
    }

    .edit-link:hover {
        text-decoration: underline;
    }

    .status-badge {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 999px;
        font-size: 0.72rem;
        font-weight: 600;
        white-space: nowrap;
    }

    .badge-pending { background: #fef3c7; color: #92400e; }
    .badge-processing { background: #e0f2fe; color: #075985; }
    .badge-completed { background: #dff2e8; color: #156642; }
    .badge-cancelled { background: #fee4e2; color: #912018; }

    .form-divider-top {
        padding-bottom: 16px;
        margin-bottom: 18px;
        border-bottom: 1px solid #e2e6e4;
    }

    .delete-box-btn {
        width: 34px;
        height: 34px;
        border-radius: 6px;
        border: 1px solid #d5dbd8;
        background-color: #ffffff;
        color: #c92a2a;
        display: grid;
        place-items: center;
        cursor: pointer;
        flex-shrink: 0;
    }

    .delete-box-btn:hover {
        background-color: #fff5f5;
        border-color: #f3b4b0;
    }

    .input-group {
        margin-bottom: 15px;
    }

    .input-label {
        display: block;
        font-size: 0.8rem;
        font-weight: 700;
        color: #171c1a;
        margin-bottom: 7px;
    }

    .input-field {
        width: 100%;
        padding: 10px 13px;
        border: 1px solid #cfd5d2;
        border-radius: 6px;
        font-size: 0.84rem;
        color: #171c1a;
        background-color: #ffffff;
    }

    select.input-field {
        appearance: none;
        -webkit-appearance: none;
        padding-right: 34px;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%234f5854' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 12px center;
    }

    .input-field::placeholder {
        color: #9ba39f;
    }

    .input-field:focus {
        outline: none;
        border-color: #144d3d;
    }

    .input-hint {
        margin-top: 6px;
        font-size: 0.74rem;
        color: #6c7571;
        line-height: 1.35;
    }

    .item-card-box {
        border: 1px solid #dfe4e1;
        background-color: #fafcfb;
        border-radius: 10px;
        padding: 13px 14px;
        margin-bottom: 10px;
    }

    .item-card-box:last-child {
        margin-bottom: 0;
    }

    .form-footer-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-top: 20px;
        padding-top: 16px;
        border-top: 1px solid #e2e6e4;
    }

    .btn-new-outline {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 9px 16px;
        border-radius: 6px;
        border: 1px solid #cfd5d2;
        background-color: #ffffff;
        color: #171c1a;
        font-size: 0.8rem;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
    }

    .btn-new-outline:hover {
        background-color: #f6f8f7;
    }

    .btn-submit-emerald {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 9px 18px;
        border-radius: 6px;
        border: 1px solid #144d3d;
        background-color: #144d3d;
        color: #ffffff;
        font-size: 0.8rem;
        font-weight: 700;
        cursor: pointer;
    }

    .btn-submit-emerald:hover {
        background-color: #0f3d30;
    }

    .empty-row-text {
        text-align: center;
        padding: 28px 14px;
        color: #6c7571;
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
        <section class="panel-card">
            <div class="panel-top">
                <h2 class="panel-title">Daftar Pesanan</h2>
                <span class="panel-meta">{{ $orders->total() }} pesanan terdaftar</span>
            </div>

            <form method="GET" action="{{ route('orders.index') }}" class="filter-strip">
                @if (request()->filled('search'))
                    <input type="hidden" name="search" value="{{ request('search') }}">
                @endif

                <select name="service_type" class="filter-control">
                    <option value="">Semua Layanan</option>
                    <option value="dine-in" @selected(request('service_type') === 'dine-in')>Dine-in</option>
                    <option value="pick-up" @selected(request('service_type') === 'pick-up')>Pick-up</option>
                </select>

                <select name="status" class="filter-control">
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

            <div class="table-frame">
                <table class="orders-table">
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
                        @if ($orders->isNotEmpty())
                            @foreach ($orders as $order)
                                <tr class="{{ $editingOrder && $editingOrder->id === $order->id ? 'row-picked' : '' }}">
                                    <td class="cell-code">ORD-{{ str_pad((string) $order->id, 3, '0', STR_PAD_LEFT) }}</td>
                                    <td class="cell-main">{{ $order->user->name ?? 'User #' . $order->user_id }}</td>
                                    <td>
                                        {{ $order->service_type === 'dine-in' ? 'Dine-in' : 'Pick-up' }}
                                        @if ($order->service_type === 'dine-in' && $order->table_id)
                                            <span class="cell-sub">· Meja #{{ $order->table_id }}</span>
                                        @endif
                                    </td>
                                    <td><strong>Rp {{ number_format((float) $order->total_price, 0, ',', '.') }}</strong></td>
                                    <td><span class="status-badge badge-{{ $order->status }}">{{ ucfirst($order->status) }}</span></td>
                                    <td>
                                        <a href="{{ route('orders.index', array_merge(request()->query(), ['selected' => $order->id])) }}" class="edit-link">
                                            Edit
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="6" class="empty-row-text">
                                    Belum ada pesanan. Gunakan form di sebelah kanan untuk membuat pesanan baru.
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>

            <div style="margin-top: 14px;">
                {{ $orders->links() }}
            </div>
        </section>

        <aside class="panel-card">
            <div class="panel-top form-divider-top">
                <div>
                    <h2 class="panel-title">
                        {{ $editingOrder ? 'Kelola ORD-' . str_pad((string) $editingOrder->id, 3, '0', STR_PAD_LEFT) : 'Buat Pesanan Baru' }}
                    </h2>
                    <p class="panel-sub">
                        {{ $editingOrder ? 'Ubah status, layanan, atau item pesanan.' : 'Isi data pelanggan, layanan, dan item.' }}
                    </p>
                </div>

                @if ($editingOrder)
                    <form action="{{ route('orders.destroy', $editingOrder) }}" method="POST" onsubmit="return confirm('Hapus pesanan ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="delete-box-btn" title="Hapus Pesanan" aria-label="Hapus Pesanan">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                                <polyline points="3 6 5 6 21 6"></polyline>
                                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                <line x1="10" y1="11" x2="10" y2="17"></line>
                                <line x1="14" y1="11" x2="14" y2="17"></line>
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

                <div class="input-group">
                    <label for="user_id" class="input-label">Pelanggan</label>
                    <select name="user_id" id="user_id" class="input-field" required>
                        <option value="">-- Pilih Pelanggan --</option>
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}" @selected((string) old('user_id', $editingOrder->user_id ?? '') === (string) $user->id)>
                                {{ $user->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="input-group">
                    <label for="service_type" class="input-label">Tipe Layanan</label>
                    <select name="service_type" id="service_type" class="input-field" required>
                        <option value="dine-in" @selected(old('service_type', $editingOrder->service_type ?? 'dine-in') === 'dine-in')>Dine-in</option>
                        <option value="pick-up" @selected(old('service_type', $editingOrder->service_type ?? '') === 'pick-up')>Pick-up</option>
                    </select>
                </div>

                <div class="input-group" id="table-field">
                    <label for="table_id" class="input-label">Nomor / ID Meja</label>
                    @if ($tables->isNotEmpty())
                        <select name="table_id" id="table_id" class="input-field">
                            <option value="">-- Pilih Meja --</option>
                            @foreach ($tables as $table)
                                <option value="{{ $table->id }}" @selected((string) old('table_id', $editingOrder->table_id ?? '') === (string) $table->id)>
                                    Meja #{{ $table->id }}
                                </option>
                            @endforeach
                        </select>
                    @else
                        <input type="number" name="table_id" id="table_id" class="input-field"
                               value="{{ old('table_id', $editingOrder->table_id ?? '') }}" placeholder="Contoh: 1">
                    @endif
                    <div class="input-hint">Wajib diisi saat layanan Dine-in.</div>
                </div>

                <div class="input-group">
                    <label for="status" class="input-label">Status Pesanan</label>
                    <select name="status" id="status" class="input-field">
                        <option value="pending" @selected(old('status', $editingOrder->status ?? 'pending') === 'pending')>Pending</option>
                        <option value="processing" @selected(old('status', $editingOrder->status ?? '') === 'processing')>Processing</option>
                        <option value="completed" @selected(old('status', $editingOrder->status ?? '') === 'completed')>Completed</option>
                        <option value="cancelled" @selected(old('status', $editingOrder->status ?? '') === 'cancelled')>Cancelled</option>
                    </select>
                </div>

                <div class="input-group">
                    <label class="input-label">Item Pesanan</label>
                    @foreach ($itemsData as $idx => $item)
                        <div class="item-card-box">
                            <div class="input-group">
                                <label class="input-label">Menu</label>
                                @if ($menus->isNotEmpty())
                                    <select name="items[{{ $idx }}][menu_id]" class="input-field" required>
                                        <option value="">-- Pilih Menu --</option>
                                        @foreach ($menus as $menu)
                                            <option value="{{ $menu->id }}" @selected((string) ($item['menu_id'] ?? '') === (string) $menu->id)>
                                                {{ $menu->name }} (Rp {{ number_format((float) ($menu->price ?? 0), 0, ',', '.') }})
                                            </option>
                                        @endforeach
                                    </select>
                                @else
                                    <input type="number" name="items[{{ $idx }}][menu_id]" class="input-field"
                                           value="{{ $item['menu_id'] ?? '' }}" placeholder="ID Menu (contoh: 1)" required>
                                @endif
                            </div>

                            <div class="input-group">
                                <label class="input-label">Jumlah Porsi</label>
                                <input type="number" name="items[{{ $idx }}][quantity]" min="1" class="input-field"
                                       value="{{ $item['quantity'] ?? 1 }}" required>
                            </div>

                            @if ($menus->isEmpty())
                                <div class="input-group">
                                    <label class="input-label">Harga Satuan Sementara (Rp)</label>
                                    <input type="number" name="items[{{ $idx }}][unit_price]" min="0" class="input-field"
                                           value="{{ $item['unit_price'] ?? 15000 }}">
                                </div>
                            @endif

                            <div class="input-group" style="margin-bottom: 0;">
                                <label class="input-label">Catatan</label>
                                <input type="text" name="items[{{ $idx }}][note]" class="input-field"
                                       value="{{ $item['note'] ?? '' }}" placeholder="Contoh: less sugar">
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="form-footer-bar">
                    <a href="{{ route('orders.index') }}" class="btn-new-outline">Buat Baru</a>
                    <button type="submit" class="btn-submit-emerald">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path>
                            <polyline points="17 21 17 13 7 13 7 21"></polyline>
                            <polyline points="7 3 7 8 15 8"></polyline>
                        </svg>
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