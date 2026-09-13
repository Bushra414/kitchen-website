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
        'promo_code',
        'shipping_fee',
        'total',
        'payment_method',
        'payment_status',
        'status',
        'tracking_number',
        'carrier',
        'tracking_url',
        'notes',
        'confirmed_at',
        'processing_at',
        'shipped_at',
        'delivered_at',
        'cancelled_at',
        'cancellation_reason',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'discount' => 'decimal:2',
        'shipping_fee' => 'decimal:2',
        'total' => 'decimal:2',
        'confirmed_at' => 'datetime',
        'processing_at' => 'datetime',
        'shipped_at' => 'datetime',
        'delivered_at' => 'datetime',
        'cancelled_at' => 'datetime',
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

    public function supportTickets(): HasMany
    {
        return $this->hasMany(SupportTicket::class);
    }

    /**
     * Check if the order can be cancelled by the customer.
     * Allowed STRICTLY only when status is 'pending'.
     */
    public function canBeCancelled(): bool
    {
        return $this->status === 'pending';
    }

    /**
     * Check if the order delivery & transaction are fully completed.
     */
    public function isCompleted(): bool
    {
        return $this->status === 'delivered' && $this->payment_status === 'paid';
    }

    public function getIsCompletedAttribute(): bool
    {
        return $this->isCompleted();
    }

    public function getStatusBadgeClassAttribute(): string
    {
        if ($this->isCompleted()) {
            return 'badge-success';
        }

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

        if ($this->status === 'delivered') {
            if ($this->payment_status === 'paid') {
                return $isAr ? 'مكتمل ومسدد بالكامل' : 'Completed & Paid';
            }
            return $isAr ? 'تم التوصيل (في انتظار التحصيل)' : 'Delivered (Payment Pending)';
        }

        return match ($this->status) {
            'pending' => $isAr ? 'قيد الانتظار' : 'Pending Confirmation',
            'confirmed' => $isAr ? 'تم التأكيد' : 'Confirmed',
            'processing' => $isAr ? 'جاري التحضير' : 'Processing',
            'shipped' => $isAr ? 'تم الشحن' : 'Shipped & In Transit',
            'cancelled' => $isAr ? 'ملغي' : 'Cancelled',
            default => ucfirst($this->status),
        };
    }

    public function getPaymentStatusBadgeClassAttribute(): string
    {
        return match ($this->payment_status) {
            'paid' => 'badge-success',
            'failed' => 'badge-danger',
            default => 'badge-warning',
        };
    }

    public function getPaymentStatusLabelAttribute(): string
    {
        $isAr = app()->getLocale() === 'ar';
        return match ($this->payment_status) {
            'paid' => $isAr ? 'مدفوع' : 'Paid',
            'failed' => $isAr ? 'فشلت عملية الدفع' : 'Failed',
            default => $isAr ? 'في انتظار الدفع' : 'Payment Pending',
        };
    }

    public function getPaymentMethodLabelAttribute(): string
    {
        $isAr = app()->getLocale() === 'ar';
        return match ($this->payment_method) {
            'card' => $isAr ? 'بطاقة بنكية' : 'Credit / Debit Card',
            'meeza' => $isAr ? 'كارت ميزة' : 'Meeza Card',
            default => $isAr ? 'الدفع عند الاستلام (COD)' : 'Cash on Delivery (COD)',
        };
    }

    public function getCarrierNameAttribute(): string
    {
        return $this->carrier ?? 'Express Courier';
    }

    /**
     * Get 5-stage tracking progress timeline.
     */
    public function getTrackingTimelineAttribute(): array
    {
        $isAr = app()->getLocale() === 'ar';

        $stages = [
            'pending' => [
                'key' => 'pending',
                'label' => $isAr ? 'تم استلام الطلب' : 'Order Placed',
                'desc' => $isAr ? 'تم تسجيل طلبك بنجاح' : 'Order received & queued',
                'date' => $this->created_at ? $this->created_at->format('M d, Y · h:i A') : null,
            ],
            'confirmed' => [
                'key' => 'confirmed',
                'label' => $isAr ? 'تم التأكيد' : 'Order Confirmed',
                'desc' => $isAr ? 'تمت مراجعة الطلب والموافقة عليه' : 'Payment/details verified',
                'date' => $this->confirmed_at ? $this->confirmed_at->format('M d, Y · h:i A') : null,
            ],
            'processing' => [
                'key' => 'processing',
                'label' => $isAr ? 'جاري التجهيز والتغليف' : 'Processing & Packing',
                'desc' => $isAr ? 'يتم فحص وتغليف أدوات الطهي في المستودع' : 'Items being packed securely in Cairo facility',
                'date' => $this->processing_at ? $this->processing_at->format('M d, Y · h:i A') : null,
            ],
            'shipped' => [
                'key' => 'shipped',
                'label' => $isAr ? 'في الطريق للشحن' : 'Shipped / Out for Delivery',
                'desc' => $this->carrier 
                    ? ($isAr ? "مع شركة {$this->carrier} (رقم التتبع: {$this->tracking_number})" : "Handed over to {$this->carrier} (Tracking: {$this->tracking_number})")
                    : ($isAr ? 'تم تسليم الشحنة لمندوب التوصيل' : 'Handed to courier'),
                'date' => $this->shipped_at ? $this->shipped_at->format('M d, Y · h:i A') : null,
            ],
            'delivered' => [
                'key' => 'delivered',
                'label' => ($this->status === 'delivered' && $this->payment_status === 'paid')
                    ? ($isAr ? 'اكتمل التوصيل والمعاملة' : 'Delivery & Transaction Completed')
                    : ($isAr ? 'تم التوصيل بنجاح' : 'Delivered'),
                'desc' => ($this->status === 'delivered' && $this->payment_status === 'paid')
                    ? ($isAr ? 'تم استلام الشحنة وسداد القيمة بالكامل — اكتملت المعاملة بنجاح ✓' : 'Order delivered and payment settled in full — Transaction completed ✓')
                    : ($isAr ? 'تم تسليم الشحنة للعميل ومطابقة المنتجات' : 'Package handed to customer'),
                'date' => $this->delivered_at ? $this->delivered_at->format('M d, Y · h:i A') : null,
            ],
        ];

        $orderSequence = ['pending', 'confirmed', 'processing', 'shipped', 'delivered'];
        $currentIdx = array_search($this->status, $orderSequence);
        if ($currentIdx === false) {
            $currentIdx = -1; // e.g. cancelled
        }

        $timeline = [];
        foreach ($orderSequence as $idx => $stepKey) {
            $step = $stages[$stepKey];
            $isCompleted = ($currentIdx !== -1 && $idx < $currentIdx);
            $isCurrent = ($currentIdx !== -1 && $idx === $currentIdx);

            $timeline[] = [
                'key' => $stepKey,
                'label' => $step['label'],
                'desc' => $step['desc'],
                'date' => $step['date'],
                'is_completed' => $isCompleted,
                'is_current' => $isCurrent,
                'is_pending' => ($currentIdx === -1 || $idx > $currentIdx),
            ];
        }

        return $timeline;
    }
}
