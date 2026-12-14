<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Menu extends Model
{
    use HasFactory;

    public const CATEGORIES = [
        'Kopi',
        'Non-Kopi',
        'Noodle',
        'Snack',
        'Dessert',
    ];

    public const TEMP_OPTIONS = [
        'Iced',
        'Hot',
        'Iced / Hot',
    ];

    public const SIZE_OPTIONS = [
        'Regular',
    ];

    public const SPICE_LEVELS = [
        'Tidak Pedas',
        'Pedas',
    ];

    protected $table = 'menu';

    protected $fillable = [
        'sku',
        'name',
        'category',
        'slug',
        'description',
        'price',
        'stock',
        'image',
        'temp_option',
        'size_option',
        'spice_level',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'stock' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeCategory(Builder $query, ?string $category): Builder
    {
        if (! $category || $category === 'Semua') {
            return $query;
        }

        return $query->where('category', $category);
    }

    public function getImageUrlAttribute(): string
    {
        if (! $this->image) {
            return asset('images/americano (2).png');
        }

        if (str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://')) {
            return $this->image;
        }

        $cleanPath = ltrim($this->image, '/');

        if (file_exists(public_path($cleanPath))) {
            return asset($cleanPath);
        }

        return Storage::disk('public')->url($cleanPath);
    }
}