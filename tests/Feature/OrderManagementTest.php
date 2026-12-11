<?php

namespace Tests\Feature;

use App\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_order_update_items_update_kitchen_status_and_delete(): void
    {
        $createResponse = $this->withSession([
            'cart' => [
                ['product_id' => 1, 'item_name' => 'Latte Panas', 'unit_price' => 25000, 'quantity' => 2],
            ],
        ])->post('/orders', [
            'service_type' => 'delivery',
            'delivery_address' => 'Jl. Merdeka No. 10',
            'notes' => 'Kurangi gula',
            'customer_name' => 'Oliv',
            'customer_whatsapp' => '081234567890',
            'customer_email' => 'oliv@example.com',
        ]);

        $createResponse->assertRedirect();
        $this->assertDatabaseHas('orders', [
            'customer_name' => 'Oliv',
            'service_type' => 'delivery',
            'status' => 'diterima',
            'total_amount' => 50000,
        ]);

        $order = Order::firstOrFail();
        $item = $order->items()->firstOrFail();

        $this->patch("/orders/{$order->id}/items", [
            'items' => [
                $item->id => ['quantity' => 3],
            ],
        ])->assertRedirect("/orders/{$order->id}");

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'total_amount' => 75000,
        ]);

        $this->patch("/kitchen/orders/{$order->id}/status", [
            'status' => 'disiapkan',
        ])->assertRedirect();

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'disiapkan',
        ]);

        $this->delete("/orders/{$order->id}")
            ->assertRedirect('/orders');

        $this->assertDatabaseMissing('orders', ['id' => $order->id]);
    }
}