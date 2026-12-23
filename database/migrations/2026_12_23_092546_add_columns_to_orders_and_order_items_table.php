<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('orders')) {
            Schema::create('orders', function (Blueprint $table) {
                $table->id();
                $table->string('order_code', 50)->nullable();
                $table->string('customer_name', 120)->nullable();
                $table->string('phone', 30)->nullable();
                $table->string('service_type', 30)->default('Dine-In');
                $table->string('service_detail', 100)->nullable();
                $table->decimal('total_amount', 12, 2)->default(0);
                $table->string('bank_name', 50)->nullable();
                $table->string('proof_image')->nullable();
                $table->string('status', 30)->default('Perlu Cek');
                $table->timestamps();
            });
        } else {
            Schema::table('orders', function (Blueprint $table) {
                if (!Schema::hasColumn('orders', 'order_code')) {
                    $table->string('order_code', 50)->nullable()->after('id');
                }
                if (!Schema::hasColumn('orders', 'customer_name')) {
                    $table->string('customer_name', 120)->nullable()->after('order_code');
                }
                if (!Schema::hasColumn('orders', 'phone')) {
                    $table->string('phone', 30)->nullable()->after('customer_name');
                }
                if (!Schema::hasColumn('orders', 'service_type')) {
                    $table->string('service_type', 30)->default('Dine-In')->after('phone');
                }
                if (!Schema::hasColumn('orders', 'service_detail')) {
                    $table->string('service_detail', 100)->nullable()->after('service_type');
                }
                if (!Schema::hasColumn('orders', 'total_amount')) {
                    $table->decimal('total_amount', 12, 2)->default(0)->after('service_detail');
                }
                if (!Schema::hasColumn('orders', 'bank_name')) {
                    $table->string('bank_name', 50)->nullable()->after('total_amount');
                }
                if (!Schema::hasColumn('orders', 'proof_image')) {
                    $table->string('proof_image')->nullable()->after('bank_name');
                }
                if (!Schema::hasColumn('orders', 'status')) {
                    $table->string('status', 30)->default('Perlu Cek')->after('proof_image');
                }
            });
        }

        if (!Schema::hasTable('order_items')) {
            Schema::create('order_items', function (Blueprint $table) {
                $table->id();
                $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
                $table->string('menu_name', 150)->nullable();
                $table->unsignedInteger('qty')->default(1);
                $table->decimal('price', 12, 2)->default(0);
                $table->string('note')->nullable();
                $table->timestamps();
            });
        } else {
            Schema::table('order_items', function (Blueprint $table) {
                if (!Schema::hasColumn('order_items', 'order_id')) {
                    $table->foreignId('order_id')->after('id')->constrained('orders')->cascadeOnDelete();
                }
                if (!Schema::hasColumn('order_items', 'menu_name')) {
                    $table->string('menu_name', 150)->nullable()->after('order_id');
                }
                if (!Schema::hasColumn('order_items', 'qty')) {
                    $table->unsignedInteger('qty')->default(1)->after('menu_name');
                }
                if (!Schema::hasColumn('order_items', 'price')) {
                    $table->decimal('price', 12, 2)->default(0)->after('qty');
                }
                if (!Schema::hasColumn('order_items', 'note')) {
                    $table->string('note')->nullable()->after('price');
                }
            });
        }
    }

    public function down(): void
    {
        //
    }
};