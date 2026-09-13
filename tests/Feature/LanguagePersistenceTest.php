<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class LanguagePersistenceTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $customer;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\PreventRequestForgery::class]);

        Role::firstOrCreate(['name' => 'super_admin']);
        Role::firstOrCreate(['name' => 'admin']);
        Role::firstOrCreate(['name' => 'customer']);

        $this->admin = User::create([
            'name' => 'Admin User',
            'username' => 'adminuser',
            'email' => 'admin@ebadah.com',
            'password' => Hash::make('password123'),
            'preferred_locale' => 'ar',
        ]);
        $this->admin->assignRole('admin');

        $this->customer = User::create([
            'name' => 'John Doe',
            'username' => 'johndoe',
            'email' => 'john@example.com',
            'password' => Hash::make('password123'),
            'preferred_locale' => 'ar',
        ]);
        $this->customer->assignRole('customer');
    }

    public function test_storefront_en_sets_session_cookie_and_updates_user_locale(): void
    {
        $response = $this->actingAs($this->customer)->get('/en');
        $response->assertStatus(200);
        $response->assertSessionHas('locale', 'en');
        $response->assertCookie('app_locale', 'en');

        $this->customer->refresh();
        $this->assertEquals('en', $this->customer->preferred_locale);
    }

    public function test_storefront_ar_sets_session_cookie_and_updates_user_locale(): void
    {
        $this->customer->update(['preferred_locale' => 'en']);

        $response = $this->actingAs($this->customer)->get('/');
        $response->assertStatus(200);
        $response->assertSessionHas('locale', 'ar');
        $response->assertCookie('app_locale', 'ar');

        $this->customer->refresh();
        $this->assertEquals('ar', $this->customer->preferred_locale);
    }

    public function test_admin_set_locale_persists_in_session_cookie_and_user_model(): void
    {
        // 1. Admin switches to English
        $responseEn = $this->actingAs($this->admin)->get(route('admin.set-locale', 'en'));
        $responseEn->assertRedirect();
        $responseEn->assertSessionHas('locale', 'en');
        $responseEn->assertCookie('app_locale', 'en');

        $this->admin->refresh();
        $this->assertEquals('en', $this->admin->preferred_locale);

        // Subsequent admin visit stays in English
        $dashboardEn = $this->actingAs($this->admin)->get(route('admin.dashboard'));
        $dashboardEn->assertStatus(200);
        $dashboardEn->assertSee('Dashboard');

        // 2. Admin switches back to Arabic
        $responseAr = $this->actingAs($this->admin)->get(route('admin.set-locale', 'ar'));
        $responseAr->assertRedirect();
        $responseAr->assertSessionHas('locale', 'ar');
        $responseAr->assertCookie('app_locale', 'ar');

        $this->admin->refresh();
        $this->assertEquals('ar', $this->admin->preferred_locale);

        // Subsequent admin visit stays in Arabic
        $dashboardAr = $this->actingAs($this->admin)->get(route('admin.dashboard'));
        $dashboardAr->assertStatus(200);
        $dashboardAr->assertSee('لوحة التحكم');
    }

    public function test_login_hydrates_saved_preferred_locale(): void
    {
        $this->customer->update(['preferred_locale' => 'en']);

        $response = $this->post(route('login.post'), [
            'username' => 'johndoe',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('account.en'));
        $response->assertSessionHas('locale', 'en');
        $response->assertCookie('app_locale', 'en');
    }

    public function test_profile_update_persists_preferred_locale(): void
    {
        $response = $this->actingAs($this->customer)->post(route('account.profile'), [
            'name' => 'John Doe Updated',
            'preferred_locale' => 'en',
        ]);

        $response->assertRedirect();
        $this->customer->refresh();
        $this->assertEquals('en', $this->customer->preferred_locale);
    }

    public function test_logout_preserves_selected_language_in_session_and_cookie(): void
    {
        $this->actingAs($this->customer)->withSession(['locale' => 'en']);

        $response = $this->post(route('logout.en'));
        $response->assertRedirect(route('home.en'));
        $response->assertSessionHas('locale', 'en');
        $response->assertCookie('app_locale', 'en');
    }
}
