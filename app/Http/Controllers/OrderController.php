<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $query = Order::with(['user', 'items'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        if ($request->filled('service_type')) {
            $query->where('service_type', $request->string('service_type'));
        }

        $orders = $query->paginate(10)->withQueryString();

        return view('orders.index', compact('orders'));
    }

    public function create(): View
    {
        $users = User::orderBy('name')->get();
        $menus = Schema::hasTable('menus') ? DB::table('menus')->orderBy('name')->get() : collect();
        $tables = Schema::hasTable('tables') ? DB::table('tables')->orderBy('id')->get() : collect();

        return view('orders.create', compact('users', 'menus', 'tables'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateOrder($request);

        DB::transaction(function () use ($validated) {
            $totalPrice = 0;
            $preparedItems = [];

            foreach ($validated['items'] as $item) {
                $unitPrice = $this->resolveMenuPrice((int) $item['menu_id'], $item['unit_price'] ?? null);
                $quantity = (int) $item['quantity'];
                $subtotal = $unitPrice * $quantity;
                $totalPrice += $subtotal;

                $preparedItems[] = [
                    'menu_id'  => (int) $item['menu_id'],
                    'quantity' => $quantity,
                    'note'     => $item['note'] ?? null,
                    'subtotal' => $subtotal,
                ];
            }

            $order = Order::create([
                'user_id'      => (int) $validated['user_id'],
                'table_id'     => $validated['service_type'] === 'dine-in' ? ($validated['table_id'] ?? null) : null,
                'service_type' => $validated['service_type'],
                'total_price'  => $totalPrice,
                'status'       => $validated['status'] ?? 'pending',
            ]);

            $order->items()->createMany($preparedItems);
        });

        return redirect()
            ->route('orders.index')
            ->with('success', 'Pesanan berhasil dibuat.');
    }

    public function show(Order $order): View
    {
        $order->load(['user', 'items']);

        return view('orders.show', compact('order'));
    }

    public function edit(Order $order): View
    {
        $order->load('items');
        $users = User::orderBy('name')->get();
        $menus = Schema::hasTable('menus') ? DB::table('menus')->orderBy('name')->get() : collect();
        $tables = Schema::hasTable('tables') ? DB::table('tables')->orderBy('id')->get() : collect();

        return view('orders.edit', compact('order', 'users', 'menus', 'tables'));
    }

    public function update(Request $request, Order $order): RedirectResponse
    {
        $validated = $this->validateOrder($request);

        DB::transaction(function () use ($validated, $order) {
            $totalPrice = 0;
            $preparedItems = [];

            foreach ($validated['items'] as $item) {
                $unitPrice = $this->resolveMenuPrice((int) $item['menu_id'], $item['unit_price'] ?? null);
                $quantity = (int) $item['quantity'];
                $subtotal = $unitPrice * $quantity;
                $totalPrice += $subtotal;

                $preparedItems[] = [
                    'menu_id'  => (int) $item['menu_id'],
                    'quantity' => $quantity,
                    'note'     => $item['note'] ?? null,
                    'subtotal' => $subtotal,
                ];
            }

            $order->update([
                'user_id'      => (int) $validated['user_id'],
                'table_id'     => $validated['service_type'] === 'dine-in' ? ($validated['table_id'] ?? null) : null,
                'service_type' => $validated['service_type'],
                'total_price'  => $totalPrice,
                'status'       => $validated['status'] ?? $order->status,
            ]);

            $order->items()->delete();
            $order->items()->createMany($preparedItems);
        });

        return redirect()
            ->route('orders.index')
            ->with('success', 'Pesanan berhasil diperbarui.');
    }

    public function destroy(Order $order): RedirectResponse
    {
        $order->delete();

        return redirect()
            ->route('orders.index')
            ->with('success', 'Pesanan berhasil dihapus.');
    }

    private function validateOrder(Request $request): array
    {
        $menuRule = Schema::hasTable('menus')
            ? ['required', 'integer', 'exists:menus,id']
            : ['required', 'integer', 'min:1'];

        $tableRule = Schema::hasTable('tables')
            ? ['nullable', 'integer', 'exists:tables,id', 'required_if:service_type,dine-in']
            : ['nullable', 'integer', 'min:1', 'required_if:service_type,dine-in'];

        return $request->validate([
            'user_id'            => ['required', 'integer', 'exists:users,id'],
            'service_type'       => ['required', 'in:dine-in,pick-up'],
            'table_id'           => $tableRule,
            'status'             => ['nullable', 'in:pending,processing,completed,cancelled'],
            'items'              => ['required', 'array', 'min:1'],
            'items.*.menu_id'    => $menuRule,
            'items.*.quantity'   => ['required', 'integer', 'min:1', 'max:100'],
            'items.*.note'       => ['nullable', 'string', 'max:255'],
            'items.*.unit_price' => ['nullable', 'numeric', 'min:0'],
        ], [
            'user_id.required'          => 'Pelanggan wajib dipilih.',
            'service_type.required'     => 'Tipe layanan wajib dipilih (dine-in atau pick-up).',
            'table_id.required_if'      => 'Meja wajib dipilih untuk pesanan dine-in.',
            'items.required'            => 'Minimal harus ada 1 item menu dalam pesanan.',
            'items.*.menu_id.required'  => 'Menu wajib dipilih.',
            'items.*.quantity.required' => 'Jumlah porsi wajib diisi.',
            'items.*.quantity.min'      => 'Jumlah porsi minimal 1.',
        ]);
    }

    private function resolveMenuPrice(int $menuId, mixed $fallbackPrice): float
    {
        if (Schema::hasTable('menus')) {
            $menu = DB::table('menus')->where('id', $menuId)->first();
            if ($menu && isset($menu->price)) {
                return (float) $menu->price;
            }
        }

        return is_numeric($fallbackPrice) ? (float) $fallbackPrice : 0.0;
    }
}