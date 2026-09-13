<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShippingRate extends Model
{
    use HasFactory;

    protected $fillable = [
        'governorate_code',
        'name_en',
        'name_ar',
        'fee',
        'free_shipping_threshold',
        'is_active',
        'estimated_days_min',
        'estimated_days_max',
    ];

    protected $casts = [
        'fee' => 'decimal:2',
        'free_shipping_threshold' => 'decimal:2',
        'is_active' => 'boolean',
        'estimated_days_min' => 'integer',
        'estimated_days_max' => 'integer',
    ];

    public function getNameAttribute(): string
    {
        return app()->getLocale() === 'ar' ? ($this->name_ar ?: $this->name_en) : ($this->name_en ?: $this->name_ar);
    }

    public function getEstimatedDeliveryAttribute(): string
    {
        $isAr = app()->getLocale() === 'ar';
        if ($this->estimated_days_min === $this->estimated_days_max) {
            return $isAr ? "{$this->estimated_days_min} يوم عمل" : "{$this->estimated_days_min} business day(s)";
        }
        return $isAr 
            ? "{$this->estimated_days_min}-{$this->estimated_days_max} أيام عمل" 
            : "{$this->estimated_days_min}-{$this->estimated_days_max} business days";
    }
}
