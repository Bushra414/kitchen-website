<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ReportsAndErrorPagesTest extends TestCase
{
    use RefreshDatabase;

    protected User $superAdmin;
    protected User $admin;
    protected User $customer;
    protected Category $category;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\PreventRequestForgery::class]);

        Role::firstOrCreate(['name' => 'super_admin']);
        Role::firstOrCreate(['name' => 'admin']);
        Role::firstOrCreate(['name' => 'customer']);

        $this->superAdmin = User::create([
            'name' => 'Super Admin',
            'username' => 'superadmin',
            'email' => 'superadmin@ebadah.com',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
        ]);
        $this->superAdmin->assignRole('super_admin');

        $this->admin = User::create([
            'name' => 'Regular Admin',
            'username' => 'admin',
            'email' => 'admin@ebadah.com',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
        ]);
        $this->admin->assignRole('admin');

        $this->customer = User::create([
            'name' => 'Customer User',
            'username' => 'customer',
            'email' => 'customer@ebadah.com',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
        ]);
        $this->customer->assignRole('customer');

        $this->category = Category::create([
            'slug' => 'culinary-tools',
            'name_en' => 'Culinary Tools',
            'name_ar' => 'أدوات المطبخ',
        ]);
    }

    public function test_404_error_page_renders_with_custom_brand_layout_in_production(): void
    {
        $this->app['env'] = 'production';
        config(['app.env' => 'production']);

        $response = $this->get('/non-existent-culinary-route-404');
        $response->assertStatus(404);
        $response->assertViewIs('errors.404');
        $response->assertSee('ERROR 404', false);
    }

    public function test_welcome_page_renders_category_bento_without_array_errors(): void
    {
        $responseEn = $this->get('/en');
        $responseEn->assertStatus(200);
        $responseEn->assertSee('Culinary Tools');

        $responseAr = $this->get('/');
        $responseAr->assertStatus(200);
        $responseAr->assertSee('أدوات المطبخ');
    }

    public function test_non_production_mode_does_not_render_custom_production_view(): void
    {
        $this->app['env'] = 'local';
        config(['app.env' => 'local', 'app.debug' => true]);

        $response = $this->get('/non-existent-culinary-route-404');
        $response->assertStatus(404);
        // In local mode, should not render errors.404
        $this->assertFalse($response->original instanceof \Illuminate\View\View && $response->original->name() === 'errors.404');
    }

    public function test_admin_reports_is_accessible_to_regular_admin(): void
    {
        $product = Product::create([
            'name_en' => 'Chef Knife 20cm',
            'name_ar' => 'سكين شيف ٢٠ سم',
            'category_id' => $this->category->id,
            'purchase_price' => 500,
            'price' => 1200,
            'stock' => 20,
            'is_active' => true,
        ]);

        $order = Order::create([
            'order_number' => 'ORD-TEST-001',
            'user_id' => $this->customer->id,
            'customer_name' => 'Sara Ahmed',
            'customer_email' => 'sara@example.com',
            'customer_phone' => '01000000001',
            'shipping_address' => 'Zamalek, Cairo',
            'city' => 'Cairo',
            'subtotal' => 1200,
            'shipping_cost' => 50,
            'discount' => 100,
            'total' => 1150,
            'status' => 'delivered',
            'payment_method' => 'card',
            'payment_status' => 'paid',
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'product_name_en' => $product->name_en,
            'product_name_ar' => $product->name_ar,
            'sku' => $product->sku,
            'price' => 1200,
            'quantity' => 1,
            'subtotal' => 1200,
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.reports.index'));
        $response->assertStatus(200);
        $response->assertViewIs('admin.reports.index');
        $response->assertViewHas('totalRevenue');
        $response->assertViewHas('netProfit');
        $response->assertViewHas('adminShare');
        $response->assertViewHas('superAdminShare');
        $response->assertSee('EGP 1,150.00'); // Total revenue
    }

    public function test_admin_reports_is_accessible_to_super_admin(): void
    {
        $response = $this->actingAs($this->superAdmin)->get(route('admin.reports.index'));
        $response->assertStatus(200);
        $response->assertViewIs('admin.reports.index');
    }

    public function test_admin_reports_supports_period_filtering(): void
    {
        $responseToday = $this->actingAs($this->admin)->get(route('admin.reports.index', ['period' => 'today']));
        $responseToday->assertStatus(200);

        $responseWeek = $this->actingAs($this->admin)->get(route('admin.reports.index', ['period' => 'this_week']));
        $responseWeek->assertStatus(200);

        $responseCustom = $this->actingAs($this->admin)->get(route('admin.reports.index', [
            'period' => 'custom',
            'start_date' => now()->subDays(5)->format('Y-m-d'),
            'end_date' => now()->format('Y-m-d'),
        ]));
        $responseCustom->assertStatus(200);
    }

    public function test_product_soft_delete_trash_restore_and_force_delete(): void
    {
        $product = Product::create([
            'name_en' => 'Copper Saucepan',
            'name_ar' => 'قدر نحاسي',
            'category_id' => $this->category->id,
            'purchase_price' => 800,
            'price' => 1500,
            'stock' => 10,
            'is_active' => true,
        ]);

        $this->assertDatabaseHas('products', ['id' => $product->id, 'deleted_at' => null]);

        // 1. Soft delete
        $deleteResponse = $this->actingAs($this->admin)->delete(route('admin.products.destroy', $product->id));
        $deleteResponse->assertRedirect(route('admin.products.index'));

        $this->assertSoftDeleted('products', ['id' => $product->id]);

        // 2. View in trash
        $trashResponse = $this->actingAs($this->admin)->get(route('admin.products.index', ['status' => 'trashed']));
        $trashResponse->assertStatus(200);
        $trashResponse->assertSee('Copper Saucepan');

        // 3. Restore
        $restoreResponse = $this->actingAs($this->admin)->patch(route('admin.products.restore', $product->id));
        $restoreResponse->assertRedirect(route('admin.products.index', ['status' => 'trashed']));

        $this->assertDatabaseHas('products', ['id' => $product->id, 'deleted_at' => null]);

        // 4. Soft delete again and force delete
        $product->delete();
        $this->assertSoftDeleted('products', ['id' => $product->id]);

        $forceDeleteResponse = $this->actingAs($this->admin)->delete(route('admin.products.force-delete', $product->id));
        $forceDeleteResponse->assertRedirect(route('admin.products.index', ['status' => 'trashed']));

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }
}
