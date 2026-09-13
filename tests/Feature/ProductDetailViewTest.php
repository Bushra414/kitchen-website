<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductDetailViewTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_detail_page_renders_with_associative_specs()
    {
        $category = Category::create([
            'slug' => 'cookware',
            'name_en' => 'Cookware',
            'name_ar' => 'أواني الطهي',
            'is_active' => true,
        ]);

        $product = Product::create([
            'category_id' => $category->id,
            'slug' => 'cast-iron-skillet',
            'sku' => 'CI-101',
            'name_en' => 'Cast Iron Skillet',
            'name_ar' => 'مقلاة حديد زهر',
            'price' => 1500,
            'stock' => 10,
            'specs' => [
                'Capacity' => '2.5 Liters',
                'Material' => 'Cast Iron',
                'Induction Safe' => 'Yes',
            ],
            'is_active' => true,
        ]);

        $responseEn = $this->get('/en/products/' . $product->slug);
        $responseEn->assertStatus(200);
        $responseEn->assertSee('Capacity');
        $responseEn->assertSee('2.5 Liters');

        $responseAr = $this->get('/products/' . $product->slug);
        $responseAr->assertStatus(200);
        $responseAr->assertSee('Capacity');
        $responseAr->assertSee('2.5 Liters');
    }

    public function test_product_detail_page_renders_with_nested_bilingual_specs()
    {
        $category = Category::create([
            'slug' => 'bakeware',
            'name_en' => 'Bakeware',
            'name_ar' => 'أواني الخَبز',
            'is_active' => true,
        ]);

        $product = Product::create([
            'category_id' => $category->id,
            'slug' => 'ceramic-baking-dish',
            'sku' => 'BD-202',
            'name_en' => 'Ceramic Baking Dish',
            'name_ar' => 'صينية خَبز سيراميك',
            'price' => 850,
            'stock' => 5,
            'specs' => [
                [
                    'key_en' => 'Dimensions',
                    'key_ar' => 'الأبعاد',
                    'val_en' => '30 x 20 cm',
                    'val_ar' => '٣٠ × ٢٠ سم',
                ],
            ],
            'is_active' => true,
        ]);

        $responseEn = $this->get('/en/products/' . $product->slug);
        $responseEn->assertStatus(200);
        $responseEn->assertSee('Dimensions');
        $responseEn->assertSee('30 x 20 cm');

        $responseAr = $this->get('/products/' . $product->slug);
        $responseAr->assertStatus(200);
        $responseAr->assertSee('الأبعاد');
        $responseAr->assertSee('٣٠ × ٢٠ سم');
    }
}
