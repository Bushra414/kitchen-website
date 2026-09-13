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

class AdminProfitAndHierarchyTest extends TestCase
{
    use RefreshDatabase;

    protected User $superAdmin;
    protected User $admin;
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
            'username' => 'owner',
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

        $this->category = Category::create([
            'slug' => 'cookware',
            'name_en' => 'Cookware',
            'name_ar' => 'أواني الطهي',
        ]);
    }

    public function test_product_model_calculates_profit_and_margins_correctly(): void
    {
        $product = Product::create([
            'name_en' => 'Cast Iron Skillet',
            'name_ar' => 'طاسة حديد زهر',
            'category_id' => $this->category->id,
            'purchase_price' => 200.00,
            'sale_price' => 350.00,
            'stock' => 10,
        ]);

        $this->assertEquals(350.00, $product->effective_price);
        $this->assertEquals(150.00, $product->profit_per_unit);
        $this->assertEquals(43, $product->profit_margin_percentage); // round((150/350)*100) = 43%
    }

    public function test_order_item_calculates_profit_correctly(): void
    {
        $product = Product::create([
            'name_en' => 'Chef Knife',
            'name_ar' => 'سكين شيف',
            'category_id' => $this->category->id,
            'purchase_price' => 100.00,
            'sale_price' => 300.00,
            'stock' => 10,
        ]);

        $order = Order::create([
            'customer_name' => 'Ahmed Ali',
            'customer_email' => 'ahmed@gmail.com',
            'customer_phone' => '+20100000000',
            'shipping_address' => 'Nasr City',
            'city' => 'Cairo',
            'subtotal' => 600.00,
            'total' => 600.00,
            'payment_status' => 'paid',
            'status' => 'delivered',
        ]);

        $item = OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'product_name_en' => $product->name_en,
            'product_name_ar' => $product->name_ar,
            'price' => 300.00,
            'quantity' => 2,
            'subtotal' => 600.00,
        ]);

        $this->assertEquals(200.00, $item->unit_profit); // 300 - 100 = 200
        $this->assertEquals(400.00, $item->profit); // 200 * 2 = 400
    }

    public function test_super_admin_can_access_dashboard_and_see_profit_split(): void
    {
        $response = $this->actingAs($this->superAdmin)->withSession(['locale' => 'en'])->get(route('admin.dashboard'));

        $response->assertStatus(200);
        $response->assertSee('✦ SUPER ADMIN');
        $response->assertSee('Admin Share (50%)');
        $response->assertSee('Super Admin Share (50%)');
        $response->assertSee('Admin Users');
    }

    public function test_regular_admin_can_access_dashboard_and_see_normal_profit_but_not_profit_split(): void
    {
        $response = $this->actingAs($this->admin)->withSession(['locale' => 'en'])->get(route('admin.dashboard'));

        $response->assertStatus(200);
        $response->assertSee("This Month&#039;s Profit", false);
        $response->assertDontSee('✦ SUPER ADMIN');
        $response->assertDontSee('Admin Share (50%)');
        $response->assertDontSee('Super Admin Share (50%)');
    }

    public function test_super_admin_can_manage_admin_users(): void
    {
        // 1. View users list
        $response = $this->actingAs($this->superAdmin)->get(route('admin.users.index'));
        $response->assertStatus(200);
        $response->assertSee('Regular Admin');

        // 2. Create new admin
        $postResponse = $this->actingAs($this->superAdmin)->post(route('admin.users.store'), [
            'name' => 'Sara Staff',
            'username' => 'sara_staff',
            'email' => 'sara@ebadah.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'admin',
        ]);
        $postResponse->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseHas('users', ['email' => 'sara@ebadah.com', 'username' => 'sara_staff']);

        $sara = User::where('email', 'sara@ebadah.com')->first();
        $this->assertTrue($sara->hasRole('admin'));

        // 3. Update admin
        $putResponse = $this->actingAs($this->superAdmin)->put(route('admin.users.update', $sara->id), [
            'name' => 'Sara Updated',
            'username' => 'sara_updated',
            'email' => 'sara@ebadah.com',
            'role' => 'super_admin',
        ]);
        $putResponse->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseHas('users', ['name' => 'Sara Updated', 'username' => 'sara_updated']);
        $this->assertTrue($sara->fresh()->hasRole('super_admin'));

        // 4. Delete admin
        $deleteResponse = $this->actingAs($this->superAdmin)->delete(route('admin.users.destroy', $sara->id));
        $deleteResponse->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseMissing('users', ['id' => $sara->id]);
    }

    public function test_regular_admin_is_forbidden_from_admin_users_management(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.users.index'));
        $response->assertStatus(403);

        $createResponse = $this->actingAs($this->admin)->get(route('admin.users.create'));
        $createResponse->assertStatus(403);
    }

    public function test_product_creation_and_update_with_purchase_price(): void
    {
        $response = $this->actingAs($this->superAdmin)->post(route('admin.products.store'), [
            'name_en' => 'Copper Saucepan',
            'name_ar' => 'قدر نحاسي',
            'category_id' => $this->category->id,
            'purchase_price' => 1200.00,
            'sale_price' => 2200.00,
            'stock' => 8,
        ]);

        $response->assertRedirect(route('admin.products.index'));
        $this->assertDatabaseHas('products', [
            'name_en' => 'Copper Saucepan',
            'purchase_price' => 1200.00,
            'sale_price' => 2200.00,
        ]);

        $product = Product::where('name_en', 'Copper Saucepan')->first();
        $this->assertEquals(1000.00, $product->profit_per_unit); // 2200 - 1200
    }

    public function test_products_table_shows_purchase_cost_and_unit_profit(): void
    {
        Product::create([
            'name_en' => 'Copper Saucepan',
            'name_ar' => 'قدر نحاسي',
            'category_id' => $this->category->id,
            'purchase_price' => 1200.00,
            'sale_price' => 2200.00,
            'stock' => 8,
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.products.index'));
        $response->assertStatus(200);
        $response->assertSee('2,200');
        $response->assertSee('1,200');
        $response->assertSee('1,000');
        $response->assertSee('45%'); // round((1000 / 2200) * 100) = 45%
    }

    public function test_super_admin_and_admin_login_redirect_to_admin_dashboard(): void
    {
        // 1. Super admin login with username
        $superAdminResponse = $this->post(route('login.post'), [
            'username' => 'owner',
            'password' => 'password123',
        ]);
        $superAdminResponse->assertRedirect(route('admin.dashboard'));

        // 2. Regular admin login with username
        $adminResponse = $this->post(route('login.post'), [
            'username' => 'admin',
            'password' => 'password123',
        ]);
        $adminResponse->assertRedirect(route('admin.dashboard'));

        // 3. Customer login redirects to /account
        $customer = User::create([
            'name' => 'Test Customer',
            'username' => 'testcustomer',
            'email' => 'customer@ebadah.com',
            'password' => Hash::make('password123'),
        ]);
        $customer->assignRole('customer');

        $customerResponse = $this->post(route('login.post'), [
            'username' => 'testcustomer',
            'password' => 'password123',
        ]);
        $customerResponse->assertRedirect(route('account'));
    }

    public function test_super_admin_visiting_account_redirects_to_admin_dashboard(): void
    {
        $response = $this->actingAs($this->superAdmin)->get(route('account'));
        $response->assertRedirect(route('admin.dashboard'));
    }

    public function test_product_active_status_can_be_toggled_off_and_on_in_admin(): void
    {
        $product = Product::create([
            'name_en' => 'Active Product',
            'name_ar' => 'منتج نشط',
            'category_id' => $this->category->id,
            'purchase_price' => 500,
            'sale_price' => 1000,
            'stock' => 10,
            'is_active' => true,
        ]);

        $this->assertTrue($product->is_active);

        // 1. Update product and uncheck is_active (browser sends no is_active key)
        $response = $this->actingAs($this->admin)->put(route('admin.products.update', $product->id), [
            'name_en' => 'Active Product Updated',
            'name_ar' => 'منتج نشط معدل',
            'category_id' => $this->category->id,
            'sale_price' => 1000,
            'stock' => 10,
            // 'is_active' is omitted by HTML form when unchecked
        ]);

        $response->assertRedirect(route('admin.products.index'));
        $product->refresh();
        $this->assertFalse($product->is_active);

        // 2. Update product and check is_active (browser sends is_active => 1)
        $response2 = $this->actingAs($this->admin)->put(route('admin.products.update', $product->id), [
            'name_en' => 'Active Product Updated',
            'name_ar' => 'منتج نشط معدل',
            'category_id' => $this->category->id,
            'sale_price' => 1000,
            'stock' => 10,
            'is_active' => '1',
        ]);

        $response2->assertRedirect(route('admin.products.index'));
        $product->refresh();
        $this->assertTrue($product->is_active);
    }
}

