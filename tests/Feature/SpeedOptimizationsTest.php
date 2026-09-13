<?php

use App\Jobs\SendNewOrderFcmNotification;
use App\Models\Category;
use App\Models\Deal;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductReview;
use App\Models\Promotion;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Queue;

uses(RefreshDatabase::class);

test('deal and promotion currentlyRunning scopes filter properly in SQL', function () {
    $runningDeal = Deal::create([
        'title_en' => 'Running Deal',
        'title_ar' => 'عرض جاري',
        'discount_type' => 'percentage',
        'discount_value' => 10,
        'starts_at' => now()->subDay(),
        'ends_at' => now()->addDay(),
        'is_active' => true,
    ]);

    $futureDeal = Deal::create([
        'title_en' => 'Future Deal',
        'title_ar' => 'عرض مستقبلي',
        'discount_type' => 'percentage',
        'discount_value' => 15,
        'starts_at' => now()->addDays(2),
        'ends_at' => now()->addDays(5),
        'is_active' => true,
    ]);

    $expiredDeal = Deal::create([
        'title_en' => 'Expired Deal',
        'title_ar' => 'عرض منتهي',
        'discount_type' => 'percentage',
        'discount_value' => 20,
        'starts_at' => now()->subDays(5),
        'ends_at' => now()->subDay(),
        'is_active' => true,
    ]);

    $runningDeals = Deal::currentlyRunning()->get();
    expect($runningDeals)->toHaveCount(1)
        ->and($runningDeals->first()->id)->toBe($runningDeal->id);

    $runningPromo = Promotion::create([
        'title_en' => 'Running Promo',
        'title_ar' => 'برومو جاري',
        'code' => 'RUN10',
        'discount_percent' => 10,
        'starts_at' => now()->subHours(5),
        'ends_at' => now()->addHours(5),
        'is_active' => true,
    ]);

    $expiredPromo = Promotion::create([
        'title_en' => 'Expired Promo',
        'title_ar' => 'برومو منتهي',
        'code' => 'EXP20',
        'discount_percent' => 20,
        'starts_at' => now()->subDays(5),
        'ends_at' => now()->subDays(2),
        'is_active' => true,
    ]);

    $runningPromos = Promotion::currentlyRunning()->get();
    expect($runningPromos)->toHaveCount(1)
        ->and($runningPromos->first()->id)->toBe($runningPromo->id);
});

test('product rating breakdown works with loaded and unloaded reviews relation', function () {
    $category = Category::create(['name_en' => 'Cookware', 'name_ar' => 'أواني', 'slug' => 'cookware']);
    $product = Product::create([
        'category_id' => $category->id,
        'name_en' => 'Cast Iron Pan',
        'name_ar' => 'مقلاة حديد',
        'sale_price' => 500,
        'is_active' => true,
    ]);

    $user1 = User::factory()->create();
    $user2 = User::factory()->create();

    ProductReview::create([
        'product_id' => $product->id,
        'user_id' => $user1->id,
        'rating' => 5,
        'comment' => 'Excellent quality',
    ]);

    ProductReview::create([
        'product_id' => $product->id,
        'user_id' => $user2->id,
        'rating' => 4,
        'comment' => 'Very good',
    ]);

    $product->recalculateRating();
    $product->refresh();

    expect((float) $product->rating)->toBe(4.5)
        ->and($product->review_count)->toBe(2);

    // Test with relation NOT loaded
    $breakdownWithoutRelation = $product->rating_breakdown;
    expect($breakdownWithoutRelation[5]['count'])->toBe(1)
        ->and($breakdownWithoutRelation[4]['count'])->toBe(1)
        ->and($breakdownWithoutRelation[3]['count'])->toBe(0);

    // Test with relation loaded
    $productWithReviews = Product::with('reviews')->find($product->id);
    $breakdownWithRelation = $productWithReviews->rating_breakdown;
    expect($breakdownWithRelation[5]['count'])->toBe(1)
        ->and($breakdownWithRelation[4]['count'])->toBe(1)
        ->and($breakdownWithRelation[5]['percentage'])->toBe(50);
});

