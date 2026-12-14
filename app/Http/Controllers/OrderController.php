<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrderRequest;
use App\Http\Requests\UpdateOrderItemsRequest;
use App\Http\Requests\UpdateOrderStatusRequest;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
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
        if ($request->filled('table')) {
            session(['dine_in_table_number' => $request->string('table')->toString()]);
        }

        $queryMode = $request->query('mode');

        if ($queryMode === 'dine_in') {
            $isDineIn = true;
        } elseif (in_array($queryMode, ['take_away', 'pick_up'], true)) {
            $isDineIn = false;
        } else {
            $isDineIn = $request->has('dine_in')
                ? $request->boolean('dine_in')
                : true;
        }

        $cartItems = $this->resolveCartItems($request);

        if (empty($cartItems)) {
            $cartItems = $isDineIn
                ? [
                    [
                        'product_id' => 1,
                        'item_name'  => 'Americano',
                        'variant'    => 'Iced/ Hot',
                        'unit_price' => 18600,
                        'quantity'   => 1,
                        'image'      => asset('images/menu/Americano.png'),
                    ],
                    [
                        'product_id' => 2,
                        'item_name'  => 'Teh Manis',
                        'variant'    => 'Iced/Hot',
                        'unit_price' => 6000,
                        'quantity'   => 1,
                        'image'      => asset('images/menu/Teh Manis.png'),
                    ],
                    [
                        'product_id' => 3,
                        'item_name'  => 'Mie Goreng Telur',
                        'variant'    => 'Makanan Ringan',
                        'unit_price' => 15800,
                        'quantity'   => 1,
                        'image'      => asset('images/menu/Mie Goreng.png'),
                    ],
                ]
                : [
                    [
                        'product_id' => 4,
                        'item_name'  => 'Caramel Latte',
                        'variant'    => 'Hot',
                        'unit_price' => 9000,
                        'quantity'   => 1,
                        'image'      => asset('images/menu/Caramel Latte.png'),
                    ],
                    [
                        'product_id' => 5,
                        'item_name'  => 'Dimsum',
                        'variant'    => 'Snack',
                        'unit_price' => 11000,
                        'quantity'   => 1,
                        'image'      => asset('images/menu/Dimsum.png'),
                    ],
                    [
                        'product_id' => 6,
                        'item_name'  => 'Choco Mood',
                        'variant'    => 'Dessert',
                        'unit_price' => 23000,
                        'quantity'   => 1,
                        'image'      => asset('images/menu/Choco Mood.png'),
                    ],
                ];
        }

        $tableNumber = (string) session('dine_in_table_number', '08');
        $paymentMethod = (string) session('dine_in_payment_method', 'mandiri_2143');
        $discountAmount = (int) session('dine_in_discount', 0);

        return view('orders.create', compact(
            'cartItems',
            'isDineIn',
            'tableNumber',
            'paymentMethod',
            'discountAmount'
        ));
    }

    public function information(Request $request)
    {
        if ($request->has('items') && is_array($request->input('items'))) {
            $normalized = [];
            foreach ($request->input('items') as $row) {
                $qty = max(0, (int) ($row['quantity'] ?? 0));
                if ($qty > 0 && !empty($row['item_name'])) {
                    $normalized[] = [
                        'product_id' => $row['product_id'] ?? null,
                        'item_name'  => (string) $row['item_name'],
                        'variant'    => (string) ($row['variant'] ?? ''),
                        'unit_price' => (int) ($row['unit_price'] ?? 0),
                        'quantity'   => $qty,
                        'image'      => (string) ($row['image'] ?? ''),
                    ];
                }
            }
            if (!empty($normalized)) {
                session(['cart' => $normalized]);
            }
        }

        if ($request->filled('payment_method')) {
            session(['dine_in_payment_method' => $request->string('payment_method')->toString()]);
        }
        if ($request->filled('table_number')) {
            session(['dine_in_table_number' => $request->string('table_number')->toString()]);
        }
        if ($request->has('discount_amount')) {
            session(['dine_in_discount' => max(0, (int) $request->input('discount_amount'))]);
        }

        $cartItems = $this->resolveCartItems($request);
        $subtotal = array_reduce($cartItems, fn ($carry, $item) => $carry + ((int) $item['unit_price'] * (int) $item['quantity']), 0);
        $discountAmount = (int) session('dine_in_discount', 0);
        $totalAmount = max(0, $subtotal - $discountAmount);
        $paymentMethod = session('dine_in_payment_method', 'mandiri_2143');
        $tableNumber = session('dine_in_table_number', '08');

        $paymentMap = [
            'mandiri_2143' => '**** **** **** 2143',
            'qris'         => 'QRIS Instant Payment',
            'cash'         => 'Tunai / Kasir',
        ];

        return view('orders.information', [
            'cartItems'      => $cartItems,
            'subtotal'       => $subtotal,
            'discountAmount' => $discountAmount,
            'totalAmount'    => $totalAmount > 0 ? $totalAmount : 40400,
            'estimatedTime'  => '10 - 15 menit',
            'paymentMethod'  => $paymentMethod,
            'paymentLabel'   => $paymentMap[$paymentMethod] ?? '**** **** **** 2143',
            'tableNumber'    => $tableNumber,
        ]);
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
                'order_code'        => 'ORD-' . now()->format('Ymd-His') . '-' . Str::upper(Str::random(4)),
                'service_type'      => $data['service_type'],
                'table_number'      => $data['service_type'] === 'dine_in' ? ($data['table_number'] ?? null) : null,
                'delivery_address'  => $data['service_type'] === 'delivery' ? ($data['delivery_address'] ?? null) : null,
                'notes'             => $data['notes'] ?? null,
                'pickup_time'       => $data['service_type'] === 'pick_up' ? ($data['pickup_time'] ?? null) : null,
                'customer_name'     => $data['customer_name'],
                'customer_whatsapp' => $data['customer_whatsapp'],
                'customer_email'    => $data['customer_email'],
                'status'            => Order::STATUS_DITERIMA,
                'total_amount'      => 0,
                'ordered_at'        => now(),
            ]);

            $total = 0;
            foreach ($cartItems as $item) {
                $qty = (int) $item['quantity'];
                $price = (int) $item['unit_price'];
                $subtotal = $qty * $price;
                $total += $subtotal;

                $order->items()->create([
                    'product_id' => $item['product_id'] ?? null,
                    'item_name'  => $item['item_name'],
                    'unit_price' => $price,
                    'quantity'   => $qty,
                    'subtotal'   => $subtotal,
                ]);
            }

            $order->update(['total_amount' => $total]);

            return $order;
        });

        session()->forget('cart');

        if ($request->filled('payment_method')) {
            session(["order_payment_method_{$order->id}" => $request->string('payment_method')->toString()]);
        }

        return redirect()
            ->route('orders.proof', $order)
            ->with('success', 'Pesanan berhasil dibuat. Silakan unggah bukti pembayaran.');
    }

    public function show(Order $order)
    {
        $order->load('items');

        return view('orders.show', compact('order'));
    }

    public function proof(Order $order)
    {
        $paymentKey = session("order_payment_method_{$order->id}", 'mandiri_2143');
        $paymentMap = [
            'mandiri_2143' => '**** **** **** 2143',
            'qris'         => 'QRIS Instant Payment',
            'cash'         => 'Tunai / Kasir',
        ];

        $uploadedPath = session("order_proof_path_{$order->id}");

        return view('orders.proof', [
            'order'            => $order,
            'totalAmount'      => (int) $order->total_amount,
            'estimatedTime'    => '10 - 15 menit',
            'paymentLabel'     => $paymentMap[$paymentKey] ?? '**** **** **** 2143',
            'proofSubmitted'   => !empty($uploadedPath) || session('proof_uploaded', false),
            'uploadedFileName' => $uploadedPath ? basename($uploadedPath) : session('proof_filename', 'bukti_transfer.jpg'),
            'uploadedFileUrl'  => $uploadedPath ? Storage::url($uploadedPath) : session('proof_url', ''),
        ]);
    }

    public function storeProof(Request $request, Order $order)
    {
        $request->validate([
            'payment_proof' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:5120'],
        ]);

        $path = $request->file('payment_proof')->store('payment-proofs', 'public');
        session(["order_proof_path_{$order->id}" => $path]);

        return redirect()
            ->route('orders.proof', $order)
            ->with([
                'proof_uploaded' => true,
                'proof_filename' => $request->file('payment_proof')->getClientOriginalName(),
                'proof_url'      => Storage::url($path),
            ]);
    }

    public function status(Order $order)
    {
        $stepMap = [
            Order::STATUS_DITERIMA => 1,
            'preparing'            => 2,
            'ready'                => 3,
        ];

        $currentStep = $stepMap[$order->status] ?? 1;

        return view('orders.status', [
            'order'           => $order,
            'currentStep'     => $currentStep,
            'etaText'         => '10 menit menuju',
            'destinationText' => $order->delivery_address ?: ($order->pickup_time ? 'Pick Up (' . $order->pickup_time . ')' : 'Arcawinangun Estate'),
            'driverName'      => 'James Chao',
            'driverRole'      => 'Driver',
            'driverPhone'     => '081234567890',
        ]);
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
                        'item_name'  => $name,
                        'variant'    => (string) ($row['variant'] ?? ''),
                        'unit_price' => $price,
                        'quantity'   => $qty,
                        'image'      => (string) ($row['image'] ?? ''),
                    ];
                }
            }
        }

        if (empty($normalized) && !empty($manualItems)) {
            foreach ($manualItems as $row) {
                if (!empty($row['item_name']) && (int) ($row['quantity'] ?? 0) > 0) {
                    $normalized[] = [
                        'product_id' => null,
                        'item_name'  => (string) $row['item_name'],
                        'unit_price' => (int) ($row['unit_price'] ?? 0),
                        'quantity'   => (int) $row['quantity'],
                        'image'      => (string) ($row['image'] ?? ''),
                    ];
                }
            }
        }

        return $normalized;
    }
}