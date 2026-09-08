<?php

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductReview;
use App\Models\SupportTicket;
use App\Models\User;
use App\Models\UserAddress;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->adminRole = Role::firstOrCreate(['name' => 'admin']);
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

    $this->admin = User::create([
        'name' => 'Admin Boss',
        'email' => "boss_{$rand}@example.com",
        'password' => bcrypt('Password123!'),
    ]);
    $this->product = Product::create([
        'name_en' => 'Heritage Cast Iron Dutch Oven (28cm / 5.5L)',
        'name_ar' => 'حلة حديد زهر فرنسية كلاسيكية',
        'slug' => "heritage-cast-iron-dutch-oven-{$rand}",
        'sku' => "MC-CO-{$rand}",
        'price' => 4250.00,
        'stock' => 10,
        'is_active' => true,
    ]);

    $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);
});




test('guest cannot access customer account page and is redirected to login', function () {
    $response = $this->get(route('account'));
    $response->assertRedirect(route('login'));
});

test('authenticated customer can view account dashboard and orders', function () {
    $order = Order::create([
        'user_id' => $this->customer->id,
        'order_number' => 'MC-2026-TEST1',
        'customer_name' => $this->customer->name,
        'customer_email' => $this->customer->email,
        'customer_phone' => $this->customer->phone,
        'shipping_address' => '15 Garden City St',
        'city' => 'Cairo',
        'governorate' => 'Cairo',
        'subtotal' => 4250.00,
        'discount' => 0.00,
        'shipping_fee' => 0.00,
        'total' => 4250.00,
        'payment_method' => 'cod',
        'payment_status' => 'pending',
        'status' => 'pending',
    ]);

    OrderItem::create([
        'order_id' => $order->id,
        'product_id' => $this->product->id,
        'product_name_en' => $this->product->name_en,
        'product_name_ar' => $this->product->name_ar,
        'sku' => $this->product->sku,
        'price' => 4250.00,
        'quantity' => 1,
        'subtotal' => 4250.00,
        'image' => $this->product->image_url,
    ]);

    $response = $this->actingAs($this->customer)->get(route('account'));
    $response->assertOk();
    $response->assertSee('MC-2026-TEST1');
    $response->assertSee('Heritage Cast Iron Dutch Oven');
    $response->assertDontSee('@media (min-width: 1024px)'); // Ensure no leaked CSS
});

test('customer can cancel order only when status is pending', function () {
    $order = Order::create([
        'user_id' => $this->customer->id,
        'order_number' => 'MC-2026-CAN1',
        'customer_name' => $this->customer->name,
        'customer_email' => $this->customer->email,
        'customer_phone' => $this->customer->phone,
        'shipping_address' => '15 Garden City St',
        'city' => 'Cairo',
        'governorate' => 'Cairo',
        'subtotal' => 4250.00,
        'total' => 4250.00,
        'status' => 'pending',
    ]);

    // Cancel pending order
    $response = $this->actingAs($this->customer)->post(route('account.orders.cancel', $order->id), [
        'reason' => 'Changed my mind'
    ]);

    $response->assertRedirect();
    expect($order->fresh()->status)->toBe('cancelled');
    expect($order->fresh()->cancelled_at)->not->toBeNull();

    // Now try to cancel after it's confirmed or shipped
    $shippedOrder = Order::create([
        'user_id' => $this->customer->id,
        'order_number' => 'MC-2026-SHIP1',
        'customer_name' => $this->customer->name,
        'customer_email' => $this->customer->email,
        'customer_phone' => $this->customer->phone,
        'shipping_address' => '15 Garden City St',
        'city' => 'Cairo',
        'governorate' => 'Cairo',
        'subtotal' => 4250.00,
        'total' => 4250.00,
        'status' => 'shipped',
    ]);

    $failResponse = $this->actingAs($this->customer)->post(route('account.orders.cancel', $shippedOrder->id));
    $failResponse->assertSessionHas('error');
    expect($shippedOrder->fresh()->status)->toBe('shipped');
});

