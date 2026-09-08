<?php

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->customerRole = Role::firstOrCreate(['name' => 'customer']);

    $rand = \Illuminate\Support\Str::random(6);
    $this->customer = User::create([
        'name' => 'Tarek Mansour',
        'email' => "tarek_{$rand}@example.com",
        'password' => bcrypt('Password123!'),
        'phone' => '+201012345678',
        'city' => 'Cairo',
        'address' => '15 Garden City St',
    ]);
    $this->customer->assignRole($this->customerRole);

    $this->productA = Product::create([
        'name_en' => 'Heritage Cast Iron Dutch Oven (28cm / 5.5L)',
        'name_ar' => 'حلة حديد زهر فرنسية كلاسيكية',
        'slug' => "heritage-dutch-oven-{$rand}",
        'sku' => "MC-CO-{$rand}",
        'price' => 4250.00,
        'stock' => 10,
        'is_active' => true,
    ]);

    $this->productB = Product::create([
        'name_en' => 'Marvel Cross-Functional Kitchen Baker',
        'name_ar' => 'قالب خَبز متعدد الاستخدامات',
        'slug' => "marvel-kitchen-baker-{$rand}",
        'sku' => "MC-BK-{$rand}",
        'price' => 8199.00,
        'stock' => 5,
        'is_active' => true,
    ]);

    $this->inactiveProduct = Product::create([
        'name_en' => 'Old Discontinued Pot',
        'name_ar' => 'وعاء قديم ملغي',
        'slug' => "discontinued-pot-{$rand}",
        'sku' => "MC-DIS-{$rand}",
        'price' => 189.00,
        'stock' => 0,
        'is_active' => false,
    ]);

    $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);
});

test('cart sync endpoint validates items against database and filters out invalid or inactive products', function () {
    $rawItems = [
        ['id' => $this->productA->id, 'quantity' => 2, 'price' => '$189'], // unparsed price in client payload
        ['id' => $this->productB->id, 'quantity' => 1],
        ['id' => $this->inactiveProduct->id, 'quantity' => 1], // Inactive & stock 0 -> should be filtered
        ['id' => 999999, 'quantity' => 3], // Non-existent product -> should be filtered
    ];

    $response = $this->actingAs($this->customer)->postJson('/api/cart/sync', [
        'items' => $rawItems
    ]);

    $response->assertOk();
    $data = $response->json();

    expect($data['success'])->toBeTrue();
    expect($data['items'])->toHaveCount(2); // Only productA and productB
    expect($data['count'])->toBe(3); // 2 of productA + 1 of productB

    // Prices must be authoritative from database
    expect($data['items'][0]['price'])->toEqual(4250.0);
    expect($data['items'][1]['price'])->toEqual(8199.0);

    // Subtotal = (4250 * 2) + (8199 * 1) = 8500 + 8199 = 16699
    expect($data['subtotal'])->toEqual(16699.0);
    expect($data['shipping_fee'])->toEqual(0.0); // Free shipping over 1000 EGP
    expect($data['total'])->toEqual(16699.0);
});

test('customer can remove an individual item from cart via api', function () {
    // Put items in session cart
    session(['cart' => [
        ['id' => $this->productA->id, 'quantity' => 1, 'price' => 4250.00],
        ['id' => $this->productB->id, 'quantity' => 1, 'price' => 8199.00],
    ]]);

    $response = $this->actingAs($this->customer)->postJson("/api/cart/item/{$this->productA->id}/remove");
    $response->assertOk();

    $data = $response->json();
    expect($data['items'])->toHaveCount(1);
    expect($data['items'][0]['id'])->toBe($this->productB->id);
    expect($data['subtotal'])->toEqual(8199.0);
});

test('customer can clear all cart items at once', function () {
    session(['cart' => [
        ['id' => $this->productA->id, 'quantity' => 1, 'price' => 4250.00],
    ]]);

    $response = $this->actingAs($this->customer)->postJson('/api/cart/clear');
    $response->assertOk();

    $data = $response->json();
    expect($data['success'])->toBeTrue();
    expect($data['items'])->toHaveCount(0);
    expect($data['count'])->toBe(0);
    expect($data['subtotal'])->toBe(0);
});

test('customer can checkout with cash on delivery and server calculates authoritative totals', function () {
    $response = $this->actingAs($this->customer)->post(route('checkout.process'), [
        'customer_name' => 'Tarek Mansour',
        'customer_email' => $this->customer->email,
        'customer_phone' => '+201012345678',
        'shipping_address' => '15 Garden City St',
        'city' => 'Cairo',
        'governorate' => 'Cairo',
        'payment_method' => 'cod',
        'items' => [
            ['id' => $this->productA->id, 'quantity' => 1],
            ['id' => $this->productB->id, 'quantity' => 1],
        ],
        'notes' => 'Ring bell twice',
    ]);

    $order = Order::where('customer_email', $this->customer->email)->latest()->first();
    expect($order)->not->toBeNull();
    expect($order->payment_method)->toBe('cod');
    expect($order->payment_status)->toBe('pending');
    expect($order->status)->toBe('pending');
    expect((float)$order->subtotal)->toBe(12449.00); // 4250 + 8199
    expect((float)$order->total)->toBe(12449.00);
    expect($order->items)->toHaveCount(2);

    // Stock should be decremented
    expect($this->productA->fresh()->stock)->toBe(9);
    expect($this->productB->fresh()->stock)->toBe(4);

    // Session cart must be cleared
    expect(session('cart'))->toBeNull();
});

test('checkout fails if payment method is not cod or if cart is empty', function () {
    // 1. Invalid payment method
    $response = $this->actingAs($this->customer)->post(route('checkout.process'), [
        'customer_name' => 'Tarek Mansour',
        'customer_email' => $this->customer->email,
        'customer_phone' => '+201012345678',
        'shipping_address' => '15 Garden City St',
        'city' => 'Cairo',
        'governorate' => 'Cairo',
        'payment_method' => 'card', // card is disabled
        'items' => [
            ['id' => $this->productA->id, 'quantity' => 1],
        ],
    ]);

    $response->assertSessionHasErrors('payment_method');

    // 2. Empty items
    $emptyResponse = $this->actingAs($this->customer)->post(route('checkout.process'), [
        'customer_name' => 'Tarek Mansour',
        'customer_email' => $this->customer->email,
        'customer_phone' => '+201012345678',
        'shipping_address' => '15 Garden City St',
        'city' => 'Cairo',
        'governorate' => 'Cairo',
        'payment_method' => 'cod',
        'items' => [],
    ]);

    $emptyResponse->assertSessionHasErrors('items');
});

test('logout clears cart from session', function () {
    session(['cart' => [
        ['id' => $this->productA->id, 'quantity' => 1, 'price' => 4250.00],
    ]]);

    $response = $this->actingAs($this->customer)->post(route('logout'));
    $response->assertRedirect(route('home'));
    expect(session('cart'))->toBeNull();
});
