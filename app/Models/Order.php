<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_code',
        'customer_name',
        'customer_phone',
        'shipping_address',
        'notes',
        'payment_method',
        'status',
        'subtotal',
        'shipping_cost',
        'total_amount',
    ];

    protected function casts(): array
    {
        return [
            'subtotal' => 'integer',
            'shipping_cost' => 'integer',
            'total_amount' => 'integer',
        ];
    }

    /**
     * Get the order items for this order.
     */
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Get formatted subtotal in Rupiah.
     */
    public function getFormattedSubtotalAttribute(): string
    {
        return 'IDR ' . number_format($this->subtotal, 0, ',', '.');
    }

    /**
     * Get formatted shipping cost in Rupiah.
     */
    public function getFormattedShippingCostAttribute(): string
    {
        return 'IDR ' . number_format($this->shipping_cost, 0, ',', '.');
    }

    /**
     * Get formatted total amount in Rupiah.
     */
    public function getFormattedTotalAmountAttribute(): string
    {
        return 'IDR ' . number_format($this->total_amount, 0, ',', '.');
    }
}
