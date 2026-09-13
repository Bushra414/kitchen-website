<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Promotion extends Model
{
    use HasFactory;

    protected $fillable = [
        'title_en',
        'title_ar',
        'subtitle_en',
        'subtitle_ar',
        'code',
        'discount_percent',
        'banner_image',
        'target_url',
        'starts_at',
        'ends_at',
        'is_active',
    ];

    protected $casts = [
        'discount_percent' => 'integer',
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    public function getTitleAttribute(): string
    {
        return app()->getLocale() === 'ar' ? ($this->title_ar ?: $this->title_en) : ($this->title_en ?: $this->title_ar);
    }

    public function getSubtitleAttribute(): ?string
    {
        return app()->getLocale() === 'ar' ? ($this->subtitle_ar ?: $this->subtitle_en) : ($this->subtitle_en ?: $this->subtitle_ar);
    }

    public function getBannerImageUrlAttribute(): string
    {
        if (empty($this->banner_image)) {
            return 'https://images.unsplash.com/photo-1556911220-e15b29be8c8f?auto=format&fit=crop&w=1200&q=80';
        }
        if (Str::startsWith($this->banner_image, ['http://', 'https://'])) {
            return $this->banner_image;
        }
        return asset('storage/' . ltrim($this->banner_image, '/'));
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeCurrentlyRunning($query)
    {
        $now = now();
        return $query->where('is_active', true)
            ->where(function ($q) use ($now) {
                $q->whereNull('starts_at')->orWhere('starts_at', '<=', $now);
            })
            ->where(function ($q) use ($now) {
                $q->whereNull('ends_at')->orWhere('ends_at', '>=', $now);
            });
    }

    public function getIsCurrentlyRunningAttribute(): bool
    {
        if (!$this->is_active) return false;
        $now = now();
        if ($this->starts_at && $now->lt($this->starts_at)) return false;
        if ($this->ends_at && $now->gt($this->ends_at)) return false;
        return true;
    }

    /**
     * Check if this promotion code has already been used by a specific user ID or customer email.
     *
     * @param int|null $userId
     * @param string|null $customerEmail
     * @return bool
     */
    public function hasBeenUsedBy(?int $userId, ?string $customerEmail = null): bool
    {
        if (!$userId && empty($customerEmail)) {
            return false;
        }

        $email = !empty($customerEmail) ? trim(strtolower($customerEmail)) : null;

        return Order::where('promo_code', $this->code)
            ->where(function ($query) use ($userId, $email) {
                if ($userId) {
                    $query->where('user_id', $userId);
                }
                if ($email) {
                    $query->orWhereRaw('LOWER(customer_email) = ?', [$email]);
                }
            })
            ->where('status', '!=', 'cancelled')
            ->exists();
    }
}
