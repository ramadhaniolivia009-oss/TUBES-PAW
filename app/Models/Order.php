<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasFactory;

    public const STATUS_DITERIMA = 'diterima';
    public const STATUS_DISIAPKAN = 'disiapkan';
    public const STATUS_SIAP_DIANTAR = 'siap_diantar';

    protected $fillable = [
        'order_code',
        'service_type',
        'table_number',
        'delivery_address',
        'notes',
        'pickup_time',
        'customer_name',
        'customer_whatsapp',
        'customer_email',
        'status',
        'total_amount',
        'ordered_at',
    ];

    protected function casts(): array
    {
        return [
            'total_amount' => 'integer',
            'ordered_at' => 'datetime',
        ];
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function canEditItems(): bool
    {
        return $this->status === self::STATUS_DITERIMA;
    }

    public function recalculateTotal(): void
    {
        $total = (int) $this->items()->sum('subtotal');
        $this->update(['total_amount' => $total]);
    }
}