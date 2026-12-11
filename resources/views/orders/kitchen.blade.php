@extends('layouts.app')

@section('title', 'Panel Dapur / Admin — Status Pesanan')

@section('content')
<div class="topbar">
    <div>
        <h1>Manajemen Status Pesanan (Dapur / Admin)</h1>
        <p class="muted">Perbarui status pesanan: Diterima, Disiapkan, atau Siap diantar.</p>
    </div>
    <a class="btn" href="{{ route('orders.index') }}">Daftar Pesanan</a>
</div>

<div class="card">
    <table>
        <thead>
            <tr>
                <th>ID Transaksi</th>
                <th>Tanggal & Jam</th>
                <th>Layanan & Detail</th>
                <th>Item</th>
                <th>Status Saat Ini</th>
                <th>Ubah Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($orders as $order)
                <tr>
                    <td><strong>{{ $order->order_code }}</strong></td>
                    <td>{{ optional($order->ordered_at ?? $order->created_at)->format('d/m/Y H:i') }}</td>
                    <td>
                        {{ strtoupper(str_replace('_', ' ', $order->service_type)) }}
                        @if ($order->table_number) · Meja {{ $order->table_number }} @endif
                        @if ($order->pickup_time) · Jam {{ $order->pickup_time }} @endif
                        @if ($order->delivery_address) · {{ $order->delivery_address }} @endif
                    </td>
                    <td>
                        @foreach ($order->items as $item)
                            <div>{{ $item->item_name }} (x{{ $item->quantity }})</div>
                        @endforeach
                    </td>
                    <td><strong>{{ $order->status }}</strong></td>
                    <td>
                        <form action="{{ route('kitchen.orders.status', $order) }}" method="POST" class="actions">
                            @csrf
                            @method('PATCH')
                            <select name="status">
                                <option value="diterima" @selected($order->status === 'diterima')>Diterima</option>
                                <option value="disiapkan" @selected($order->status === 'disiapkan')>Disiapkan</option>
                                <option value="siap_diantar" @selected($order->status === 'siap_diantar')>Siap diantar</option>
                            </select>
                            <button class="btn btn-primary" type="submit">Update</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="muted">Belum ada pesanan masuk.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top: 16px;">
        {{ $orders->links() }}
    </div>
</div>
@endsection