<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\FcmToken;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use App\Services\FcmService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class SecurityAndPerformanceAuditTest extends TestCase
{
    use RefreshDatabase;

    protected User $superAdmin;
    protected User $admin;
    protected User $customerA;
    protected User $customerB;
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
            'email' => 'superadmin@ebadah.com',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
        ]);
        $this->superAdmin->assignRole('super_admin');

        $this->admin = User::create([
            'name' => 'Regular Admin',
            'email' => 'admin@ebadah.com',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
        ]);
        $this->admin->assignRole('admin');

        $this->customerA = User::create([
            'name' => 'Customer A',
            'email' => 'customera@ebadah.com',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
        ]);
        $this->customerA->assignRole('customer');

        $this->customerB = User::create([
            'name' => 'Customer B',
            'email' => 'customerb@ebadah.com',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
        ]);
        $this->customerB->assignRole('customer');

        $this->category = Category::create([
            'slug' => 'cookware',
            'name_en' => 'Cookware',
            'name_ar' => 'أواني الطهي',
        ]);
    }

    public function test_login_page_does_not_expose_demo_credentials(): void
    {
        $response = $this->get(route('login'));

        $response->assertStatus(200);
        $response->assertDontSee('Quick Demo Accounts');
        $response->assertDontSee('admin@ebadah.com');
        $response->assertDontSee('customer@ebadah.com');
        $response->assertDontSee('password123');
    }

    public function test_order_confirmation_page_prevents_idor(): void
    {
        $orderA = Order::create([
            'user_id' => $this->customerA->id,
            'order_number' => 'MC-2026-TESTA',
            'customer_name' => 'Customer A',
            'customer_email' => 'customera@ebadah.com',
            'customer_phone' => '+20100000001',
            'shipping_address' => 'Nasr City',
            'city' => 'Cairo',
            'subtotal' => 500.00,
            'total' => 500.00,
            'payment_status' => 'pending',
            'status' => 'pending',
        ]);

        // Customer B cannot view Customer A's order receipt
        $responseForbidden = $this->actingAs($this->customerB)
            ->get(route('checkout.confirmed', $orderA->order_number));
        $responseForbidden->assertStatus(403);

        // Anonymous user without session cannot view Customer A's order receipt
        $responseAnon = $this->get(route('checkout.confirmed', $orderA->order_number));
        $responseAnon->assertStatus(403);

        // Owner (Customer A) can view their order receipt
        $responseOwner = $this->actingAs($this->customerA)
            ->get(route('checkout.confirmed', $orderA->order_number));
        $responseOwner->assertStatus(200);

        // Admin can view the order receipt
        $responseAdmin = $this->actingAs($this->admin)
            ->get(route('checkout.confirmed', $orderA->order_number));
        $responseAdmin->assertStatus(200);
    }

    public function test_guest_without_auth_is_redirected_from_checkout_confirmation(): void
    {
        $order = Order::create([
            'user_id' => $this->customerA->id,
            'order_number' => 'MC-2026-GUEST1',
            'customer_name' => 'Customer A',
            'customer_email' => 'customera@ebadah.com',
            'customer_phone' => '+20100000002',
            'shipping_address' => 'Zamalek',
            'city' => 'Cairo',
            'subtotal' => 300.00,
            'total' => 300.00,
            'payment_status' => 'pending',
            'status' => 'pending',
        ]);

        // Unauthenticated visitor is redirected to login by the route middleware
        $response = $this->get(route('checkout.confirmed', $order->order_number));
        $response->assertRedirect(route('login'));
    }

    public function test_fcm_service_includes_super_admin_in_admin_notifications(): void
    {
        FcmToken::query()->delete();

        $superAdminToken = 'super_admin_fcm_token_123';
        $adminToken = 'admin_fcm_token_456';

        FcmToken::create([
            'user_id' => $this->superAdmin->id,
            'token' => $superAdminToken,
            'token_hash' => hash('sha256', $superAdminToken),
            'device_type' => 'desktop',
        ]);

        FcmToken::create([
            'user_id' => $this->admin->id,
            'token' => $adminToken,
            'token_hash' => hash('sha256', $adminToken),
            'device_type' => 'desktop',
        ]);

        // Mock sendToToken to verify it targets both tokens
        $fcmService = new class extends FcmService {
            public array $sentTokens = [];
            public function sendToToken(string $token, string $title, string $body, array $data = [], ?string $icon = null, ?string $clickUrl = null): bool
            {
                $this->sentTokens[] = $token;
                return true;
            }
        };

        $sentCount = $fcmService->sendToAdmins('Order Alert', 'New order placed');

        $this->assertContains('super_admin_fcm_token_123', $fcmService->sentTokens);
        $this->assertContains('admin_fcm_token_456', $fcmService->sentTokens);
        $this->assertEquals(2, $sentCount);
    }

    public function test_dashboard_sql_profit_calculation(): void
    {
        $product = Product::create([
            'name_en' => 'Stainless Steel Pot',
            'name_ar' => 'حلة استانلس ستيل',
            'category_id' => $this->category->id,
            'purchase_price' => 150.00,
            'sale_price' => 450.00,
            'stock' => 20,
        ]);

        $order = Order::create([
            'user_id' => $this->customerA->id,
            'order_number' => 'MC-2026-PROFIT1',
            'customer_name' => 'Customer A',
            'customer_email' => 'customera@ebadah.com',
            'customer_phone' => '+20100000001',
            'shipping_address' => 'Nasr City',
            'city' => 'Cairo',
            'subtotal' => 900.00,
            'discount' => 50.00,
            'shipping_fee' => 0.00,
            'total' => 850.00,
            'payment_status' => 'paid',
            'status' => 'delivered',
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'product_name_en' => $product->name_en,
            'product_name_ar' => $product->name_ar,
            'price' => 450.00,
            'quantity' => 2,
            'subtotal' => 900.00,
        ]);

        // Gross profit = (450 - 150) * 2 = 600
        // Net profit = 600 - 50 = 550
        $response = $this->actingAs($this->superAdmin)->get(route('admin.dashboard'));
        $response->assertStatus(200);
        $response->assertSee('550'); // Net profit formatted
    }
}
