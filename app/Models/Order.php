<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'order_number',
        'customer_name',
        'customer_email',
        'customer_phone',
        'shipping_address',
        'city',
        'governorate',
        'subtotal',
        'discount',
        'shipping_fee',
        'total',
        'payment_method',
        'payment_status',
        'status',
        'notes',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'discount' => 'decimal:2',
        'shipping_fee' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($order) {
            if (empty($order->order_number)) {
                $order->order_number = 'MC-' . date('Y') . '-' . strtoupper(Str::random(5));
            }
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'badge-warning',
            'confirmed' => 'badge-info',
            'processing' => 'badge-primary',
            'shipped' => 'badge-secondary',
            'delivered' => 'badge-success',
            'cancelled' => 'badge-danger',
            default => 'badge-neutral',
        };
    }

    public function getStatusLabelAttribute(): string
    {
        $isAr = app()->getLocale() === 'ar';
        return match ($this->status) {
            'pending' => $isAr ? 'قيد الانتظار' : 'Pending',
            'confirmed' => $isAr ? 'تم التأكيد' : 'Confirmed',
            'processing' => $isAr ? 'جاري التحضير' : 'Processing',
            'shipped' => $isAr ? 'تم الشحن' : 'Shipped',
            'delivered' => $isAr ? 'تم التوصيل' : 'Delivered',
            'cancelled' => $isAr ? 'ملغي' : 'Cancelled',
            default => $this->status,
        };
    }
}
