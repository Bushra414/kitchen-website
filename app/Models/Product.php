<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'category_id',
        'name_en',
        'name_ar',
        'slug',
        'sku',
        'description_en',
        'description_ar',
        'price',
        'sale_price',
        'material_en',
        'material_ar',
        'brand_en',
        'brand_ar',
        'badge_en',
        'badge_ar',
        'image',
        'gallery',
        'specs',
        'stock',
        'rating',
        'review_count',
        'is_featured',
        'is_atelier',
        'is_active',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'sale_price' => 'decimal:2',
        'rating' => 'decimal:1',
        'review_count' => 'integer',
        'stock' => 'integer',
        'gallery' => 'array',
        'specs' => 'array',
        'is_featured' => 'boolean',
        'is_atelier' => 'boolean',
        'is_active' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($product) {
            if (empty($product->slug)) {
                $product->slug = Str::slug($product->name_en) . '-' . Str::random(4);
            }
            if (empty($product->sku)) {
                $product->sku = 'MC-' . strtoupper(Str::random(6));
            }
        });
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function deals(): BelongsToMany
    {
        return $this->belongsToMany(Deal::class, 'deal_product');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(ProductReview::class)->latest();
    }

    /**
     * Recalculate and update the cached rating and review_count.
     */
    public function recalculateRating(): void
    {
        $count = $this->reviews()->count();
        $avg = $count > 0 ? (float) $this->reviews()->avg('rating') : 0.0;

        $this->updateQuietly([
            'rating' => round($avg, 1),
            'review_count' => $count,
        ]);
    }

    /**
     * Get 5-star rating breakdown counts and percentages.
     *
     * @return array<int, array{stars: int, count: int, percentage: int}>
     */
    public function getRatingBreakdownAttribute(): array
    {
        $total = $this->reviews()->count();
        $grouped = $this->reviews()
            ->selectRaw('rating, count(*) as total')
            ->groupBy('rating')
            ->pluck('total', 'rating')
            ->toArray();

        $breakdown = [];
        for ($s = 5; $s >= 1; $s--) {
            $c = $grouped[$s] ?? 0;
            $pct = $total > 0 ? (int) round(($c / $total) * 100) : 0;
            $breakdown[$s] = [
                'stars' => $s,
                'count' => $c,
                'percentage' => $pct,
            ];
        }

        return $breakdown;
    }

    /**
     * Get image URL with local storage handling
     */
    public function getImageUrlAttribute(): string
    {
        if (empty($this->image)) {
            return 'https://images.unsplash.com/photo-1584990347449-39b56f8f537b?auto=format&fit=crop&w=700&q=80';
        }
        if (Str::startsWith($this->image, ['http://', 'https://'])) {
            return $this->image;
        }
        return asset('storage/' . ltrim($this->image, '/'));
    }

    /**
     * Check if product is currently on sale
     */
    public function getIsOnSaleAttribute(): bool
    {
        return $this->sale_price !== null && $this->sale_price < $this->price;
    }

    /**
     * Effective current price (sale price if on sale, otherwise regular price)
     */
    public function getEffectivePriceAttribute(): float
    {
        return $this->isOnSale ? (float) $this->sale_price : (float) $this->price;
    }

    /**
     * Calculated discount percentage
     */
    public function getDiscountPercentageAttribute(): ?int
    {
        if (!$this->isOnSale || $this->price <= 0) {
            return null;
        }
        return (int) round((($this->price - $this->sale_price) / $this->price) * 100);
    }

    /**
     * Localized name
     */
    public function getNameAttribute(): string
    {
        return app()->getLocale() === 'ar' ? ($this->name_ar ?: $this->name_en) : ($this->name_en ?: $this->name_ar);
    }

    /**
     * Localized description
     */
    public function getDescriptionAttribute(): ?string
    {
        return app()->getLocale() === 'ar' ? ($this->description_ar ?: $this->description_en) : ($this->description_en ?: $this->description_ar);
    }

    /**
     * Localized material
     */
    public function getMaterialAttribute(): ?string
    {
        return app()->getLocale() === 'ar' ? ($this->material_ar ?: $this->material_en) : ($this->material_en ?: $this->material_ar);
    }

    /**
     * Localized brand
     */
    public function getBrandAttribute(): string
    {
        return app()->getLocale() === 'ar' ? ($this->brand_ar ?: $this->brand_en) : ($this->brand_en ?: $this->brand_ar);
    }

    /**
     * Localized badge
     */
    public function getBadgeAttribute(): ?string
    {
        return app()->getLocale() === 'ar' ? ($this->badge_ar ?: $this->badge_en) : ($this->badge_en ?: $this->badge_ar);
    }
}
