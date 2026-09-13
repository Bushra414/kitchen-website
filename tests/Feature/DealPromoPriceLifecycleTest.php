<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Deal;
use App\Models\Product;
use App\Models\User;
use App\Services\DealService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class DealPromoPriceLifecycleTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected Category $category;
    protected Product $product;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\PreventRequestForgery::class]);

        Role::firstOrCreate(['name' => 'super_admin']);
        Role::firstOrCreate(['name' => 'admin']);

        $this->admin = User::create([
            'name' => 'Admin User',
            'username' => 'admin',
            'email' => 'admin@ebadah.com',
            'password' => Hash::make('password123'),
        ]);
        $this->admin->assignRole('admin');

        $this->category = Category::create([
            'slug' => 'cookware',
            'name_en' => 'Cookware',
            'name_ar' => 'أواني الطهي',
        ]);

        $this->product = Product::create([
            'category_id' => $this->category->id,
            'name_en' => 'Cast Iron Pot',
            'name_ar' => 'حلة حديد زهر',
            'purchase_price' => 1000.00,
            'sale_price' => 2000.00,
            'stock' => 10,
            'is_active' => true,
        ]);
    }

    public function test_creating_active_deal_sets_product_promo_price_and_discount_attributes(): void
    {
        // 1. Create deal with 20% discount on the product
        $response = $this->actingAs($this->admin)->post(route('admin.deals.store'), [
            'title_en' => 'Back to School Deal',
            'title_ar' => 'عرض العودة للمدارس',
            'discount_type' => 'percentage',
            'discount_value' => 20,
            'starts_at' => now()->subHour()->format('Y-m-d\TH:i'),
            'ends_at' => now()->addDays(5)->format('Y-m-d\TH:i'),
            'is_active' => '1',
            'product_ids' => [$this->product->id],
        ]);

        $response->assertRedirect(route('admin.deals.index'));

        $this->product->refresh();

        // 2000 - 20% (400) = 1600
        $this->assertEquals(1600.00, (float) $this->product->promo_price);
        $this->assertTrue($this->product->is_on_sale);
        $this->assertEquals(1600.00, (float) $this->product->effective_price);
        $this->assertEquals(20, $this->product->discount_percentage);
    }

    public function test_updating_deal_to_inactive_deletes_product_promo_price(): void
    {
        $deal = Deal::create([
            'title_en' => 'Flash Sale',
            'title_ar' => 'عرض فلاش',
            'discount_type' => 'fixed',
            'discount_value' => 500, // 2000 - 500 = 1500
            'starts_at' => now()->subHour(),
            'ends_at' => now()->addDay(),
            'is_active' => true,
        ]);
        $deal->products()->sync([$this->product->id]);

        DealService::syncAllPromoPrices();
        $this->product->refresh();
        $this->assertEquals(1500.00, (float) $this->product->promo_price);
        $this->assertTrue($this->product->is_on_sale);

        // Update deal to inactive
        $response = $this->actingAs($this->admin)->put(route('admin.deals.update', $deal->id), [
            'title_en' => 'Flash Sale',
            'title_ar' => 'عرض فلاش',
            'discount_type' => 'fixed',
            'discount_value' => 500,
            'is_active' => '0',
            'product_ids' => [$this->product->id],
        ]);

        $response->assertRedirect(route('admin.deals.index'));

        $this->product->refresh();
        $this->assertNull($this->product->promo_price);
        $this->assertFalse($this->product->is_on_sale);
        $this->assertEquals(2000.00, (float) $this->product->effective_price);
    }

    public function test_deleting_deal_clears_product_promo_price(): void
    {
        $deal = Deal::create([
            'title_en' => 'Summer Clearance',
            'title_ar' => 'تصفيات الصيف',
            'discount_type' => 'percentage',
            'discount_value' => 30,
            'starts_at' => now()->subDay(),
            'ends_at' => now()->addDays(2),
            'is_active' => true,
        ]);
        $deal->products()->sync([$this->product->id]);

        DealService::syncAllPromoPrices();
        $this->product->refresh();
        $this->assertEquals(1400.00, (float) $this->product->promo_price);

        // Delete the deal
        $response = $this->actingAs($this->admin)->delete(route('admin.deals.destroy', $deal->id));
        $response->assertRedirect(route('admin.deals.index'));

        $this->product->refresh();
        $this->assertNull($this->product->promo_price);
        $this->assertFalse($this->product->is_on_sale);
        $this->assertEquals(2000.00, (float) $this->product->effective_price);
    }

    public function test_sync_command_deletes_promo_price_when_deal_expires(): void
    {
        // Expired deal
        $deal = Deal::create([
            'title_en' => 'Yesterday Special',
            'title_ar' => 'عرض الأمس',
            'discount_type' => 'percentage',
            'discount_value' => 25,
            'starts_at' => now()->subDays(3),
            'ends_at' => now()->subHour(), // ended 1 hour ago
            'is_active' => true,
        ]);
        $deal->products()->sync([$this->product->id]);

        // Run sync command
        Artisan::call('deals:sync-promo-prices');

        $this->product->refresh();
        $this->assertNull($this->product->promo_price);
        $this->assertFalse($this->product->is_on_sale);
        $this->assertEquals(2000.00, (float) $this->product->effective_price);
    }
}
