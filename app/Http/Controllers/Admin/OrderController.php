<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('items')->latest()->get()->map(function (Order $order) {
            return [
                'id' => $order->order_code,
                'db_id' => $order->id,
                'time' => $order->created_at?->format('H:i') . ' WIB',
                'customer' => $order->customer_name,
                'phone' => $order->phone,
                'type' => $order->service_type,
                'serviceDetail' => $order->service_detail ?? '-',
                'total' => (int) $order->total_amount,
                'bank' => $order->bank_name ?? '-',
                'bankAccount' => $order->bank_name ? "Bank {$order->bank_name}" : 'Transfer Bank',
                'proofFile' => $order->proof_image ? basename($order->proof_image) : 'bukti_transfer.jpg',
                'proofUrl' => $order->proof_image ? asset('storage/' . $order->proof_image) : null,
                'status' => $order->status,
                'actionLabel' => $order->status === 'Perlu Cek' ? 'Periksa' : 'Kelola',
                'items' => $order->items->map(fn ($item) => [
                    'name' => "{$item->qty}x {$item->menu_name}",
                    'note' => $item->note ? "Catatan: {$item->note}" : '',
                    'price' => (int) $item->price,
                ])->values(),
            ];
        });

        $totalHariIni = Order::whereDate('created_at', today())->count();
        $perluVerifikasi = Order::where('status', 'Perlu Cek')->count();
        $totalPendapatan = Order::whereNotIn('status', ['Perlu Cek', 'Dibatalkan'])->sum('total_amount');

        return view('admin.pesanan.index', compact(
            'orders',
            'totalHariIni',
            'perluVerifikasi',
            'totalPendapatan'
        ));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => 'required|in:Perlu Cek,Diproses,Siap Diambil,Selesai,Dibatalkan',
            'service_type' => 'nullable|in:Dine-In,Pick Up,Delivery',
            'service_detail' => 'nullable|string|max:100',
        ]);

        $payload = array_filter($validated, fn ($value) => !is_null($value));
        $order->update($payload);

        return response()->json([
            'success' => true,
            'message' => "Pesanan #{$order->order_code} berhasil diperbarui.",
            'order' => $order->fresh(),
        ]);
    }

    public function destroy(Order $order)
    {
        $order->delete();

        return response()->json([
            'success' => true,
            'message' => 'Pesanan berhasil dihapus.',
        ]);
    }
}