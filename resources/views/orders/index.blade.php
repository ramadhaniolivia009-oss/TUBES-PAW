@extends('layouts.app')

@section('title', 'Daftar Pesanan — Moods Station')

@section('content')
<div class="topbar">
    <div>
        <h1>Daftar Pesanan</h1>
        <p class="muted">Pantau ID transaksi, tanggal, jam, dan status pemesanan.</p>
    </div>
    <div class="actions">
        <a class="btn" href="{{ route('kitchen.orders.index') }}">Panel Dapur / Admin</a>
        <a class="btn btn-primary" href="{{ route('orders.create') }}">+ Checkout Baru</a>
    </div>
</div>

<div class="card">
    <table>
        <thead>
            <tr>
                <th>ID Transaksi</th>
                <th>Tanggal & Jam</th>
                <th>Pelanggan</th>
                <th>Tipe Layanan</th>
                <th>Total</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($orders as $order)
                <tr>
                    <td><strong>{{ $order->order_code }}</strong></td>
                    <td>{{ optional($order->ordered_at ?? $order->created_at)->format('d/m/Y H:i') }}</td>
                    <td>{{ $order->customer_name }}</td>
                    <td>{{ strtoupper(str_replace('_', ' ', $order->service_type)) }}</td>
                    <td>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                    <td>{{ strtoupper(str_replace('_', ' ', $order->status)) }}</td>
                    <td class="actions">
                        <a class="btn" href="{{ route('orders.show', $order) }}">Detail & Status</a>
                        <form action="{{ route('orders.destroy', $order) }}" method="POST" onsubmit="return confirm('Batalkan / hapus pesanan ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger" type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="muted">Belum ada pesanan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top: 16px;">
        {{ $orders->links() }}
    </div>
</div>
@endsection