@extends('layouts.app')

@section('title', 'Status Pesanan ' . $order->order_code)

@section('content')
@php
    $steps = [
        'diterima' => 'Diterima',
        'disiapkan' => 'Disiapkan',
        'siap_diantar' => 'Siap diantar',
    ];
@endphp

<div class="topbar">
    <div>
        <h1>Pesanan #{{ $order->order_code }}</h1>
        <p class="muted">
            Tanggal & Jam: {{ optional($order->ordered_at ?? $order->created_at)->format('d M Y, H:i:s') }} ·
            Status: <strong>{{ strtoupper(str_replace('_', ' ', $order->status)) }}</strong>
        </p>
    </div>
    <div class="actions">
        <a class="btn" href="{{ route('orders.index') }}">Daftar Pesanan</a>
        <a class="btn" href="{{ route('kitchen.orders.index') }}">Panel Dapur</a>
        <form action="{{ route('orders.destroy', $order) }}" method="POST" onsubmit="return confirm('Batalkan / hapus pesanan ini?')">
            @csrf
            @method('DELETE')
            <button class="btn btn-danger" type="submit">Batalkan / Hapus</button>
        </form>
    </div>
</div>

<div class="card">
    <h3>Stepper Status Pemesanan</h3>
    <ol class="actions" style="list-style: none; padding: 0;">
        @foreach ($steps as $key => $label)
            <li class="btn {{ $order->status === $key ? 'btn-primary' : '' }}">
                {{ $loop->iteration }}. {{ $label }}
            </li>
        @endforeach
    </ol>
</div>

<div class="card">
    <h3>Informasi Pelanggan & Layanan</h3>
    <p><strong>Nama:</strong> {{ $order->customer_name }} | <strong>No. WA:</strong> {{ $order->customer_whatsapp }} | <strong>Email:</strong> {{ $order->customer_email }}</p>
    <p><strong>Tipe Layanan:</strong> {{ strtoupper(str_replace('_', ' ', $order->service_type)) }}</p>
    @if ($order->table_number)
        <p><strong>No. Meja:</strong> {{ $order->table_number }}</p>
    @endif
    @if ($order->delivery_address)
        <p><strong>Alamat Delivery:</strong> {{ $order->delivery_address }}</p>
    @endif
    @if ($order->pickup_time)
        <p><strong>Jam Pick Up:</strong> {{ $order->pickup_time }}</p>
    @endif
    @if ($order->notes)
        <p><strong>Catatan:</strong> {{ $order->notes }}</p>
    @endif
</div>

<div class="card">
    <h3>Item Pesanan</h3>
    @if ($order->canEditItems())
        <form action="{{ route('orders.items.update', $order) }}" method="POST">
            @csrf
            @method('PATCH')
            <table>
                <thead>
                    <tr>
                        <th>Item</th>
                        <th>Harga Satuan</th>
                        <th>Kuantitas (0 untuk hapus)</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($order->items as $item)
                        <tr>
                            <td>{{ $item->item_name }}</td>
                            <td>Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                            <td>
                                <input type="number" min="0" max="100" name="items[{{ $item->id }}][quantity]" value="{{ old("items.{$item->id}.quantity", $item->quantity) }}">
                            </td>
                            <td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div style="margin-top: 14px;">
                <button class="btn btn-primary" type="submit">Simpan Perubahan Item</button>
            </div>
        </form>
    @else
        <table>
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Harga Satuan</th>
                    <th>Kuantitas</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($order->items as $item)
                    <tr>
                        <td>{{ $item->item_name }}</td>
                        <td>Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <p class="muted" style="margin-top: 10px;">Item tidak dapat diubah karena pesanan sudah diproses dapur atau dibatalkan.</p>
    @endif

    <p style="margin-top: 16px;"><strong>Total: Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong></p>
</div>
@endsection