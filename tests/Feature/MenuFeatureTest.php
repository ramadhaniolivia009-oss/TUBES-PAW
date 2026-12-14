<?php

namespace Tests\Feature;

use App\Models\Menu;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MenuFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_filter_menus_by_category_and_fetch_api_detail(): void
    {
        $kopi = Menu::create([
            'sku' => 'KOPI-001',
            'name' => 'Americano',
            'category' => 'Kopi',
            'slug' => 'americano-1',
            'description' => 'Kopi hitam',
            'price' => 15000,
            'temp_option' => 'Iced / Hot',
            'size_option' => 'Regular',
            'is_active' => true,
        ]);

        Menu::create([
            'sku' => 'SNACK-001',
            'name' => 'Snack Crispy',
            'category' => 'Snack',
            'slug' => 'snack-crispy-2',
            'description' => 'Camilan renyah',
            'price' => 16000,
            'spice_level' => 'Level 1',
            'is_active' => true,
        ]);

        $apiAll = $this->getJson('/api/menu?category=Kopi');
        $apiAll->assertOk()
            ->assertJsonFragment(['name' => 'Americano'])
            ->assertJsonMissing(['name' => 'Snack Crispy']);

        $apiDetail = $this->getJson('/api/menu/' . $kopi->id);
        $apiDetail->assertOk()
            ->assertJsonPath('data.name', 'Americano');
    }
}