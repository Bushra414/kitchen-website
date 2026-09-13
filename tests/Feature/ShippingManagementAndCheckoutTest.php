<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Setting;
use App\Models\ShippingRate;
use App\Models\User;
use App\Services\ShippingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ShippingManagementAndCheckoutTest extends TestCase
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
            'name' => 'Admin Manager',
            'username' => 'adminmgr',
            'email' => 'admin@ebadah.com',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
        ]);
        $this->admin->assignRole('admin');

        $this->customer = User::create([
            'name' => 'Ahmed Customer',
            'username' => 'ahmedcust',
            'email' => 'ahmed@example.com',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
        ]);
        $this->customer->assignRole('customer');

        $this->category = Category::create([
            'slug' => 'chef-knives',
            'name_en' => 'Chef Knives',
            'name_ar' => 'سكاكين الشيف',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $this->product = Product::create([
            'category_id' => $this->category->id,
            'slug' => 'damascus-santoku-knife',
            'name_en' => 'Damascus Santoku Knife',
            'name_ar' => 'سكين سانتوكو دمشقي',
            'purchase_price' => 1200.00,
            'sale_price' => 2500.00,
            'material_en' => 'VG-10 Steel',
            'material_ar' => 'فولاذ ياباني',
            'brand_en' => 'Ebadah Forge',
            'brand_ar' => 'إبادة فورج',
            'badge_en' => 'Master Chef',
            'badge_ar' => 'اختيار الشيف',
            'specs' => ['Blade' => '7-inch Damascus'],
            'stock' => 50,
            'rating' => 4.9,
            'review_count' => 18,
            'is_featured' => true,
            'is_atelier' => false,
            'is_active' => true,
        ]);
    }

    public function test_guests_and_non_admins_cannot_access_shipping_management(): void
    {
        $guestResponse = $this->get(route('admin.shipping.index'));
        $guestResponse->assertRedirect(route('login'));

        $customerResponse = $this->actingAs($this->customer)->get(route('admin.shipping.index'));
        $customerResponse->assertForbidden();
    }

    public function test_admin_can_view_shipping_management_page(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.shipping.index'));
        $response->assertOk();
        $response->assertViewIs('admin.shipping.index');
        $response->assertSee('Cairo');
        $response->assertSee('Alexandria');
    }

    public function test_admin_can_update_global_shipping_settings(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.shipping.settings'), [
            'default_shipping_fee' => 85.00,
            'free_shipping_threshold' => 2000.00,
            'enable_free_shipping' => '1',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertEquals('85', Setting::get('default_shipping_fee'));
        $this->assertEquals('2000', Setting::get('free_shipping_threshold'));
        $this->assertEquals('1', Setting::get('enable_free_shipping'));
    }

    public function test_admin_can_update_governorate_specific_rates(): void
    {
        ShippingService::seedDefaults(true);

        $cairo = ShippingRate::where('governorate_code', 'Cairo')->first();
        $aswan = ShippingRate::where('governorate_code', 'Aswan')->first();

        $response = $this->actingAs($this->admin)->post(route('admin.shipping.rates'), [
            'rates' => [
                0 => [
                    'id' => $cairo->id,
                    'fee' => 60.00,
                    'estimated_days_min' => 1,
                    'estimated_days_max' => 2,
                    'is_active' => '1',
                ],
                1 => [
                    'id' => $aswan->id,
                    'fee' => 140.00,
                    'estimated_days_min' => 4,
                    'estimated_days_max' => 6,
                    'is_active' => '1',
                ],
            ],
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertEquals(60.00, $cairo->fresh()->fee);
        $this->assertEquals(140.00, $aswan->fresh()->fee);
        $this->assertEquals(4, $aswan->fresh()->estimated_days_min);
        $this->assertEquals(6, $aswan->fresh()->estimated_days_max);
    }

    public function test_admin_can_reset_shipping_rates_to_defaults(): void
    {
        ShippingService::seedDefaults(true);
        $cairo = ShippingRate::where('governorate_code', 'Cairo')->first();
        $cairo->update(['fee' => 999.00]);

        $response = $this->actingAs($this->admin)->post(route('admin.shipping.reset'));
        $response->assertRedirect();

        $this->assertEquals(50.00, $cairo->fresh()->fee);
    }

    public function test_shipping_api_calculate_returns_expected_fee_and_free_threshold(): void
    {
        ShippingService::seedDefaults(true);
        Setting::set('enable_free_shipping', '1');
        Setting::set('free_shipping_threshold', '1500');

        // Subtotal below threshold (500 EGP) -> Returns Cairo fee (50 EGP)
        $response = $this->postJson(route('api.shipping.calculate'), [
            'governorate' => 'Cairo',
            'subtotal' => 500,
        ]);

        $response->assertOk();
        $response->assertJson([
            'governorate' => 'Cairo',
            'fee' => 50,
            'is_free' => false,
        ]);

        // Subtotal above threshold (2000 EGP) -> Returns 0 EGP with is_free = true
        $freeResponse = $this->postJson(route('api.shipping.calculate'), [
            'governorate' => 'Cairo',
            'subtotal' => 2000,
        ]);

        $freeResponse->assertOk();
        $freeResponse->assertJson([
            'governorate' => 'Cairo',
            'fee' => 0,
            'is_free' => true,
        ]);

        // Aswan (Upper Egypt) with 500 EGP subtotal -> 95 EGP default
        $aswanResponse = $this->postJson(route('api.shipping.calculate'), [
            'governorate' => 'Aswan',
            'subtotal' => 500,
        ]);

        $aswanResponse->assertOk();
        $aswanResponse->assertJson([
            'governorate' => 'Aswan',
            'fee' => 95,
            'is_free' => false,
        ]);
    }

    public function test_checkout_process_persists_calculated_delivery_fee(): void
    {
        ShippingService::seedDefaults(true);
        Setting::set('enable_free_shipping', '1');
        Setting::set('free_shipping_threshold', '5000'); // Higher threshold so shipping is charged

        $cart = [
            $this->product->id => [
                'id' => $this->product->id,
                'name_en' => $this->product->name_en,
                'name_ar' => $this->product->name_ar,
                'slug' => $this->product->slug,
                'sale_price' => 2500.00,
                'price' => 2500.00,
                'quantity' => 1,
                'image' => null,
            ],
        ];

        $checkoutPayload = [
            'customer_name' => 'Mahmoud Aly',
            'customer_email' => 'mahmoud@example.com',
            'customer_phone' => '+201012345678',
            'shipping_address' => '22 Nile St, Zamalek',
            'city' => 'Zamalek',
            'governorate' => 'Cairo',
            'payment_method' => 'cod',
            'notes' => 'Ring 3rd floor bell please',
            'items' => [
                [
                    'id' => $this->product->id,
                    'quantity' => 1,
                ]
            ],
        ];

        $response = $this->actingAs($this->customer)
            ->withSession(['cart' => $cart])
            ->post(route('checkout.process'), $checkoutPayload);

        $response->assertRedirect();
        $this->assertDatabaseHas('orders', [
            'governorate' => 'Cairo',
            'subtotal' => 2500.00,
            'shipping_fee' => 50.00,
            'total' => 2550.00,
        ]);
    }
}
