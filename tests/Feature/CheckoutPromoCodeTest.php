<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Promotion;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class CheckoutPromoCodeTest extends TestCase
{
    use RefreshDatabase;

    protected User $customer;
    protected Category $category;
    protected Product $product;
    protected Promotion $activePromo;
    protected Promotion $expiredPromo;
    protected Promotion $futurePromo;
    protected Promotion $inactivePromo;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutMiddleware([
            \Illuminate\Foundation\Http\Middleware\PreventRequestForgery::class,
            \Illuminate\Routing\Middleware\ThrottleRequests::class,
        ]);

        Role::firstOrCreate(['name' => 'customer']);

        $this->customer = User::create([
            'name' => 'Sara Mahmoud',
            'username' => 'saramahmoud',
            'email' => 'sara@example.com',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
        ]);
        $this->customer->assignRole('customer');

        $this->category = Category::create([
            'slug' => 'cookware',
            'name_en' => 'Cookware',
            'name_ar' => 'أواني الطهي',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $this->product = Product::create([
            'category_id' => $this->category->id,
            'slug' => 'enameled-cast-iron-cocotte',
            'name_en' => 'Enameled Cast Iron Cocotte',
            'name_ar' => 'حلة حديد زهر فرنسية',
            'purchase_price' => 2000.00,
            'sale_price' => 3000.00,
            'promo_price' => null,
            'stock' => 10,
            'is_active' => true,
        ]);

        // 1. Active Promo (10% OFF)
        $this->activePromo = Promotion::create([
            'code' => 'CHEF10',
            'title_en' => 'Master Chef 10% Off',
            'title_ar' => 'خصم الشيف ١٠%',
            'discount_percent' => 10,
            'starts_at' => now()->subDay(),
            'ends_at' => now()->addMonth(),
            'is_active' => true,
        ]);

        // 2. Expired Promo
        $this->expiredPromo = Promotion::create([
            'code' => 'EXPIRED20',
            'title_en' => 'Expired 20% Off',
            'title_ar' => 'خصم منتهي',
            'discount_percent' => 20,
            'starts_at' => now()->subMonths(2),
            'ends_at' => now()->subDay(),
            'is_active' => true,
        ]);

        // 3. Future Scheduled Promo
        $this->futurePromo = Promotion::create([
            'code' => 'FUTURE30',
            'title_en' => 'Future 30% Off',
            'title_ar' => 'خصم مستقبلي',
            'discount_percent' => 30,
            'starts_at' => now()->addDays(5),
            'ends_at' => now()->addMonth(),
            'is_active' => true,
        ]);

        // 4. Inactive Promo
        $this->inactivePromo = Promotion::create([
            'code' => 'DISABLED40',
            'title_en' => 'Disabled 40% Off',
            'title_ar' => 'خصم معطل',
            'discount_percent' => 40,
            'starts_at' => now()->subDay(),
            'ends_at' => now()->addMonth(),
            'is_active' => false,
        ]);
    }

    public function test_valid_active_promo_code_returns_correct_discount_calculation(): void
    {
        $response = $this->postJson(route('api.promo.validate'), [
            'code' => 'CHEF10',
            'subtotal' => 3000.00,
        ]);

        $response->assertOk();
        $response->assertJson([
            'valid' => true,
            'code' => 'CHEF10',
            'discount_percent' => 10,
            'discount_amount' => 300.00,
            'formatted_discount' => 'EGP 300.00',
        ]);
    }

    public function test_case_insensitive_promo_code_validation(): void
    {
        $response = $this->postJson(route('api.promo.validate'), [
            'code' => '  chef10  ',
            'subtotal' => 5000.00,
        ]);

        $response->assertOk();
        $response->assertJson([
            'valid' => true,
            'code' => 'CHEF10',
            'discount_percent' => 10,
            'discount_amount' => 500.00,
        ]);
    }

    public function test_invalid_promo_code_returns_error(): void
    {
        $response = $this->postJson(route('api.promo.validate'), [
            'code' => 'INVALIDCODE',
            'subtotal' => 2000.00,
        ]);

        $response->assertStatus(422);
        $response->assertJson([
            'valid' => false,
        ]);
    }

    public function test_expired_promo_code_returns_error(): void
    {
        $response = $this->postJson(route('api.promo.validate'), [
            'code' => 'EXPIRED20',
            'subtotal' => 2000.00,
        ]);

        $response->assertStatus(422);
        $response->assertJson([
            'valid' => false,
        ]);
    }

    public function test_future_promo_code_returns_error(): void
    {
        $response = $this->postJson(route('api.promo.validate'), [
            'code' => 'FUTURE30',
            'subtotal' => 2000.00,
        ]);

        $response->assertStatus(422);
        $response->assertJson([
            'valid' => false,
        ]);
    }

    public function test_inactive_promo_code_returns_error(): void
    {
        $response = $this->postJson(route('api.promo.validate'), [
            'code' => 'DISABLED40',
            'subtotal' => 2000.00,
        ]);

        $response->assertStatus(422);
        $response->assertJson([
            'valid' => false,
        ]);
    }

    public function test_checkout_submission_applies_promo_code_and_calculates_correct_totals(): void
    {
        $response = $this->actingAs($this->customer)->postJson(route('checkout.process'), [
            'customer_name' => 'Sara Mahmoud',
            'customer_email' => 'sara@example.com',
            'customer_phone' => '+20 10 1234 5678',
            'shipping_address' => 'Building 22, 5th Settlement',
            'city' => 'New Cairo',
            'governorate' => 'Cairo',
            'payment_method' => 'cod',
            'promo_code' => 'CHEF10',
            'items' => [
                [
                    'id' => $this->product->id,
                    'quantity' => 1, // 1 x 3,000 = 3,000 subtotal
                ],
            ],
        ]);

        $response->assertOk();
        $response->assertJson(['success' => true]);

        $order = Order::latest('id')->first();
        $this->assertNotNull($order);
        $this->assertEquals(3000.00, (float) $order->subtotal);
        $this->assertEquals(300.00, (float) $order->discount); // 10% of 3000
        $this->assertEquals('CHEF10', $order->promo_code);
        $this->assertEquals(0.00, (float) $order->shipping_fee); // Over 1,000 is free
        $this->assertEquals(2700.00, (float) $order->total); // 3000 - 300 = 2700
    }

    public function test_customer_cannot_validate_promo_code_more_than_once(): void
    {
        // Place initial order with CHEF10
        Order::create([
            'user_id' => $this->customer->id,
            'customer_name' => $this->customer->name,
            'customer_email' => $this->customer->email,
            'customer_phone' => '+20 10 1234 5678',
            'shipping_address' => '5th Settlement',
            'city' => 'Cairo',
            'governorate' => 'Cairo',
            'subtotal' => 3000.00,
            'discount' => 300.00,
            'promo_code' => 'CHEF10',
            'shipping_fee' => 0.00,
            'total' => 2700.00,
            'payment_method' => 'cod',
            'payment_status' => 'pending',
            'status' => 'confirmed',
        ]);

        // Second validation attempt by the same logged-in customer
        $response = $this->actingAs($this->customer)->postJson(route('api.promo.validate'), [
            'code' => 'CHEF10',
            'subtotal' => 3000.00,
        ]);

        $response->assertStatus(422);
        $response->assertJson([
            'valid' => false,
        ]);

        // Validation attempt by email parameter
        $emailResponse = $this->postJson(route('api.promo.validate'), [
            'code' => 'CHEF10',
            'subtotal' => 3000.00,
            'email' => 'sara@example.com',
        ]);

        $emailResponse->assertStatus(422);
        $emailResponse->assertJson([
            'valid' => false,
        ]);
    }

    public function test_customer_cannot_submit_checkout_with_previously_used_promo_code(): void
    {
        // First order
        Order::create([
            'user_id' => $this->customer->id,
            'customer_name' => $this->customer->name,
            'customer_email' => $this->customer->email,
            'customer_phone' => '+20 10 1234 5678',
            'shipping_address' => '5th Settlement',
            'city' => 'Cairo',
            'governorate' => 'Cairo',
            'subtotal' => 3000.00,
            'discount' => 300.00,
            'promo_code' => 'CHEF10',
            'shipping_fee' => 0.00,
            'total' => 2700.00,
            'payment_method' => 'cod',
            'payment_status' => 'pending',
            'status' => 'processing',
        ]);

        // Attempt second order with same promo
        $response = $this->actingAs($this->customer)->postJson(route('checkout.process'), [
            'customer_name' => 'Sara Mahmoud',
            'customer_email' => 'sara@example.com',
            'customer_phone' => '+20 10 1234 5678',
            'shipping_address' => 'Building 22, 5th Settlement',
            'city' => 'New Cairo',
            'governorate' => 'Cairo',
            'payment_method' => 'cod',
            'promo_code' => 'CHEF10',
            'items' => [
                [
                    'id' => $this->product->id,
                    'quantity' => 1,
                ],
            ],
        ]);

        $response->assertStatus(422);
        $response->assertJson(['success' => false]);
    }

    public function test_customer_can_reuse_promo_if_previous_order_was_cancelled(): void
    {
        // Create cancelled order
        Order::create([
            'user_id' => $this->customer->id,
            'customer_name' => $this->customer->name,
            'customer_email' => $this->customer->email,
            'customer_phone' => '+20 10 1234 5678',
            'shipping_address' => '5th Settlement',
            'city' => 'Cairo',
            'governorate' => 'Cairo',
            'subtotal' => 3000.00,
            'discount' => 300.00,
            'promo_code' => 'CHEF10',
            'shipping_fee' => 0.00,
            'total' => 2700.00,
            'payment_method' => 'cod',
            'payment_status' => 'failed',
            'status' => 'cancelled',
        ]);

        // Customer attempts to use promo code again -> Should succeed because order was cancelled
        $response = $this->actingAs($this->customer)->postJson(route('api.promo.validate'), [
            'code' => 'CHEF10',
            'subtotal' => 3000.00,
        ]);

        $response->assertOk();
        $response->assertJson([
            'valid' => true,
            'code' => 'CHEF10',
        ]);
    }

    public function test_different_customer_can_use_same_promo_code(): void
    {
        // First customer used CHEF10
        Order::create([
            'user_id' => $this->customer->id,
            'customer_name' => $this->customer->name,
            'customer_email' => $this->customer->email,
            'customer_phone' => '+20 10 1234 5678',
            'shipping_address' => '5th Settlement',
            'city' => 'Cairo',
            'governorate' => 'Cairo',
            'subtotal' => 3000.00,
            'discount' => 300.00,
            'promo_code' => 'CHEF10',
            'shipping_fee' => 0.00,
            'total' => 2700.00,
            'payment_method' => 'cod',
            'payment_status' => 'pending',
            'status' => 'confirmed',
        ]);

        // Second customer
        $otherCustomer = User::create([
            'name' => 'Tarek Aly',
            'username' => 'tarekaly',
            'email' => 'tarek@example.com',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
        ]);
        $otherCustomer->assignRole('customer');

        // Other customer validates CHEF10 -> Should be valid!
        $response = $this->actingAs($otherCustomer)->postJson(route('api.promo.validate'), [
            'code' => 'CHEF10',
            'subtotal' => 2000.00,
        ]);

        $response->assertOk();
        $response->assertJson([
            'valid' => true,
            'code' => 'CHEF10',
            'discount_amount' => 200.00,
        ]);
    }
}
