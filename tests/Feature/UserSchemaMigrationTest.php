<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class UserSchemaMigrationTest extends TestCase
{
    public function test_user_migration_adds_role_to_existing_users_without_recreating_the_table(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->timestamps();
        });

        DB::table('users')->insert([
            'name' => 'Existing customer',
            'email' => 'existing@example.com',
            'password' => 'hashed-password',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $migration = require database_path('migrations/2026_12_11_155931_create_users_table.php');
        $migration->up();

        $this->assertTrue(Schema::hasColumn('users', 'role'));
        $this->assertDatabaseHas('users', [
            'email' => 'existing@example.com',
            'role' => 'customer',
        ]);
    }
}
