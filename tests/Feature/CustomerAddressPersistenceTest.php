<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\UserAddress;
use App\Services\ShippingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class CustomerAddressPersistenceTest extends TestCase
{
    use RefreshDatabase;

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

        Role::firstOrCreate(['name' => 'customer']);

        $this->customer = User::create([
            'name' => 'Kareem Tarek',
            'username' => 'kareemtarek',
            'email' => 'kareem@example.com',
            'password' => Hash::make('password123'),
            'phone' => '+201011112222',
            'address' => 'Old Address 123',
            'city' => 'Giza',
            'governorate' => 'Giza',
            'email_verified_at' => now(),
        ]);
        $this->customer->assignRole('customer');

        $this->category = Category::create([
            'slug' => 'cookware',
            'name_en' => 'Cookware',
            'name_ar' => 'أواني الطهي',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $this->product = Product::create([
            'category_id' => $this->category->id,
            'slug' => 'granite-casserole-24cm',
            'name_en' => 'Granite Casserole (24cm)',
            'name_ar' => 'حلة جرانيت مقاس ٢٤ سم',
            'purchase_price' => 1000.00,
            'sale_price' => 1800.00,
            'stock' => 20,
            'is_active' => true,
        ]);

        ShippingService::seedDefaults(true);
    }

    public function test_checkout_page_prefills_authenticated_customer_saved_delivery_address(): void
    {
        $response = $this->actingAs($this->customer)->get(route('checkout'));
        $response->assertOk();
        $response->assertSee('Kareem Tarek');
        $response->assertSee('+201011112222');
        $response->assertSee('Old Address 123');
        $response->assertSee('Giza');
    }

    public function test_customer_can_save_and_permanently_update_delivery_address_via_api(): void
    {
        $response = $this->actingAs($this->customer)->postJson(route('api.checkout.address.save'), [
            'customer_name' => 'Kareem Tarek Updated',
            'customer_phone' => '+201099998888',
            'shipping_address' => 'Villa 45, South Academy, New Cairo',
            'city' => 'New Cairo',
            'governorate' => 'Cairo',
        ]);

        $response->assertOk();
        $response->assertJson([
            'success' => true,
        ]);

        // Verify permanent persistence on users table
        $this->customer->refresh();
        $this->assertEquals('Kareem Tarek Updated', $this->customer->name);
        $this->assertEquals('+201099998888', $this->customer->phone);
        $this->assertEquals('Villa 45, South Academy, New Cairo', $this->customer->address);
        $this->assertEquals('New Cairo', $this->customer->city);
        $this->assertEquals('Cairo', $this->customer->governorate);

        // Verify default UserAddress record
        $defaultAddress = $this->customer->defaultShippingAddress();
        $this->assertNotNull($defaultAddress);
        $this->assertEquals('Kareem Tarek Updated', $defaultAddress->recipient_name);
        $this->assertEquals('+201099998888', $defaultAddress->phone);
        $this->assertEquals('Villa 45, South Academy, New Cairo', $defaultAddress->address_line);
        $this->assertEquals('New Cairo', $defaultAddress->city);
        $this->assertEquals('Cairo', $defaultAddress->governorate);
    }

    public function test_checkout_submission_permanently_updates_customer_delivery_address(): void
    {
        $cart = [
            $this->product->id => [
                'id' => $this->product->id,
                'name_en' => $this->product->name_en,
                'name_ar' => $this->product->name_ar,
                'slug' => $this->product->slug,
                'sale_price' => 1800.00,
                'price' => 1800.00,
                'quantity' => 1,
                'image' => null,
            ],
        ];

        $checkoutPayload = [
            'customer_name' => 'Kareem Aly Tarek',
            'customer_email' => 'kareem@example.com',
            'customer_phone' => '+201055554444',
            'shipping_address' => 'Floor 4, Apartment 12, 5th Settlement',
            'city' => 'Tagamoa',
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

        // Check user profile updated permanently
        $this->customer->refresh();
        $this->assertEquals('Kareem Aly Tarek', $this->customer->name);
        $this->assertEquals('+201055554444', $this->customer->phone);
        $this->assertEquals('Floor 4, Apartment 12, 5th Settlement', $this->customer->address);
        $this->assertEquals('Tagamoa', $this->customer->city);
        $this->assertEquals('Cairo', $this->customer->governorate);

        // Subsequent visit to checkout should now prefill the updated address
        $nextVisit = $this->actingAs($this->customer)->get(route('checkout'));
        $nextVisit->assertOk();
        $nextVisit->assertSee('Floor 4, Apartment 12, 5th Settlement');
        $nextVisit->assertSee('+201055554444');
    }
}
