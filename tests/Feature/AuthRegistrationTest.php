<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AuthRegistrationTest extends TestCase
{
    public function test_registration_logs_in_an_active_user_without_phone_verification(): void
    {
        $this->createUsersTable();

        $response = $this->post(route('auth.register'), [
            'name' => 'Test Customer',
            'email' => 'customer@example.com',
            'password' => 'password123',
            'role' => 'customer',
        ]);

        $response->assertRedirect(route('auth.screen', ['screen' => 'splash']));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'customer@example.com',
            'role' => 'customer',
            'is_active' => 1,
        ]);

        $this->post(route('auth.logout'));
        $this->post(route('auth.login'), [
            'email' => 'customer@example.com',
            'password' => 'password123',
        ])->assertRedirect(route('auth.screen', ['screen' => 'splash']));

        $this->assertAuthenticated();
    }

    public function test_phone_otp_column_is_removed_by_migration(): void
    {
        $this->createUsersTable(withOtp: true);

        $migration = require database_path('migrations/2026_12_14_154400_drop_otp_code_from_users_table.php');
        $migration->up();

        $this->assertFalse(Schema::hasColumn('users', 'otp_code'));
    }

    private function createUsersTable(bool $withOtp = false): void
    {
        Schema::create('users', function (Blueprint $table) use ($withOtp) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('phone', 25)->nullable();
            $table->string('role')->default('customer');
            $table->tinyInteger('is_active')->default(1);
            if ($withOtp) {
                $table->string('otp_code', 6)->nullable();
            }
            $table->timestamps();
        });
    }
}