test('customer address book supports adding, updating, and setting defaults', function () {
    // 1. Add Address
    $response = $this->actingAs($this->customer)->post(route('account.addresses.store'), [
        'label' => 'home',
        'recipient_name' => 'Tarek Mansour',
        'phone' => '+201012345678',
        'address_line' => 'Building 44, El Nozha St',
        'city' => 'Heliopolis, Cairo',
        'is_default_shipping' => 1,
    ]);

    $response->assertRedirect();
    $address = UserAddress::where('user_id', $this->customer->id)->first();
    expect($address)->not->toBeNull();
    expect($address->is_default_shipping)->toBeTrue();

    // 2. Add Second Address
    $this->actingAs($this->customer)->post(route('account.addresses.store'), [
        'label' => 'office',
        'recipient_name' => 'Tarek Office',
        'phone' => '+201098765432',
        'address_line' => 'Floor 8, Nile City Towers',
        'city' => 'Zamalek, Cairo',
        'is_default_shipping' => 1,
    ]);

    expect($address->fresh()->is_default_shipping)->toBeFalse();
    $secondAddress = UserAddress::where('user_id', $this->customer->id)->where('label', 'office')->first();
    expect($secondAddress->is_default_shipping)->toBeTrue();
});

test('customer can submit support ticket linked to an order', function () {
    $order = Order::create([
        'user_id' => $this->customer->id,
        'order_number' => 'MC-2026-SUP1',
        'customer_name' => $this->customer->name,
        'customer_email' => $this->customer->email,
        'customer_phone' => $this->customer->phone,
        'shipping_address' => '15 Garden City St',
        'city' => 'Cairo',
        'governorate' => 'Cairo',
        'subtotal' => 4250.00,
        'total' => 4250.00,
        'status' => 'confirmed',
    ]);

    $response = $this->actingAs($this->customer)->post(route('account.support.store'), [
        'order_id' => $order->id,
        'category' => 'delivery',
        'subject' => 'Delivery time confirmation',
        'message' => 'Can you please deliver after 4 PM?',
    ]);

    $response->assertRedirect();
    $ticket = SupportTicket::where('user_id', $this->customer->id)->first();
    expect($ticket)->not->toBeNull();
    expect($ticket->order_id)->toBe($order->id);
    expect($ticket->ticket_number)->toStartWith('TK-');
});

test('customer can rate a product via ajax and receive json response', function () {
    $response = $this->actingAs($this->customer)->postJson(route('reviews.store', $this->product->id), [
        'rating' => 5,
        'comment' => 'Exceptional cast iron quality.',
    ]);

    $response->assertOk();
    $response->assertJson(['success' => true]);

    $review = ProductReview::where('product_id', $this->product->id)->where('user_id', $this->customer->id)->first();
    expect($review)->not->toBeNull();
    expect($review->rating)->toBe(5);
});

test('order invoice renders transparent math calculation and line items', function () {
    $order = Order::create([
        'user_id' => $this->customer->id,
        'order_number' => 'MC-2026-INV1',
        'customer_name' => $this->customer->name,
        'customer_email' => $this->customer->email,
        'customer_phone' => $this->customer->phone,
        'shipping_address' => '15 Garden City St',
        'city' => 'Cairo',
        'governorate' => 'Cairo',
        'subtotal' => 6900.00,
        'discount' => 690.00,
        'shipping_fee' => 0.00,
        'total' => 6210.00,
        'payment_method' => 'card',
        'payment_status' => 'paid',
        'status' => 'confirmed',
    ]);

    $response = $this->actingAs($this->customer)->get(route('account.orders.invoice', $order->id));
    $response->assertOk();
    $response->assertSee('MC-2026-INV1');
    $response->assertSee('6,900.00');
    $response->assertSee('-EGP 690.00');
    $response->assertSee('6,210.00');
});
