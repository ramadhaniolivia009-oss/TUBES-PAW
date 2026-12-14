@extends('layouts.app')

@section('title', 'Pesanan & Bayar')
@section('heading', 'Pesanan & Bayar')
@section('subheading', 'Kelola pesanan masuk, tipe layanan dine-in/pick-up, dan rincian item pesanan.')

@push('styles')
<style>
    .orders-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.65fr) minmax(300px, 1fr);
        gap: 20px;
        align-items: start;
    }

    .panel {
        background-color: var(--surface);
        border: 1px solid var(--border-color);
        border-radius: 14px;
        padding: 20px;
    }

    .panel-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 14px;
    }

    .panel-title {
        margin: 0;
        font-size: 1.05rem;
        font-weight: 700;
    }

    .panel-meta {
        font-size: 0.8rem;
        color: var(--text-muted);
    }

    .filter-row {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        margin-bottom: 14px;
    }

    .input-sm {
        padding: 7px 10px;
        border: 1px solid var(--border-color);
        border-radius: 8px;
        font-size: 0.84rem;
        background-color: #ffffff;
        color: var(--text-main);
    }

    .table-wrap {
        overflow-x: auto;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.86rem;
    }

    th, td {
        padding: 10px 10px;
        text-align: left;
        border-bottom: 1px solid var(--border-color);
        vertical-align: middle;
    }

    th {
        font-size: 0.76rem;
        color: var(--text-muted);
        font-weight: 600;
        background-color: #f8faf9;
    }

    tr.is-selected {
        background-color: var(--moods-green-soft);
    }

    .badge {
        display: inline-block;
        padding: 3px 9px;
        border-radius: 999px;
        font-size: 0.74rem;
        font-weight: 600;
    }

    .badge-pending { background: #fef3c7; color: #92400e; }
    .badge-processing { background: #e0f2fe; color: #075985; }
    .badge-completed { background: var(--moods-green-soft); color: var(--moods-green); }
    .badge-cancelled { background: #fee4e2; color: #912018; }

    .field {
        margin-bottom: 12px;
    }

    .field label {
        display: block;
        font-size: 0.8rem;
        font-weight: 600;
        margin-bottom: 5px;
    }

    .field-control {
        width: 100%;
        padding: 8px 11px;
        border: 1px solid var(--border-color);
        border-radius: 8px;
        font-size: 0.86rem;
        background-color: #ffffff;
        color: var(--text-main);
    }

    .field-hint {
        font-size: 0.74rem;
        color: var(--text-muted);
        margin-top: 4px;
    }

    .item-card {
        border: 1px solid var(--border-color);
        background-color: #fafcfb;
        border-radius: 10px;
        padding: 12px;
        margin-bottom: 10px;
    }

    .panel-actions {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-top: 16px;
        padding-top: 14px;
        border-top: 1px solid var(--border-color);
    }

    .empty-box {
        text-align: center;
        padding: 28px 12px;
        color: var(--text-muted);
        font-size: 0.88rem;
    }

    @media (max-width: 1024px) {
        .orders-grid {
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

    <div class="orders-grid">
        {{-- Kolom Kiri: Daftar Pesanan --}}
        <section class="panel">
            <div class="panel-head">
                <h2 class="panel-title">Daftar Pesanan</h2>
                <span class="panel-meta">{{ $orders->total() }} pesanan tercatat</span>
            </div>

            <form method="GET" action="{{ route('orders.index') }}" class="filter-row">
                <select name="service_type" class="input-sm">
                    <option value="">Semua Layanan</option>
                    <option value="dine-in" @selected(request('service_type') === 'dine-in')>Dine-in</option>
                    <option value="pick-up" @selected(request('service_type') === 'pick-up')>Pick-up</option>
                </select>

                <select name="status" class="input-sm">
                    <option value="">Semua Status</option>
                    <option value="pending" @selected(request('status') === 'pending')>Pending</option>
                    <option value="processing" @selected(request('status') === 'processing')>Processing</option>
                    <option value="completed" @selected(request('status') === 'completed')>Completed</option>
                    <option value="cancelled" @selected(request('status') === 'cancelled')>Cancelled</option>
                </select>

                <button type="submit" class="btn btn-outline btn-sm">Filter</button>
                @if (request()->filled('service_type') || request()->filled('status'))
                    <a href="{{ route('orders.index') }}" class="btn btn-outline btn-sm">Reset</a>
                @endif
            </form>

            <div class="table-wrap">
                <table>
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
                            <tr class="{{ $editingOrder && $editingOrder->id === $order->id ? 'is-selected' : '' }}">
                                <td><strong>ORD-{{ str_pad((string) $order->id, 3, '0', STR_PAD_LEFT) }}</strong></td>
                                <td>{{ $order->user->name ?? 'User #' . $order->user_id }}</td>
                                <td>
                                    {{ $order->service_type === 'dine-in' ? 'Dine-in' : 'Pick-up' }}
                                    @if ($order->service_type === 'dine-in' && $order->table_id)
                                        <span class="panel-meta">· Meja #{{ $order->table_id }}</span>
                                    @endif
                                </td>
                                <td><strong>Rp {{ number_format((float) $order->total_price, 0, ',', '.') }}</strong></td>
                                <td>
                                    <span class="badge badge-{{ $order->status }}">{{ ucfirst($order->status) }}</span>
                                </td>
                                <td>
                                    <a href="{{ route('orders.index', array_merge(request()->query(), ['selected' => $order->id])) }}" class="btn btn-outline btn-sm">
                                        Kelola
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="empty-box">
                                    Belum ada pesanan. Gunakan panel di sebelah kanan untuk membuat pesanan pertama.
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

        {{-- Kolom Kanan: Form Buat / Kelola Pesanan --}}
        <aside class="panel">
            <div class="panel-head">
                <div>
                    <h2 class="panel-title">
                        {{ $editingOrder ? 'Kelola ORD-' . str_pad((string) $editingOrder->id, 3, '0', STR_PAD_LEFT) : 'Buat Pesanan Baru' }}
                    </h2>
                    <div class="panel-meta">
                        {{ $editingOrder ? 'Ubah data, status, atau hapus pesanan.' : 'Isi data pelanggan, layanan, dan item.' }}
                    </div>
                </div>

                @if ($editingOrder)
                    <form action="{{ route('orders.destroy', $editingOrder) }}" method="POST" onsubmit="return confirm('Hapus pesanan ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" title="Hapus Pesanan">Hapus</button>
                    </form>
                @endif
            </div>

            <form action="{{ $formAction }}" method="POST">
                @csrf
                @if ($editingOrder)
                    @method('PUT')
                @endif

                <div class="field">
                    <label for="user_id">Pelanggan</label>
                    <select name="user_id" id="user_id" class="field-control" required>
                        <option value="">-- Pilih Pelanggan --</option>
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}" @selected((string) old('user_id', $editingOrder->user_id ?? '') === (string) $user->id)>
                                {{ $user->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="field">
                    <label for="service_type">Tipe Layanan</label>
                    <select name="service_type" id="service_type" class="field-control" required>
                        <option value="dine-in" @selected(old('service_type', $editingOrder->service_type ?? 'dine-in') === 'dine-in')>Dine-in</option>
                        <option value="pick-up" @selected(old('service_type', $editingOrder->service_type ?? '') === 'pick-up')>Pick-up</option>
                    </select>
                </div>

                <div class="field" id="table-field">
                    <label for="table_id">Nomor / ID Meja</label>
                    @if ($tables->isNotEmpty())
                        <select name="table_id" id="table_id" class="field-control">
                            <option value="">-- Pilih Meja --</option>
                            @foreach ($tables as $table)
                                <option value="{{ $table->id }}" @selected((string) old('table_id', $editingOrder->table_id ?? '') === (string) $table->id)>
                                    Meja #{{ $table->id }}
                                </option>
                            @endforeach
                        </select>
                    @else
                        <input type="number" name="table_id" id="table_id" class="field-control"
                               value="{{ old('table_id', $editingOrder->table_id ?? '') }}" placeholder="Contoh: 1">
                    @endif
                    <div class="field-hint">Wajib diisi saat layanan Dine-in.</div>
                </div>

                <div class="field">
                    <label for="status">Status Pesanan</label>
                    <select name="status" id="status" class="field-control">
                        <option value="pending" @selected(old('status', $editingOrder->status ?? 'pending') === 'pending')>Pending</option>
                        <option value="processing" @selected(old('status', $editingOrder->status ?? '') === 'processing')>Processing</option>
                        <option value="completed" @selected(old('status', $editingOrder->status ?? '') === 'completed')>Completed</option>
                        <option value="cancelled" @selected(old('status', $editingOrder->status ?? '') === 'cancelled')>Cancelled</option>
                    </select>
                </div>

                <div class="field">
                    <label>Item Pesanan</label>
                    @foreach ($itemsData as $idx => $item)
                        <div class="item-card">
                            <div class="field">
                                <label>Menu</label>
                                @if ($menus->isNotEmpty())
                                    <select name="items[{{ $idx }}][menu_id]" class="field-control" required>
                                        <option value="">-- Pilih Menu --</option>
                                        @foreach ($menus as $menu)
                                            <option value="{{ $menu->id }}" @selected((string) ($item['menu_id'] ?? '') === (string) $menu->id)>
                                                {{ $menu->name }} (Rp {{ number_format((float) ($menu->price ?? 0), 0, ',', '.') }})
                                            </option>
                                        @endforeach
                                    </select>
                                @else
                                    <input type="number" name="items[{{ $idx }}][menu_id]" class="field-control"
                                           value="{{ $item['menu_id'] ?? '' }}" placeholder="ID Menu (contoh: 1)" required>
                                @endif
                            </div>

                            <div class="field">
                                <label>Jumlah Porsi</label>
                                <input type="number" name="items[{{ $idx }}][quantity]" min="1" class="field-control"
                                       value="{{ $item['quantity'] ?? 1 }}" required>
                            </div>

                            @if ($menus->isEmpty())
                                <div class="field">
                                    <label>Harga Satuan Sementara (Rp)</label>
                                    <input type="number" name="items[{{ $idx }}][unit_price]" min="0" class="field-control"
                                           value="{{ $item['unit_price'] ?? 15000 }}">
                                </div>
                            @endif

                            <div class="field" style="margin-bottom: 0;">
                                <label>Catatan</label>
                                <input type="text" name="items[{{ $idx }}][note]" class="field-control"
                                       value="{{ $item['note'] ?? '' }}" placeholder="Contoh: less sugar">
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="panel-actions">
                    <a href="{{ route('orders.index') }}" class="btn btn-outline">Buat Baru</a>
                    <button type="submit" class="btn btn-primary">Simpan Data</button>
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