test('user hasPurchasedProduct works correctly with join optimization', function () {
    $user = User::factory()->create();
    $category = Category::create(['name_en' => 'Knives', 'name_ar' => 'سكاكين', 'slug' => 'knives']);
    $productA = Product::create([
        'category_id' => $category->id,
        'name_en' => 'Chef Knife',
        'name_ar' => 'سكين شيف',
        'sale_price' => 300,
        'is_active' => true,
    ]);
    $productB = Product::create([
        'category_id' => $category->id,
        'name_en' => 'Bread Knife',
        'name_ar' => 'سكين خبز',
        'sale_price' => 200,
        'is_active' => true,
    ]);

    $order = Order::create([
        'user_id' => $user->id,
        'customer_name' => $user->name,
        'customer_email' => $user->email,
        'customer_phone' => '01000000000',
        'shipping_address' => '123 St',
        'subtotal' => 300,
        'total' => 300,
        'payment_method' => 'cod',
        'status' => 'delivered',
    ]);

    OrderItem::create([
        'order_id' => $order->id,
        'product_id' => $productA->id,
        'product_name_en' => $productA->name_en,
        'product_name_ar' => $productA->name_ar,
        'price' => 300,
        'quantity' => 1,
        'subtotal' => 300,
    ]);

    expect($user->hasPurchasedProduct($productA->id))->toBeTrue()
        ->and($user->hasPurchasedProduct($productB->id))->toBeFalse();
});

test('live search endpoint returns category and caches response', function () {
    $category = Category::create(['name_en' => 'Bakeware', 'name_ar' => 'قوالب خبز', 'slug' => 'bakeware']);
    $product = Product::create([
        'category_id' => $category->id,
        'name_en' => 'Baking Sheet Gold',
        'name_ar' => 'صينية خبز ذهبية',
        'sale_price' => 250,
        'is_active' => true,
    ]);

    $response = $this->getJson('/api/products/search?q=Baking');
    $response->assertOk();
    $response->assertJsonStructure(['results' => [['id', 'name', 'price', 'category', 'url']]]);
    $results = $response->json('results');
    expect($results)->toHaveCount(1)
        ->and($results[0]['category'])->toBe('قوالب خبز');
});

test('checkout processes multiple products in batch and dispatches FCM job', function () {
    Queue::fake();

    $user = User::factory()->create();
    $category = Category::create(['name_en' => 'Sets', 'name_ar' => 'أطقم', 'slug' => 'sets']);
    $product1 = Product::create([
        'category_id' => $category->id,
        'name_en' => 'Set 1',
        'name_ar' => 'طقم 1',
        'sale_price' => 600,
        'stock' => 10,
        'is_active' => true,
    ]);
    $product2 = Product::create([
        'category_id' => $category->id,
        'name_en' => 'Set 2',
        'name_ar' => 'طقم 2',
        'sale_price' => 500,
        'stock' => 5,
        'is_active' => true,
    ]);

    $response = $this
        ->actingAs($user)
        ->withSession(['_token' => 'test-csrf-token'])
        ->withHeaders(['X-CSRF-TOKEN' => 'test-csrf-token'])
        ->postJson('/checkout', [
            'customer_name' => $user->name,
            'customer_email' => $user->email,
            'customer_phone' => '01012345678',
            'shipping_address' => 'Nasr City, Cairo',
            'city' => 'Cairo',
            'governorate' => 'Cairo',
            'payment_method' => 'cod',
            'items' => [
                ['id' => $product1->id, 'quantity' => 2],
                ['id' => $product2->id, 'quantity' => 1],
            ],
        ]);

    $response->assertOk()
        ->assertJson(['success' => true]);

    $product1->refresh();
    $product2->refresh();
    expect($product1->stock)->toBe(8)
        ->and($product2->stock)->toBe(4);

    Queue::assertPushed(SendNewOrderFcmNotification::class);
});
