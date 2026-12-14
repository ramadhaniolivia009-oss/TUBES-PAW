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

        if ($request->filled('search')) {
            $term = trim((string) $request->string('search'));
            $numericId = (int) preg_replace('/\D/', '', $term);

            $query->where(function ($sub) use ($term, $numericId) {
                $sub->whereHas('user', function ($userQuery) use ($term) {
                    $userQuery->where('name', 'like', '%' . $term . '%');
                });

                if ($numericId > 0) {
                    $sub->orWhere('id', $numericId);
                }
            });
        }

        $orders = $query->paginate(10)->withQueryString();
        $users = User::orderBy('name')->get();
        $menus = Schema::hasTable('menus') ? DB::table('menus')->orderBy('name')->get() : collect();
        $tables = Schema::hasTable('tables') ? DB::table('tables')->orderBy('id')->get() : collect();

        $selectedOrder = null;
        if ($request->filled('selected')) {
            $selectedOrder = Order::with('items')->find($request->integer('selected'));
        }

        return view('orders.index', compact('orders', 'users', 'menus', 'tables', 'selectedOrder'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'service_type' => ['required', 'in:dine-in,pick-up'],
            'table_id' => ['nullable', 'required_if:service_type,dine-in', 'integer'],
            'status' => ['nullable', 'in:pending,processing,completed,cancelled'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.menu_id' => ['required', 'integer'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'items.*.unit_price' => ['nullable', 'numeric', 'min:0'],
            'items.*.note' => ['nullable', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($validated) {
            $totalPrice = 0;
            $preparedItems = [];

            foreach ($validated['items'] as $item) {
                $menuPrice = isset($item['unit_price']) ? (float) $item['unit_price'] : 0;

                if (Schema::hasTable('menus')) {
                    $menu = DB::table('menus')->where('id', $item['menu_id'])->first();
                    if ($menu && isset($menu->price)) {
                        $menuPrice = (float) $menu->price;
                    }
                }

                $qty = (int) $item['quantity'];
                $subtotal = $menuPrice * $qty;
                $totalPrice += $subtotal;

                $preparedItems[] = [
                    'menu_id' => (int) $item['menu_id'],
                    'quantity' => $qty,
                    'subtotal' => $subtotal,
                    'note' => $item['note'] ?? null,
                ];
            }

            $order = Order::create([
                'user_id' => (int) $validated['user_id'],
                'service_type' => $validated['service_type'],
                'table_id' => $validated['service_type'] === 'dine-in' ? (int) $validated['table_id'] : null,
                'total_price' => $totalPrice,
                'status' => $validated['status'] ?? 'pending',
            ]);

            $order->items()->createMany($preparedItems);
        });

        return redirect()
            ->route('orders.index')
            ->with('success', 'Pesanan baru berhasil disimpan.');
    }

    public function update(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'service_type' => ['required', 'in:dine-in,pick-up'],
            'table_id' => ['nullable', 'required_if:service_type,dine-in', 'integer'],
            'status' => ['required', 'in:pending,processing,completed,cancelled'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.menu_id' => ['required', 'integer'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'items.*.unit_price' => ['nullable', 'numeric', 'min:0'],
            'items.*.note' => ['nullable', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($validated, $order) {
            $totalPrice = 0;
            $preparedItems = [];

            foreach ($validated['items'] as $item) {
                $menuPrice = isset($item['unit_price']) ? (float) $item['unit_price'] : 0;

                if (Schema::hasTable('menus')) {
                    $menu = DB::table('menus')->where('id', $item['menu_id'])->first();
                    if ($menu && isset($menu->price)) {
                        $menuPrice = (float) $menu->price;
                    }
                }

                $qty = (int) $item['quantity'];
                $subtotal = $menuPrice * $qty;
                $totalPrice += $subtotal;

                $preparedItems[] = [
                    'menu_id' => (int) $item['menu_id'],
                    'quantity' => $qty,
                    'subtotal' => $subtotal,
                    'note' => $item['note'] ?? null,
                ];
            }

            $order->update([
                'user_id' => (int) $validated['user_id'],
                'service_type' => $validated['service_type'],
                'table_id' => $validated['service_type'] === 'dine-in' ? (int) $validated['table_id'] : null,
                'total_price' => $totalPrice,
                'status' => $validated['status'],
            ]);

            $order->items()->delete();
            $order->items()->createMany($preparedItems);
        });

        return redirect()
            ->route('orders.index')
            ->with('success', 'Data pesanan berhasil diperbarui.');
    }

    public function destroy(Order $order): RedirectResponse
    {
        DB::transaction(function () use ($order) {
            $order->items()->delete();
            $order->delete();
        });

        return redirect()
            ->route('orders.index')
            ->with('success', 'Pesanan berhasil dihapus.');
    }
}