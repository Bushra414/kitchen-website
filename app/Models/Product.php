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
        'description_en',
        'description_ar',
        'purchase_price',
        'sale_price',
        'promo_price',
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
        'purchase_price' => 'decimal:2',
        'sale_price' => 'decimal:2',
        'promo_price' => 'decimal:2',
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
     * Recalculate and update the cached rating and review_count in a single query.
     */
    public function recalculateRating(): void
    {
        $stats = $this->reviews()
            ->reorder()  // Remove default latest() order before aggregate
            ->selectRaw('COUNT(*) as cnt, AVG(rating) as avg')
            ->first();

        $count = (int) ($stats->cnt ?? 0);
        $avg = $count > 0 ? (float) ($stats->avg ?? 0.0) : 0.0;

        $this->updateQuietly([
            'rating' => round($avg, 1),
            'review_count' => $count,
        ]);
    }

    /**
     * Get 5-star rating breakdown counts and percentages.
     * Uses in-memory loaded reviews if available to eliminate extra DB queries.
     *
     * @return array<int, array{stars: int, count: int, percentage: int}>
     */
    public function getRatingBreakdownAttribute(): array
    {
        if ($this->relationLoaded('reviews')) {
            $reviews = $this->reviews;
            $total = $reviews->count();
            $grouped = $reviews->groupBy('rating')->map->count()->toArray();
        } else {
            $grouped = $this->reviews()
                ->reorder()  // Remove default latest() order before aggregate groupBy
                ->selectRaw('rating, count(*) as total')
                ->groupBy('rating')
                ->pluck('total', 'rating')
                ->toArray();
            $total = array_sum($grouped);
        }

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
            return 'https://images.unsplash.com/photo-1556911220-e15b29be8c8f?auto=format&fit=crop&w=700&q=80';
        }
        if (Str::startsWith($this->image, ['http://', 'https://'])) {
            return $this->image;
        }
        return asset('storage/' . ltrim($this->image, '/'));
    }

    /**
     * Check if product is currently on sale via an active deal promo price
     */
    public function getIsOnSaleAttribute(): bool
    {
        $promo = isset($this->attributes['promo_price']) && $this->attributes['promo_price'] !== null 
            ? (float) $this->attributes['promo_price'] 
            : null;
        $sale = (float) ($this->attributes['sale_price'] ?? 0);

        return $promo !== null && $promo > 0 && $sale > 0 && $promo < $sale;
    }

    /**
     * Legacy price attribute accessor mapping to sale_price
     */
    public function getPriceAttribute(): float
    {
        return (float) ($this->attributes['sale_price'] ?? 0);
    }

    /**
     * Legacy price attribute mutator mapping to sale_price
     */
    public function setPriceAttribute($value): void
    {
        $this->attributes['sale_price'] = $value;
    }

    /**
     * Effective current selling price (uses promo_price if discounted on sale, otherwise sale_price)
     */
    public function getEffectivePriceAttribute(): float
    {
        if ($this->is_on_sale) {
            return (float) $this->attributes['promo_price'];
        }
        return (float) ($this->attributes['sale_price'] ?? 0);
    }

    /**
     * Calculated discount percentage
     */
    public function getDiscountPercentageAttribute(): ?int
    {
        if (!$this->is_on_sale) {
            return null;
        }
        $sale = (float) ($this->attributes['sale_price'] ?? 0);
        $promo = (float) ($this->attributes['promo_price'] ?? 0);
        if ($sale <= 0) {
            return null;
        }
        $diff = $sale - $promo;
        return max(1, (int) round(($diff / $sale) * 100));
    }

    /**
     * Calculated normal profit per unit (effective selling price - purchase cost)
     */
    public function getProfitPerUnitAttribute(): float
    {
        $cost = (float) ($this->purchase_price ?? 0);
        return max(0, (float) $this->effective_price - $cost);
    }

    /**
     * Calculated profit margin percentage based on effective price
     */
    public function getProfitMarginPercentageAttribute(): ?int
    {
        if ($this->effective_price <= 0) {
            return null;
        }
        return (int) round(($this->profit_per_unit / $this->effective_price) * 100);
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
