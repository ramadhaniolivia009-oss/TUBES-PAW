<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('menu', function (Blueprint $table) {
            if (! Schema::hasColumn('menu', 'category')) {
                $table->string('category', 50)->after('name');
            }
            if (! Schema::hasColumn('menu', 'slug')) {
                $table->string('slug', 160)->unique()->after('category');
            }
            if (! Schema::hasColumn('menu', 'description')) {
                $table->text('description')->nullable()->after('slug');
            }
            if (! Schema::hasColumn('menu', 'price')) {
                $table->decimal('price', 12, 2)->after('description');
            }
            if (! Schema::hasColumn('menu', 'image')) {
                $table->string('image')->nullable()->after('price');
            }
            if (! Schema::hasColumn('menu', 'temp_option')) {
                $table->string('temp_option', 30)->nullable()->after('image');
            }
            if (! Schema::hasColumn('menu', 'size_option')) {
                $table->string('size_option', 30)->nullable()->after('temp_option');
            }
            if (! Schema::hasColumn('menu', 'spice_level')) {
                $table->string('spice_level', 30)->nullable()->after('size_option');
            }
            if (! Schema::hasColumn('menu', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('spice_level');
            }
        });
    }

    public function down(): void
    {
        Schema::table('menu', function (Blueprint $table) {
            $table->dropColumn([
                'category',
                'slug',
                'description',
                'price',
                'image',
                'temp_option',
                'size_option',
                'spice_level',
                'is_active',
            ]);
        });
    }
};