<?php

namespace App\Services\AI;

use App\Models\Product;

class ProductInventoryService
{
    public function check(
        int $organizationId,
        int $productId,
        ?string $variantTitle = null
    ): array {
        $product = Product::query()
            ->where('organization_id', $organizationId)
            ->whereKey($productId)
            ->whereNull('deleted_at')
            ->where('status', 'active')
            ->where('is_draft', false)
            ->first();

        if (!$product) {
            return [
                'found' => false,
                'message' => 'Product not found.',
            ];
        }

        if (!$product->purchasable) {
            return [
                'found' => true,
                'available' => false,
                'product' => $product->name,
                'message' => 'This product is not currently purchasable.',
            ];
        }

        $variants = $product->variants()
            ->where('published', true)
            ->get();

        // If the product has variants, check variant-level inventory.
        if ($variants->isNotEmpty()) {

            if ($variantTitle !== null) {
                $matchedVariant = $variants->first(
                    fn ($variant) =>
                        stripos($variant->title, $variantTitle) !== false
                );

                if (!$matchedVariant) {
                    return [
                        'found' => true,
                        'variant_found' => false,
                        'product' => $product->name,
                        'message' => 'Requested variant not found.',
                    ];
                }

                return [
                    'found' => true,
                    'variant_found' => true,
                    'product' => $product->name,
                    'variants' => [[
                        'name' => $matchedVariant->title,
                        'price' => $matchedVariant->price,
                        'stock' => $matchedVariant->stock,
                        'available' => (bool) $matchedVariant->stock_status
                            && $matchedVariant->stock > 0,
                    ]],
                ];
            }

            return [
                'found' => true,
                'product' => $product->name,
                'variants' => $variants->map(fn ($variant) => [
                    'name' => $variant->title,
                    'price' => $variant->price,
                    'stock' => $variant->stock,
                    'available' => (bool) $variant->stock_status
                        && $variant->stock > 0,
                ])->values()->toArray(),
            ];
        }

        // Products without variants use product-level inventory.
        return [
            'found' => true,
            'product' => $product->name,
            'price' => $product->price,
            'stock' => $product->stock,
            'available' => $product->stock > 0,
        ];
    }
}
