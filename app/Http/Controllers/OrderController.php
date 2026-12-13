<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrderRequest;
use App\Http\Requests\UpdateOrderItemsRequest;
use App\Http\Requests\UpdateOrderStatusRequest;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = Order::query()
            ->with('items')
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')->toString()))
            ->when($request->filled('q'), function ($query) use ($request) {
                $q = $request->string('q')->toString();
                $query->where(function ($sub) use ($q) {
                    $sub->where('order_code', 'like', "%{$q}%")
                        ->orWhere('customer_name', 'like', "%{$q}%");
                });
            })
            ->latest('ordered_at')
            ->paginate(10)
            ->withQueryString();

        return view('orders.index', compact('orders'));
    }

    public function create(Request $request)
    {
        $cartItems = $this->resolveCartItems($request);

        return view('orders.create', compact('cartItems'));
    }

    public function store(StoreOrderRequest $request)
    {
        $data = $request->validated();
        $cartItems = $this->resolveCartItems($request, $data['manual_items'] ?? []);

        if (empty($cartItems)) {
            return back()
                ->withInput()
                ->withErrors(['cart' => 'Keranjang masih kosong. Tambahkan item pesanan terlebih dahulu.']);
        }

        $order = DB::transaction(function () use ($data, $cartItems) {
            $order = Order::create([
                'order_code' => 'ORD-' . now()->format('Ymd-His') . '-' . Str::upper(Str::random(4)),
                'service_type' => $data['service_type'],
                'table_number' => $data['service_type'] === 'dine_in' ? ($data['table_number'] ?? null) : null,
                'delivery_address' => $data['service_type'] === 'delivery' ? ($data['delivery_address'] ?? null) : null,
                'notes' => $data['notes'] ?? null,
                'pickup_time' => $data['service_type'] === 'pick_up' ? ($data['pickup_time'] ?? null) : null,
                'customer_name' => $data['customer_name'],
                'customer_whatsapp' => $data['customer_whatsapp'],
                'customer_email' => $data['customer_email'],
                'status' => Order::STATUS_DITERIMA,
                'total_amount' => 0,
                'ordered_at' => now(),
            ]);

            $total = 0;
            foreach ($cartItems as $item) {
                $qty = (int) $item['quantity'];
                $price = (int) $item['unit_price'];
                $subtotal = $qty * $price;
                $total += $subtotal;

                $order->items()->create([
                    'product_id' => $item['product_id'] ?? null,
                    'item_name' => $item['item_name'],
                    'unit_price' => $price,
                    'quantity' => $qty,
                    'subtotal' => $subtotal,
                ]);
            }

            $order->update(['total_amount' => $total]);

            return $order;
        });

        session()->forget('cart');

        return redirect()
            ->route('orders.show', $order)
            ->with('success', 'Pesanan berhasil dibuat dan diteruskan ke dapur.');
    }

    public function show(Order $order)
    {
        $order->load('items');

        return view('orders.show', compact('order'));
    }

    public function updateItems(UpdateOrderItemsRequest $request, Order $order)
    {
        abort_unless($order->canEditItems(), 422, 'Item pesanan hanya dapat diubah selama berstatus Diterima.');

        $submittedItems = $request->validated()['items'];

        DB::transaction(function () use ($order, $submittedItems) {
            foreach ($order->items as $item) {
                if (!array_key_exists($item->id, $submittedItems)) {
                    continue;
                }

                $newQty = (int) $submittedItems[$item->id]['quantity'];
                if ($newQty <= 0) {
                    $item->delete();
                } else {
                    $item->update([
                        'quantity' => $newQty,
                        'subtotal' => $newQty * (int) $item->unit_price,
                    ]);
                }
            }

            $order->recalculateTotal();
        });

        return redirect()
            ->route('orders.show', $order)
            ->with('success', 'Item / kuantitas pesanan berhasil diperbarui.');
    }

    public function kitchenIndex(Request $request)
    {
        $orders = Order::query()
            ->with('items')
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')->toString()))
            ->latest('ordered_at')
            ->paginate(12)
            ->withQueryString();

        return view('orders.kitchen', compact('orders'));
    }

    public function updateStatus(UpdateOrderStatusRequest $request, Order $order)
    {
        $order->update([
            'status' => $request->validated()['status'],
        ]);

        return back()->with('success', 'Status pesanan berhasil diperbarui.');
    }

    public function destroy(Order $order)
    {
        $order->delete();

        return redirect()
            ->route('orders.index')
            ->with('success');
    }

    private function resolveCartItems(Request $request, array $manualItems = []): array
    {
        $sessionCart = session('cart', []);
        $normalized = [];

        if (is_array($sessionCart) && !empty($sessionCart)) {
            foreach ($sessionCart as $row) {
                $qty = (int) ($row['quantity'] ?? $row['qty'] ?? 1);
                $price = (int) ($row['unit_price'] ?? $row['price'] ?? 0);
                $name = (string) ($row['item_name'] ?? $row['name'] ?? '');
                if ($name !== '' && $qty > 0) {
                    $normalized[] = [
                        'product_id' => $row['product_id'] ?? $row['id'] ?? null,
                        'item_name' => $name,
                        'unit_price' => $price,
                        'quantity' => $qty,
                    ];
                }
            }
        }

        if (empty($normalized) && !empty($manualItems)) {
            foreach ($manualItems as $row) {
                if (!empty($row['item_name']) && (int) ($row['quantity'] ?? 0) > 0) {
                    $normalized[] = [
                        'product_id' => null,
                        'item_name' => (string) $row['item_name'],
                        'unit_price' => (int) ($row['unit_price'] ?? 0),
                        'quantity' => (int) $row['quantity'],
                    ];
                }
            }
        }

        return $normalized;
    }
}