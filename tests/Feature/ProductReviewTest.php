<?php

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductReview;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->adminRole = Role::firstOrCreate(['name' => 'admin']);
    $this->customerRole = Role::firstOrCreate(['name' => 'customer']);

    $this->customer = User::create([
        'name' => 'Sara Ahmed',
        'email' => 'sara@example.com',
        'password' => bcrypt('password'),
    ]);
    $this->customer->assignRole($this->customerRole);

    $this->admin = User::create([
        'name' => 'Admin User',
        'email' => 'admin@example.com',
        'password' => bcrypt('password'),
    ]);
    $this->admin->assignRole($this->adminRole);

    $this->product = Product::create([
        'name_en' => 'Japanese Santoku Knife',
        'name_ar' => 'سكين سانتوكو ياباني',
        'slug' => 'japanese-santoku-knife',
        'sku' => 'SKU-SANTOKU-01',
        'price' => 1850.00,
        'stock' => 15,
        'is_active' => true,
    ]);
});

test('guest cannot submit a review and is redirected to login', function () {
    $response = $this->post(route('reviews.store', $this->product->id), [
        'rating' => 5,
        'title' => 'Great knife',
        'comment' => 'Very sharp!',
    ]);

    $response->assertRedirect(route('login'));
    expect(ProductReview::count())->toBe(0);
});

test('authenticated customer can submit a 1 to 5 star rating and review', function () {
    $response = $this->actingAs($this->customer)->post(route('reviews.store', $this->product->id), [
        'rating' => 5,
        'title' => 'Magnificent balance',
        'comment' => 'Incredible precision and edge retention.',
    ]);

    $response->assertRedirect();
    
    $review = ProductReview::first();
    expect($review)->not->toBeNull()
        ->and($review->user_id)->toBe($this->customer->id)
        ->and($review->product_id)->toBe($this->product->id)
        ->and($review->rating)->toBe(5)
        ->and($review->title)->toBe('Magnificent balance')
        ->and($review->comment)->toBe('Incredible precision and edge retention.')
        ->and($review->is_verified_purchase)->toBeFalse(); // Not ordered yet

    // Product rating cache should update
    $this->product->refresh();
    expect((float) $this->product->rating)->toBe(5.0)
        ->and($this->product->review_count)->toBe(1);
});

test('verified purchase badge is assigned if customer purchased the product', function () {
    // Create an order for this customer with this product
    $order = Order::create([
        'user_id' => $this->customer->id,
        'order_number' => 'ORD-TEST-99',
        'customer_name' => $this->customer->name,
        'customer_email' => $this->customer->email,
        'customer_phone' => '01000000000',
        'shipping_address' => 'Cairo',
        'city' => 'Cairo',
        'subtotal' => 1850,
        'total' => 1850,
        'status' => 'delivered',
    ]);

    OrderItem::create([
        'order_id' => $order->id,
        'product_id' => $this->product->id,
        'product_name_en' => $this->product->name_en,
        'product_name_ar' => $this->product->name_ar,
        'sku' => $this->product->sku,
        'price' => 1850,
        'quantity' => 1,
        'subtotal' => 1850,
    ]);

    $this->actingAs($this->customer)->post(route('reviews.store', $this->product->id), [
        'rating' => 5,
        'title' => 'Verified Review',
        'comment' => 'Confirmed buyer review!',
    ]);

    $review = ProductReview::first();
    expect($review->is_verified_purchase)->toBeTrue()
        ->and($review->order_id)->toBe($order->id);
});

test('customer can update their existing review without creating duplicate', function () {
    $review = ProductReview::create([
        'user_id' => $this->customer->id,
        'product_id' => $this->product->id,
        'rating' => 3,
        'title' => 'Good',
        'comment' => 'Decent knife.',
    ]);

    $response = $this->actingAs($this->customer)->patch(route('reviews.update', $review->id), [
        'rating' => 4,
        'title' => 'Much Better Now',
        'comment' => 'After sharpening, it works wonderfully.',
    ]);

    $response->assertRedirect();
    expect(ProductReview::count())->toBe(1);

    $review->refresh();
    expect($review->rating)->toBe(4)
        ->and($review->title)->toBe('Much Better Now');

    $this->product->refresh();
    expect((float) $this->product->rating)->toBe(4.0);
});

test('customer can delete their own review', function () {
    $review = ProductReview::create([
        'user_id' => $this->customer->id,
        'product_id' => $this->product->id,
        'rating' => 5,
    ]);

    $response = $this->actingAs($this->customer)->delete(route('reviews.destroy', $review->id));
    $response->assertRedirect();

    expect(ProductReview::count())->toBe(0);
    $this->product->refresh();
    expect($this->product->review_count)->toBe(0)
        ->and((float) $this->product->rating)->toBe(0.0);
});

test('product detail page shows reviews and rating breakdown in English and Arabic', function () {
    ProductReview::create([
        'user_id' => $this->customer->id,
        'product_id' => $this->product->id,
        'rating' => 5,
        'title' => 'Top notch steel',
        'comment' => 'Superb chef tool.',
        'is_verified_purchase' => true,
    ]);

    // English route
    $responseEn = $this->get('/products/' . $this->product->slug);
    $responseEn->assertStatus(200);
    $responseEn->assertSee('Top notch steel');
    $responseEn->assertSee('Verified Purchase');
    $responseEn->assertSee('Client Reviews & Ratings');

    // Arabic route
    $responseAr = $this->get('/ar/products/' . $this->product->slug);
    $responseAr->assertStatus(200);
    $responseAr->assertSee('Top notch steel');
    $responseAr->assertSee('مشترٍ موثق');
    $responseAr->assertSee('آراء وتقييمات العملاء');
});

test('admin can view reviews datatable and delete inappropriate review', function () {
    $review = ProductReview::create([
        'user_id' => $this->customer->id,
        'product_id' => $this->product->id,
        'rating' => 1,
        'title' => 'Spam Title',
        'comment' => 'Spam comment text',
    ]);

    // Admin index view
    $response = $this->actingAs($this->admin)->get(route('admin.reviews.index'));
    $response->assertStatus(200);
    $response->assertSee('Spam Title');
    $response->assertSee('Sara Ahmed');

    // Admin AJAX Datatable
    $ajaxResponse = $this->actingAs($this->admin)->get(route('admin.reviews.index'), [
        'X-Requested-With' => 'XMLHttpRequest',
    ]);
    $ajaxResponse->assertStatus(200);
    $ajaxResponse->assertJsonStructure(['html', 'total']);

    // Admin Delete review
    $delResponse = $this->actingAs($this->admin)->delete(route('admin.reviews.destroy', $review->id));
    $delResponse->assertRedirect();
    expect(ProductReview::count())->toBe(0);
});
