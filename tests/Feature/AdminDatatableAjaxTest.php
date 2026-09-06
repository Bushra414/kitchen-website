<?php

use App\Models\Category;
use App\Models\Deal;
use App\Models\Order;
use App\Models\Product;
use App\Models\Promotion;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    $role = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
    $this->admin = User::factory()->create();
    $this->admin->assignRole($role);
});

test('admin products index returns html view for normal request and json for ajax', function () {
    $response = $this->actingAs($this->admin)->get(route('admin.products.index'));
    $response->assertStatus(200);
    $response->assertSee('Product Catalog');
    $response->assertSee('admin-table-container');

    $ajaxResponse = $this->actingAs($this->admin)
        ->withHeaders(['X-Requested-With' => 'XMLHttpRequest'])
        ->get(route('admin.products.index'));

    $ajaxResponse->assertStatus(200);
    $ajaxResponse->assertJsonStructure(['html', 'total']);
});

test('admin products filter query via ajax returns matching products and updated total', function () {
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

    Product::create([
        'category_id' => $cat->id,
        'name_en' => 'Stainless Steel Chef Knife',
        'name_ar' => 'سكين شيف استانلس ستيل',
        'slug' => 'stainless-steel-chef-knife',
        'sku' => 'KNIFE-001',
        'price' => 800,
        'stock' => 5,
        'is_active' => true,
    ]);

    $ajaxResponse = $this->actingAs($this->admin)
        ->withHeaders(['X-Requested-With' => 'XMLHttpRequest'])
        ->get(route('admin.products.index', ['q' => 'Dutch Oven']));

    $ajaxResponse->assertStatus(200);
    $data = $ajaxResponse->json();
    expect($data['total'])->toBe(1);
    expect($data['html'])->toContain('Enameled Cast Iron Dutch Oven');
    expect($data['html'])->not->toContain('Stainless Steel Chef Knife');
});

test('admin orders index returns html view for normal request and json for ajax', function () {
    $response = $this->actingAs($this->admin)->get(route('admin.orders.index'));
    $response->assertStatus(200);
    $response->assertSee('Customer Orders');
    $response->assertSee('admin-table-container');

    $ajaxResponse = $this->actingAs($this->admin)
        ->withHeaders(['X-Requested-With' => 'XMLHttpRequest'])
        ->get(route('admin.orders.index'));

    $ajaxResponse->assertStatus(200);
    $ajaxResponse->assertJsonStructure(['html', 'total']);
});

test('admin orders status filter via ajax returns matching count and records', function () {
    Order::create([
        'order_number' => 'ORD-1001',
        'customer_name' => 'Alice Smith',
        'customer_email' => 'alice@example.com',
        'customer_phone' => '01012345678',
        'shipping_address' => '123 Main St',
        'city' => 'Cairo',
        'governorate' => 'Cairo',
        'subtotal' => 1000,
        'total' => 1000,
        'status' => 'pending',
        'payment_status' => 'pending',
        'payment_method' => 'cod',
    ]);

    Order::create([
        'order_number' => 'ORD-1002',
        'customer_name' => 'Bob Jones',
        'customer_email' => 'bob@example.com',
        'customer_phone' => '01087654321',
        'shipping_address' => '456 Side St',
        'city' => 'Alexandria',
        'governorate' => 'Alexandria',
        'subtotal' => 2000,
        'total' => 2000,
        'status' => 'delivered',
        'payment_status' => 'paid',
        'payment_method' => 'card',
    ]);

    $ajaxResponse = $this->actingAs($this->admin)
        ->withHeaders(['X-Requested-With' => 'XMLHttpRequest'])
        ->get(route('admin.orders.index', ['status' => 'pending']));

    $ajaxResponse->assertStatus(200);
    $data = $ajaxResponse->json();
    expect($data['total'])->toBe(1);
    expect($data['html'])->toContain('ORD-1001');
    expect($data['html'])->not->toContain('ORD-1002');
});

test('admin categories index returns html view for normal request and json for ajax', function () {
    $response = $this->actingAs($this->admin)->get(route('admin.categories.index'));
    $response->assertStatus(200);
    $response->assertSee('Curated Store Divisions');
    $response->assertSee('admin-table-container');

    $ajaxResponse = $this->actingAs($this->admin)
        ->withHeaders(['X-Requested-With' => 'XMLHttpRequest'])
        ->get(route('admin.categories.index'));

    $ajaxResponse->assertStatus(200);
    $ajaxResponse->assertJsonStructure(['html', 'total']);
});

test('admin deals index returns html view for normal request and json for ajax', function () {
    $response = $this->actingAs($this->admin)->get(route('admin.deals.index'));
    $response->assertStatus(200);
    $response->assertSee('Campaign Deals');
    $response->assertSee('admin-table-container');

    $ajaxResponse = $this->actingAs($this->admin)
        ->withHeaders(['X-Requested-With' => 'XMLHttpRequest'])
        ->get(route('admin.deals.index'));

    $ajaxResponse->assertStatus(200);
    $ajaxResponse->assertJsonStructure(['html', 'total']);
});

test('admin promotions index returns html view for normal request and json for ajax', function () {
    $response = $this->actingAs($this->admin)->get(route('admin.promotions.index'));
    $response->assertStatus(200);
    $response->assertSee('Promotions &amp; Coupons', false);
    $response->assertSee('admin-table-container');

    $ajaxResponse = $this->actingAs($this->admin)
        ->withHeaders(['X-Requested-With' => 'XMLHttpRequest'])
        ->get(route('admin.promotions.index'));

    $ajaxResponse->assertStatus(200);
    $ajaxResponse->assertJsonStructure(['html', 'total']);
});
