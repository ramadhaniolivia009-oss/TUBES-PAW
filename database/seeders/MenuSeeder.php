<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'sku' => 'KOPI-001',
                'name' => 'Americano',
                'category' => 'Kopi',
                'slug' => 'americano',
                'description' => 'Espresso klasik dengan air dingin atau panas.',
                'price' => 9000,
                'image' => 'images/americano (2).png',
                'temp_option' => 'Iced/ Hot',
                'size_option' => 'Regular',
                'is_active' => true,
            ],
            [
                'sku' => 'KOPI-002',
                'name' => 'Cappucino',
                'category' => 'Kopi',
                'slug' => 'cappucino',
                'description' => 'Perpaduan espresso dan susu lembut dengan latte art.',
                'price' => 9000,
                'image' => 'images/Cappucino.png',
                'temp_option' => 'Iced/ Hot',
                'size_option' => 'Regular',
                'is_active' => true,
            ],
            [
                'sku' => 'KOPI-003',
                'name' => 'Almond Latte',
                'category' => 'Kopi',
                'slug' => 'almond-latte',
                'description' => 'Kopi susu creamy dengan aroma kacang almond.',
                'price' => 15000,
                'image' => 'images/Almond latte.png',
                'temp_option' => 'Iced/ Hot',
                'size_option' => 'Regular',
                'is_active' => true,
            ],
            [
                'sku' => 'KOPI-004',
                'name' => 'Hazelnut Latte',
                'category' => 'Kopi',
                'slug' => 'hazelnut-latte',
                'description' => 'Espresso lembut dengan sirup hazelnut gurih.',
                'price' => 15000,
                'image' => 'images/Hazelnut.png',
                'temp_option' => 'Iced/ Hot',
                'size_option' => 'Regular',
                'is_active' => true,
            ],
            [
                'sku' => 'NON-001',
                'name' => 'Teh',
                'category' => 'Non-Kopi',
                'slug' => 'teh',
                'description' => 'Teh seduh segar pilihan.',
                'price' => 6000,
                'image' => 'images/teh.png',
                'temp_option' => 'Iced/ Hot',
                'size_option' => 'Regular',
                'is_active' => true,
            ],
            [
                'sku' => 'NON-002',
                'name' => 'Matcha',
                'category' => 'Non-Kopi',
                'slug' => 'matcha',
                'description' => 'Matcha Jepang creamy dengan susu segar.',
                'price' => 15000,
                'image' => 'images/matcha.png',
                'temp_option' => 'Iced/ Hot',
                'size_option' => 'Regular',
                'is_active' => true,
            ],
            [
                'sku' => 'NOOD-001',
                'name' => 'Mie Goreng',
                'category' => 'Noodle',
                'slug' => 'mie-goreng',
                'description' => 'Mie goreng spesial lengkap dengan telur.',
                'price' => 8000,
                'image' => 'images/mie goreng.png',
                'spice_level' => 'Level 1',
                'is_active' => true,
            ],
            [
                'sku' => 'NOOD-002',
                'name' => 'Mie Kuah',
                'category' => 'Noodle',
                'slug' => 'mie-kuah',
                'description' => 'Mie kuah hangat gurih dan pedas.',
                'price' => 8000,
                'image' => 'images/mie kuah.png',
                'spice_level' => 'Level 1',
                'is_active' => true,
            ],
            [
                'sku' => 'SNCK-001',
                'name' => 'Mood Pao',
                'category' => 'Snack',
                'slug' => 'mood-pao',
                'description' => 'Bakpao lembut hangat isi manis/gurih.',
                'price' => 10000,
                'image' => 'images/moodpao.png',
                'is_active' => true,
            ],
            [
                'sku' => 'SNCK-002',
                'name' => 'Dimsum',
                'category' => 'Snack',
                'slug' => 'dimsum',
                'description' => 'Dimsum ayam kukus dengan saus sambal.',
                'price' => 11000,
                'image' => 'images/dimsum.png',
                'is_active' => true,
            ],
            [
                'sku' => 'DESS-001',
                'name' => 'Choco Mood',
                'category' => 'Dessert',
                'slug' => 'choco-mood',
                'description' => 'Cake cokelat lembut dengan topping es krim.',
                'price' => 23000,
                'image' => 'images/choco mood.png',
                'is_active' => true,
            ],
        ];

        foreach ($items as $item) {
            Menu::updateOrCreate(['sku' => $item['sku']], $item);
        }
    }
}