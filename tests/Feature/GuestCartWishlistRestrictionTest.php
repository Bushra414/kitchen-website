<?php

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    $cat = Category::create([
        'name_en' => 'Cookware',
        'name_ar' => 'أواني الطهي',
        'slug' => 'cookware',
        'is_active' => true,
    ]);

    Product::create([
        'category_id' => $cat->id,
        'name_en' => 'Enameled Cast Iron Dutch Oven',
        'name_ar' => 'وعاء طهي من الحديد الزهر',
        'slug' => 'enameled-cast-iron-dutch-oven',
        'sku' => 'DUTCH-001',
        'price' => 2500,
        'stock' => 15,
        'is_active' => true,
    ]);
});

test('guest cannot access checkout and is redirected to login', function () {
    $response = $this->get('/checkout');
    $response->assertRedirect('/login');

    $responseAr = $this->get('/ar/checkout');
    $responseAr->assertRedirect('/ar/login');
});

test('guest cannot process checkout and is redirected to login', function () {
    $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\PreventRequestForgery::class);

    $response = $this->post('/checkout', [
        'customer_name' => 'John Doe',
        'customer_email' => 'john@example.com',
        'customer_phone' => '+201012345678',
        'shipping_address' => 'Street 1, Building 2',
        'city' => 'Cairo',
        'governorate' => 'Cairo',
        'payment_method' => 'cod',
        'items' => [
            ['id' => 1, 'quantity' => 1]
        ]
    ]);

    $response->assertRedirect('/login');
});

test('guest on storefront does not see cart or wishlist nav triggers and sees sign in actions on product cards', function () {
    $product = Product::first();
    expect($product)->not->toBeNull();

    $response = $this->get('/products');
    $response->assertStatus(200);

    // Guest should not see cart or wishlist triggers in navbar
    $response->assertDontSee('id="nav-cart-trigger"', false);
    $response->assertDontSee('id="nav-wishlist-trigger"', false);

    // Guest should not see cart drawer markup
    $response->assertDontSee('id="cart-drawer"', false);
    $response->assertDontSee('id="wishlist-drawer"', false);

    // Guest should see sign in link on product card
    $response->assertSee('card-signin-btn', false);
});

test('guest on product detail page sees sign in prompt rather than add to bag', function () {
    $product = Product::first();
    expect($product)->not->toBeNull();

    $response = $this->get("/products/{$product->slug}");
    $response->assertStatus(200);

    // Guest should see the detail-guest-box
    $response->assertSee('detail-guest-box', false);
    $response->assertDontSee('id="page-add-cart-btn"', false);
});

test('authenticated customer can access checkout and sees cart and wishlist triggers', function () {
    $customerRole = Role::firstOrCreate(['name' => 'customer']);
    $user = User::factory()->create();
    $user->assignRole($customerRole);

    $product = Product::first();
    expect($product)->not->toBeNull();

    // Authenticated customer can view checkout
    $checkoutResponse = $this->actingAs($user)->get('/checkout');
    $checkoutResponse->assertStatus(200);

    // Authenticated customer sees cart & wishlist in navbar
    $productsResponse = $this->actingAs($user)->get('/products');
    $productsResponse->assertStatus(200);
    $productsResponse->assertSee('id="nav-cart-trigger"', false);
    $productsResponse->assertSee('id="nav-wishlist-trigger"', false);

    // Authenticated customer sees add to bag button on product page
    $detailResponse = $this->actingAs($user)->get("/products/{$product->slug}");
    $detailResponse->assertStatus(200);
    $detailResponse->assertSee('id="page-add-cart-btn"', false);
    $detailResponse->assertDontSee('detail-guest-box', false);
});
