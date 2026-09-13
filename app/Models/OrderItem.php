<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'product_id',
        'product_name_en',
        'product_name_ar',
        'sku',
        'price',
        'quantity',
        'subtotal',
        'image',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'quantity' => 'integer',
        'subtotal' => 'decimal:2',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function getProductNameAttribute(): string
    {
        return app()->getLocale() === 'ar' ? ($this->product_name_ar ?: $this->product_name_en) : ($this->product_name_en ?: $this->product_name_ar);
    }

    public function getImageUrlAttribute(): string
    {
        if ($this->image) {
            return str_starts_with($this->image, 'http') ? $this->image : asset($this->image);
        }

        if ($this->product && $this->product->image_url) {
            return $this->product->image_url;
        }

        return 'https://images.unsplash.com/photo-1544233726-9f1d2b27be8b?auto=format&fit=crop&w=300&q=80';
    }

    /**
     * Profit per unit for this ordered item (price - product purchase_price)
     */
    public function getUnitProfitAttribute(): float
    {
        $cost = (float) ($this->product?->purchase_price ?? 0);
        return max(0, (float) $this->price - $cost);
    }

    /**
     * Total profit for this order line item
     */
    public function getProfitAttribute(): float
    {
        return $this->unit_profit * (int) $this->quantity;
    }
}
