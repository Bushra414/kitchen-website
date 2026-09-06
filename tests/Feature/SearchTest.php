<?php

use App\Models\Category;
use App\Models\Product;

test('english search page returns 200 ok and renders ltr', function () {
    $response = $this->get('/search');
    $response->assertStatus(200);
    $response->assertSee('dir="ltr"', false);
    $response->assertSee('Search Culinary Collection');
    $response->assertSee('Popular searches:');
});

test('arabic search page returns 200 ok and renders rtl', function () {
    $response = $this->get('/ar/search');
    $response->assertStatus(200);
    $response->assertSee('dir="rtl"', false);
    $response->assertSee('البحث في المنتجات');
    $response->assertSee('الأكثر بحثاً:');
});

test('search with keyword returns matching results', function () {
    $product = Product::where('is_active', true)->first();

    if ($product) {
        $term = mb_substr($product->name_en, 0, 4);
        $response = $this->get("/search?q={$term}");
        $response->assertStatus(200);
        $response->assertSee("Search Results for");
        $response->assertSee($term);
    } else {
        $response = $this->get("/search?q=cookware");
        $response->assertStatus(200);
    }
});

test('search with no matches shows empty state gracefully with recommendations', function () {
    $response = $this->get('/search?q=nonexistentculinaryitemxyz123');
    $response->assertStatus(200);
    $response->assertSee('No products found matching "nonexistentculinaryitemxyz123"');
    $response->assertSee('Explore All Kitchenware');
});

test('arabic search with no matches displays localized empty state', function () {
    $response = $this->get('/ar/search?q=كلمةغيرموجودةأبداً123');
    $response->assertStatus(200);
    $response->assertSee('لم نتمكن من العثور على نتائج تطابق');
    $response->assertSee('استعراض كتالوج المنتجات بالكامل');
});

test('ajax search request returns json with pagination and html', function () {
    $response = $this->getJson('/search?q=a');
    $response->assertStatus(200);
    $response->assertJsonStructure([
        'products',
        'pagination' => ['current_page', 'last_page', 'total', 'per_page'],
        'html',
    ]);
});
