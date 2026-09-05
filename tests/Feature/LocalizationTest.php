<?php

use App\Models\Product;

test('english storefront routes return 200 ok', function () {
    $response = $this->get('/');
    $response->assertStatus(200);
    $response->assertSee('dir="ltr"', false);

    $response = $this->get('/products');
    $response->assertStatus(200);
    $response->assertSee('Kitchenware & Kitchen Accessories');
    $response->assertSee('/ar/products');
});

test('arabic storefront routes return 200 ok and render rtl', function () {
    $response = $this->get('/ar');
    $response->assertStatus(200);
    $response->assertSee('dir="rtl"', false);

    $response = $this->get('/ar/products');
    $response->assertStatus(200);
    $response->assertSee('dir="rtl"', false);
    $response->assertSee('أدوات المطبخ والإكسسوارات');
    $response->assertSee('/products');
});

test('product detail page works in both english and arabic routes', function () {
    $product = Product::first();
    if ($product) {
        $responseEn = $this->get("/products/{$product->slug}");
        $responseEn->assertStatus(200);
        $responseEn->assertSee('dir="ltr"', false);

        $responseAr = $this->get("/ar/products/{$product->slug}");
        $responseAr->assertStatus(200);
        $responseAr->assertSee('dir="rtl"', false);
    }
});
