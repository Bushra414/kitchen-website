<?php

namespace App\Models;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ProductReview;
use App\Models\SupportTicket;
use App\Models\UserAddress;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'address',
        'city',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Orders placed by this user/customer.
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Reviews submitted by this user/customer.
     */
    public function reviews(): HasMany
    {
        return $this->hasMany(ProductReview::class);
    }

    /**
     * Saved addresses in address book.
     */
    public function addresses(): HasMany
    {
        return $this->hasMany(UserAddress::class);
    }

    /**
     * Default shipping address.
     */
    public function defaultShippingAddress(): ?UserAddress
    {
        return $this->addresses()->where('is_default_shipping', true)->first() ?? $this->addresses()->first();
    }

    /**
     * Default billing address.
     */
    public function defaultBillingAddress(): ?UserAddress
    {
        return $this->addresses()->where('is_default_billing', true)->first() ?? $this->defaultShippingAddress();
    }

    /**
     * Support tickets filed by this user.
     */
    public function supportTickets(): HasMany
    {
        return $this->hasMany(SupportTicket::class)->latest();
    }

    /**
     * Check if user has purchased the given product.
     */
    public function hasPurchasedProduct(int $productId): bool
    {
        return OrderItem::where('product_id', $productId)
            ->whereHas('order', function ($query) {
                $query->where('user_id', $this->id);
            })
            ->exists();
    }

    /**
     * Get the user's review for a specific product, if any.
     */
    public function reviewForProduct(int $productId): ?ProductReview
    {
        return $this->reviews()->where('product_id', $productId)->first();
    }

    /**
     * FCM push notification device tokens registered for this user.
     */
    public function fcmTokens(): HasMany
    {
        return $this->hasMany(FcmToken::class);
    }

    /**
     * Push notification history for this user.
     */
    public function pushNotifications(): HasMany
    {
        return $this->hasMany(PushNotification::class)->latest();
    }
}

