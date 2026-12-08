<?php

namespace App\Services\AI;

use App\Models\Product;

class ProductDetailsService
{
    public function getDetails(
        int $organizationId,
        int $productId
    ): array {
        $product = Product::query()
            ->where('organization_id', $organizationId)
            ->whereKey($productId)
            ->whereNull('deleted_at')
            ->where('status', 'active')
            ->where('is_draft', false)
            ->with(['variants' => function ($query) {
                $query->where('published', true);
            }])
            ->first();

        if (!$product) {
            return [
                'found' => false,
                'message' => 'Product not found.',
            ];
        }

        return [
            'found' => true,
            'product' => [
                'id' => $product->id,
                'name' => $product->name,
                'brand' => $product->brand,
                'sku' => $product->sku,
                'description' => strip_tags($product->description),
                'summary' => strip_tags($product->summary),
                'price' => $product->price,
                'purchasable' => (bool) $product->purchasable,
                'stock' => $product->stock,
                'categories' => $product->categories ?? [],
                'attributes' => $product->attributes ?? [],

                'variants' => $product->variants->map(
                    fn ($variant) => [
                        'id' => $variant->id,
                        'name' => $variant->title,
                        'sku' => $variant->sku,
                        'price' => $variant->price,
                        'stock' => $variant->stock,
                        'available' => (bool) $variant->stock_status
                            && $variant->stock > 0,
                        'attributes' => $variant->attributes ?? [],
                    ]
                )->values()->toArray(),
            ],
        ];
    }
}
