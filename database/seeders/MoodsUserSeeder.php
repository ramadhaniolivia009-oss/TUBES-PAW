<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class MoodsUserSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->insertOrIgnore([
            [
                'name' => 'Moods Station Official',
                'email' => 'hello@moodsstation.local',
                'password' => 'LOCKED_COMPANY_EMAIL_NO_LOGIN',
                'phone' => '081200000000',
                'role' => 'admin',
                'is_active' => 0,
                'otp_code' => null,
            ],
            [
                'name' => 'Company Admin Moods Station',
                'email' => 'admin-company@moodsstation.local',
                'password' => 'LOCKED_ADMIN_COMPANY_EMAIL_NO_LOGIN',
                'phone' => '081200000099',
                'role' => 'admin',
                'is_active' => 0,
                'otp_code' => null,
            ],
            [
                'name' => 'Admin Cafe Moods',
                'email' => 'okta.admin@moodstation_cafe.com',
                'password' => Hash::make('admin123'),
                'phone' => '081200000001',
                'role' => 'admin',
                'is_active' => 1,
                'otp_code' => '12345',
            ],
            [
                'name' => 'Raka Pelanggan',
                'email' => 'raka@example.com',
                'password' => Hash::make('password123'),
                'phone' => '081200000002',
                'role' => 'customer',
                'is_active' => 1,
                'otp_code' => '12345',
            ],
        ]);
    }
}