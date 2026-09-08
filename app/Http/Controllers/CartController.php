<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    /**
     * Get current session cart populated with live database product records.
     */
    public function getCart(Request $request)
    {
        $sessionCart = $request->session()->get('cart', []);
        $validatedCart = $this->validateAndHydrateCart($sessionCart);
        
        // Save cleaned cart back to session
        $request->session()->put('cart', $validatedCart);

        $subtotal = array_reduce($validatedCart, function ($carry, $item) {
            return $carry + ($item['price'] * $item['quantity']);
        }, 0);

        $totalCount = array_reduce($validatedCart, function ($carry, $item) {
            return $carry + $item['quantity'];
        }, 0);

        $shippingFee = ($subtotal >= 1000 || $subtotal === 0) ? 0.00 : 75.00;
        $total = $subtotal + $shippingFee;

        return response()->json([
            'success' => true,
            'items' => $validatedCart,
            'count' => $totalCount,
            'subtotal' => $subtotal,
            'shipping_fee' => $shippingFee,
            'total' => $total,
        ]);
    }

    /**
     * Synchronize client cart items with the server session and live database models.
     */
    public function syncCart(Request $request)
    {
        $items = $request->input('items', []);
        if (!is_array($items)) {
            $items = [];
        }

        $validatedCart = $this->validateAndHydrateCart($items);
        $request->session()->put('cart', $validatedCart);

        $subtotal = array_reduce($validatedCart, function ($carry, $item) {
            return $carry + ($item['price'] * $item['quantity']);
        }, 0);

        $totalCount = array_reduce($validatedCart, function ($carry, $item) {
            return $carry + $item['quantity'];
        }, 0);

        $shippingFee = ($subtotal >= 1000 || $subtotal === 0) ? 0.00 : 75.00;
        $total = $subtotal + $shippingFee;

        return response()->json([
            'success' => true,
            'items' => $validatedCart,
            'count' => $totalCount,
            'subtotal' => $subtotal,
            'shipping_fee' => $shippingFee,
            'total' => $total,
        ]);
    }

    /**
     * Remove an item from the session cart.
     */
    public function removeItem(Request $request, int $productId)
    {
        $sessionCart = $request->session()->get('cart', []);
        $updatedCart = array_values(array_filter($sessionCart, function ($item) use ($productId) {
            return (int)($item['id'] ?? 0) !== $productId;
        }));

        $request->session()->put('cart', $updatedCart);

        return $this->getCart($request);
    }

    /**
     * Clear all items from the session cart.
     */
    public function clearCart(Request $request)
    {
        $request->session()->forget('cart');

        return response()->json([
            'success' => true,
            'items' => [],
            'count' => 0,
            'subtotal' => 0,
            'shipping_fee' => 0,
            'total' => 0,
            'message' => app()->getLocale() === 'ar' ? 'تم إفراغ حقيبة التسوق بنجاح.' : 'Shopping bag has been cleared.',
        ]);
    }

    /**
     * Helper: Validate input items against live active products in database and return clean normalized items.
     */
    private function validateAndHydrateCart(array $rawItems): array
    {
        if (empty($rawItems)) {
            return [];
        }

        $productIds = [];
        $quantityMap = [];

        foreach ($rawItems as $raw) {
            if (!is_array($raw) || empty($raw['id'])) {
                continue;
            }
            $id = (int)$raw['id'];
            $qty = isset($raw['quantity']) ? (int)$raw['quantity'] : 1;
            if ($id > 0 && $qty > 0) {
                $productIds[] = $id;
                $quantityMap[$id] = ($quantityMap[$id] ?? 0) + $qty;
            }
        }

        if (empty($productIds)) {
            return [];
        }

        $products = Product::whereIn('id', array_unique($productIds))
            ->where('is_active', true)
            ->get()
            ->keyBy('id');

        $isAr = app()->getLocale() === 'ar';
        $cleaned = [];

        foreach ($quantityMap as $id => $requestedQty) {
            if (!$products->has($id)) {
                // Product deleted or inactive -> skip automatically
                continue;
            }

            $product = $products->get($id);
            if ($product->stock <= 0) {
                // Out of stock -> skip
                continue;
            }

            $actualQty = min($requestedQty, $product->stock);

            $cleaned[] = [
                'id' => $product->id,
                'name' => $isAr ? ($product->name_ar ?: $product->name_en) : ($product->name_en ?: $product->name_ar),
                'name_en' => $product->name_en,
                'name_ar' => $product->name_ar,
                'price' => (float)$product->effective_price,
                'original_price' => (float)$product->price,
                'image' => $product->image_url,
                'sku' => $product->sku ?? '',
                'stock' => (int)$product->stock,
                'quantity' => $actualQty,
                'subtotal' => (float)($product->effective_price * $actualQty),
            ];
        }

        return $cleaned;
    }
}
