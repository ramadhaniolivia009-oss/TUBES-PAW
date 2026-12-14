<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (! Schema::hasTable('users')) {
            Schema::create('users', function (Blueprint $table) {
                $table->id();
                $table->string('name', 100);
                $table->string('email', 150)->unique();
                $table->string('password', 255);
                $table->string('phone', 25)->nullable();
                $table->enum('role', ['customer', 'admin'])->default('customer');
                $table->tinyInteger('is_active')->default(1);
                $table->string('otp_code', 6)->nullable();
                $table->timestamps();
            });

            return;
        }

        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'phone')) {
                $table->string('phone', 25)->nullable()->after('password');
            }
            if (! Schema::hasColumn('users', 'role')) {
                $table->enum('role', ['customer', 'admin'])->default('customer')->after('phone');
            }
            if (! Schema::hasColumn('users', 'is_active')) {
                $table->tinyInteger('is_active')->default(1)->after('role');
            }
            if (! Schema::hasColumn('users', 'otp_code')) {
                $table->string('otp_code', 6)->nullable()->after('is_active');
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('users')) {
            return;
        }

        $columns = array_filter(
            ['phone', 'role', 'is_active', 'otp_code'],
            fn (string $column): bool => Schema::hasColumn('users', $column)
        );

        if ($columns !== []) {
            Schema::table('users', function (Blueprint $table) use ($columns) {
                $table->dropColumn($columns);
            });
        }
    }
};