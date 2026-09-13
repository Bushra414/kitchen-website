<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class UserControllerAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    protected User $superAdmin;
    protected User $admin;
    protected User $customer;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutMiddleware([
            \Illuminate\Foundation\Http\Middleware\PreventRequestForgery::class,
            \Illuminate\Routing\Middleware\ThrottleRequests::class,
            \Illuminate\Routing\Middleware\ThrottleRequestsWithRedis::class,
        ]);

        Role::firstOrCreate(['name' => 'super_admin']);
        Role::firstOrCreate(['name' => 'admin']);
        Role::firstOrCreate(['name' => 'customer']);

        $this->superAdmin = User::create([
            'name' => 'Ebadah Owner',
            'username' => 'owner',
            'email' => 'owner@ebadah.com',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
        ]);
        $this->superAdmin->assignRole('super_admin');

        $this->admin = User::create([
            'name' => 'Ebadah Administrator',
            'username' => 'admin',
            'email' => 'admin@ebadah.com',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
        ]);
        $this->admin->assignRole('admin');

        $this->customer = User::create([
            'name' => 'Karim Mostafa',
            'username' => 'karim_m',
            'email' => 'karim@example.com',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
        ]);
        $this->customer->assignRole('customer');
    }

    public function test_customer_can_login_with_username(): void
    {
        $response = $this->post(route('login.post'), [
            'username' => 'karim_m',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('account'));
        $this->assertAuthenticatedAs($this->customer);
    }

    public function test_customer_can_also_login_with_email(): void
    {
        $response = $this->post(route('login.post'), [
            'username' => 'karim@example.com',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('account'));
        $this->assertAuthenticatedAs($this->customer);
    }

    public function test_regular_admin_can_login_with_username(): void
    {
        $response = $this->post(route('login.post'), [
            'username' => 'admin',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($this->admin);
    }

    public function test_super_admin_can_login_with_username(): void
    {
        $response = $this->post(route('login.post'), [
            'username' => 'owner',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($this->superAdmin);
    }

    public function test_invalid_username_or_password_fails_authentication(): void
    {
        $response = $this->post(route('login.post'), [
            'username' => 'nonexistent_user',
            'password' => 'wrongpassword',
        ]);

        $response->assertSessionHasErrors('username');
        $this->assertGuest();
    }

    public function test_customer_registration_with_unique_username(): void
    {
        $response = $this->post(route('register.post'), [
            'name' => 'Nourhan Samy',
            'username' => 'nourhan_s',
            'email' => 'nourhan@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'phone' => '+201011112222',
            'city' => 'Cairo',
            'address' => 'New Cairo, 5th Settlement',
        ]);

        $response->assertRedirect(route('login'));
        $this->assertDatabaseHas('users', [
            'username' => 'nourhan_s',
            'email' => 'nourhan@example.com',
        ]);

        $newUser = User::where('username', 'nourhan_s')->first();
        $this->assertTrue($newUser->hasRole('customer'));
        $this->assertAuthenticatedAs($newUser);
    }

    public function test_registration_rejects_duplicate_username(): void
    {
        $response = $this->post(route('register.post'), [
            'name' => 'Duplicate User',
            'username' => 'karim_m', // already exists
            'email' => 'duplicate@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertSessionHasErrors('username');
    }

    public function test_logout_invalidates_session_and_clears_cart(): void
    {
        $this->actingAs($this->customer);
        session(['cart' => ['1' => ['quantity' => 2]]]);

        $response = $this->post(route('logout'));

        $response->assertRedirect(route('home'));
        $this->assertGuest();
        $this->assertFalse(session()->has('cart'));
    }

    public function test_authenticated_admin_visiting_login_redirects_to_admin_dashboard(): void
    {
        $response = $this->actingAs($this->admin)->get(route('login'));
        $response->assertRedirect(route('admin.dashboard'));
    }

    public function test_authenticated_customer_visiting_login_redirects_to_account(): void
    {
        $response = $this->actingAs($this->customer)->get(route('login'));
        $response->assertRedirect(route('account'));
    }

    public function test_arabic_login_page_renders_successfully(): void
    {
        $response = $this->get('/login');
        $response->assertOk();
        $response->assertSee('تسجيل الدخول');
        $response->assertSee('اسم المستخدم أو البريد الإلكتروني');
        $response->assertSee('كلمة المرور');
        $response->assertSee('العودة للمتجر');
        $response->assertSee('دخول إلى الحساب');
    }

    public function test_arabic_register_page_renders_successfully(): void
    {
        $response = $this->get('/register');
        $response->assertOk();
        $response->assertSee('إنشاء حساب عميل جديد');
        $response->assertSee('الاسم الكامل');
        $response->assertSee('البريد الإلكتروني');
        $response->assertSee('كلمة المرور');
    }
}
