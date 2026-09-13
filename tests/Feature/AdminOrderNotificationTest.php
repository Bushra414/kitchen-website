<?php

namespace Tests\Feature;

use App\Jobs\SendNewOrderFcmNotification;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\PushNotification;
use App\Models\User;
use App\Services\FcmService;
use App\Services\ShippingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Queue;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AdminOrderNotificationTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $customer;
    protected Category $category;
    protected Product $product;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutMiddleware([
            \Illuminate\Foundation\Http\Middleware\PreventRequestForgery::class,
            \Illuminate\Routing\Middleware\ThrottleRequests::class,
        ]);

        Role::firstOrCreate(['name' => 'admin']);
        Role::firstOrCreate(['name' => 'customer']);

        $this->admin = User::create([
            'name' => 'Store Admin',
            'username' => 'storeadmin',
            'email' => 'admin@ebadah.com',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
        ]);
        $this->admin->assignRole('admin');

        $this->customer = User::create([
            'name' => 'Nader Samy',
            'username' => 'nadersamy',
            'email' => 'nader@example.com',
            'password' => Hash::make('password123'),
            'phone' => '+201012345678',
            'address' => 'Zamalek, Cairo',
            'city' => 'Cairo',
            'governorate' => 'Cairo',
            'email_verified_at' => now(),
        ]);
        $this->customer->assignRole('customer');

        $this->category = Category::create([
            'slug' => 'cookware',
            'name_en' => 'Cookware',
            'name_ar' => 'أواني الطهي',
            'is_active' => true,
        ]);

        $this->product = Product::create([
            'category_id' => $this->category->id,
            'slug' => 'enameled-cast-iron-dutch-oven',
            'name_en' => 'Enameled Dutch Oven',
            'name_ar' => 'حلة حديد زهر فرنسية',
            'purchase_price' => 1500.00,
            'sale_price' => 3200.00,
            'stock' => 15,
            'is_active' => true,
        ]);

        ShippingService::seedDefaults(true);
    }

    public function test_order_placement_dispatches_fcm_notification_job(): void
    {
        Queue::fake();

        $cart = [
            $this->product->id => [
                'id' => $this->product->id,
                'name_en' => $this->product->name_en,
                'name_ar' => $this->product->name_ar,
                'slug' => $this->product->slug,
                'sale_price' => 3200.00,
                'price' => 3200.00,
                'quantity' => 1,
                'image' => null,
            ],
        ];

        $checkoutPayload = [
            'customer_name' => 'Nader Samy',
            'customer_email' => 'nader@example.com',
            'customer_phone' => '+201012345678',
            'shipping_address' => '15 Nile St, Zamalek',
            'city' => 'Cairo',
            'governorate' => 'Cairo',
            'payment_method' => 'cod',
            'items' => [
                [
                    'id' => $this->product->id,
                    'quantity' => 1,
                ],
            ],
        ];

        $response = $this->actingAs($this->customer)
            ->withSession(['cart' => $cart])
            ->post(route('checkout.process'), $checkoutPayload);

        $response->assertRedirect();
        Queue::assertPushed(SendNewOrderFcmNotification::class);
    }

    public function test_send_new_order_fcm_notification_job_creates_admin_push_notification(): void
    {
        $order = Order::create([
            'user_id' => $this->customer->id,
            'order_number' => 'MC-2026-TEST1',
            'customer_name' => 'Nader Samy',
            'customer_email' => 'nader@example.com',
            'customer_phone' => '+201012345678',
            'shipping_address' => '15 Nile St, Zamalek',
            'city' => 'Cairo',
            'governorate' => 'Cairo',
            'subtotal' => 3200.00,
            'discount' => 0.00,
            'shipping_fee' => 0.00,
            'total' => 3200.00,
            'payment_method' => 'cod',
            'payment_status' => 'pending',
            'status' => 'pending',
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $this->product->id,
            'product_name_en' => $this->product->name_en,
            'product_name_ar' => $this->product->name_ar,
            'price' => 3200.00,
            'quantity' => 1,
            'subtotal' => 3200.00,
        ]);

        // Execute the job
        $job = new SendNewOrderFcmNotification($order->id);
        $job->handle(app(FcmService::class));

        // Check database for admin notification
        $this->assertDatabaseHas('push_notifications', [
            'user_id' => null, // Admin store notification
            'title' => '✦ New Order #MC-2026-TEST1',
            'is_read' => false,
        ]);

        $notification = PushNotification::where('title', 'like', '%MC-2026-TEST1%')->first();
        $this->assertNotNull($notification);
        $this->assertStringContainsString('Nader Samy', $notification->body);
        $this->assertStringContainsString('3,200.00', $notification->body);
    }

    public function test_admin_can_retrieve_and_mark_order_notifications_as_read(): void
    {
        // Create an unread admin notification
        $notification = PushNotification::create([
            'user_id' => null,
            'title' => '✦ New Order #MC-2026-ALERT',
            'body' => 'Customer placed order for EGP 5,000.00',
            'click_url' => '/admin/orders/99',
            'is_read' => false,
        ]);

        // 1. Admin retrieves notifications
        $response = $this->actingAs($this->admin)->getJson(route('api.notifications.get'));
        $response->assertOk();
        $response->assertJson([
            'success' => true,
            'unread_count' => 1,
        ]);

        // 2. Mark as read
        $markResponse = $this->actingAs($this->admin)->postJson(route('api.notifications.read', $notification->id));
        $markResponse->assertOk();

        $this->assertTrue($notification->fresh()->is_read);

        // Verify marked read item is removed from notification list
        $afterMarkResponse = $this->actingAs($this->admin)->getJson(route('api.notifications.get'));
        $afterMarkResponse->assertOk();
        $this->assertEquals(0, count($afterMarkResponse->json('notifications')));
        $this->assertEquals(0, $afterMarkResponse->json('unread_count'));

        // 3. Mark all read
        PushNotification::create([
            'user_id' => null,
            'title' => '✦ Another Order #MC-2026-ALERT2',
            'body' => 'Customer placed order',
            'is_read' => false,
        ]);

        $markAllResponse = $this->actingAs($this->admin)->postJson(route('api.notifications.read-all'));
        $markAllResponse->assertOk();

        $unreadCount = PushNotification::where('is_read', false)->count();
        $this->assertEquals(0, $unreadCount);

        // Verify list is empty after mark all read
        $emptyResponse = $this->actingAs($this->admin)->getJson(route('api.notifications.get'));
        $emptyResponse->assertOk();
        $this->assertEquals(0, count($emptyResponse->json('notifications')));
        $this->assertEquals(0, $emptyResponse->json('unread_count'));
    }
}

