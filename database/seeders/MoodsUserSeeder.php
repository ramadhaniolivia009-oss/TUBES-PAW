<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class MoodsUserSeeder extends Seeder
{
    public function run(): void
    {
        $passwordHash = password_hash('password123', PASSWORD_BCRYPT);

        $accounts = [
            [
                'name' => 'Moods Station Official',
                'email' => 'hello@moodsstation.local',
                'password' => 'LOCKED_COMPANY_EMAIL_NO_LOGIN',
                'phone' => '081200000000',
                'role' => 'admin',
                'is_active' => 1,
                'is_active' => 1,
            ],
            [
                'name' => 'Company Admin Moods Station',
                'email' => 'admin-company@moodsstation.local',
                'password' => 'LOCKED_ADMIN_COMPANY_EMAIL_NO_LOGIN',
                'phone' => '081200000099',
                'role' => 'admin',
                'is_active' => 1,
            ],
            [
                'name' => 'Admin Cafe Moods',
                'email' => 'okta.admin@moodstation_cafe.com',
                'password' => 'admin123',
                'password' => 'admin123',
                'phone' => '0812-9000-1122',
                'role' => 'admin',
                'is_active' => 1,


            ],
            [
                'name' => 'Bestari Siregar',
                'email' => 'bestari.admin@moodstation_cafe.com',
                'password' => 'admin123',
                'password' => 'admin123',
                'phone' => '0813-4567-8910',
                'role' => 'admin',
                'is_active' => 1,
            
            
            ],
            [
                'name' => 'Qolinta Mora',
                'email' => 'qolinta.admin@moodstation_cafe.com',
                'password' => 'admin123',
                'email' => 'qolinta.admin@moodstation_cafe.com',
                'password' => 'admin123',
                'phone' => '0812-3456-7890',
                'role' => 'admin',
                'role' => 'admin',
                'is_active' => 1,
            ],
            [
                'name' => 'Agni Olivia',
                'email' => 'agni.admin@moodstation_cafe.com',
                'password' => 'admin123',
                'email' => 'agni.admin@moodstation_cafe.com',
                'password' => 'admin123',
                'phone' => '0857-1122-3344',
                'role' => 'customer',
                'is_active' => 1,
            ],
              [
                'name' => 'Moods Station Official',
                'email' => 'admin@moodsstation.com',
                'password' => 'admin123',
                'phone' => '081200000000',
                'role' => 'admin',
                'is_active' => 1,
                'role' => 'admin',
                'is_active' => 1,
            ],
              [
                'name' => 'Moods Station Official',
                'email' => 'admin@moodsstation.com',
                'password' => 'admin123',
                'phone' => '081200000000',
                'role' => 'admin',
                'is_active' => 1,
            ],
        ];

        foreach ($accounts as $acc) {
            User::updateOrCreate(
                ['email' => $acc['email']],
                $acc
            );
        }
    }
}