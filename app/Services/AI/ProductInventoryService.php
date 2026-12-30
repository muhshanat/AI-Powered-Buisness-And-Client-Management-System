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

        if (! $product) {
            return [
                'found' => false,
                'message' => 'Product not found.',
            ];
        }

        if (! $product->purchasable) {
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

        $variantData = $variants->map(fn ($variant) => [
            'id' => $variant->id,
            'name' => $variant->title,
            'sku' => $variant->sku,
            'price' => $variant->price,
            'stock' => $variant->stock,
            'available' => (bool) $variant->stock_status
                && $variant->stock > 0,
            'attributes' => $variant->attributes ?? [],
        ])->values();

        if ($variantTitle !== null) {
            $normalize = fn ($value) => preg_replace(
                '/[^\pL\pN]/u',
                '',
                mb_strtolower(trim((string) $value))
            ) ?? '';

            $requested = $normalize($variantTitle);

            $matchedVariant = $variants->first(function ($variant) use (
                $normalize,
                $requested
            ) {
                $searchableValues = [
                    $variant->title,
                    $variant->sku,
                    is_array($variant->attributes)
                        ? json_encode($variant->attributes)
                        : $variant->attributes,
                ];

                foreach ($searchableValues as $value) {
                    $candidate = $normalize($value);

                    if (
                        $candidate !== ''
                        && (
                            str_contains($candidate, $requested)
                            || str_contains($requested, $candidate)
                        )
                    ) {
                        return true;
                    }
                }

                return false;
            });

            if ($matchedVariant) {
                return [
                    'found' => true,
                    'variant_found' => true,
                    'product' => $product->name,
                    'variants' => [[
                        'id' => $matchedVariant->id,
                        'name' => $matchedVariant->title,
                        'sku' => $matchedVariant->sku,
                        'price' => $matchedVariant->price,
                        'stock' => $matchedVariant->stock,
                        'available' => (bool) $matchedVariant->stock_status
                            && $matchedVariant->stock > 0,
                        'attributes' => $matchedVariant->attributes ?? [],
                    ]],
                ];
            }

            // The requested code might be the product's SKU, not a variant SKU.
            if (
                $requested !== ''
                && $normalize($product->sku) === $requested
            ) {
                if ($variantData->isNotEmpty()) {
                    return [
                        'found' => true,
                        'variant_found' => true,
                        'product_sku_match' => true,
                        'product' => $product->name,
                        'variants' => $variantData
                            ->sortByDesc('available')
                            ->values()
                            ->all(),
                    ];
                }

                return [
                    'found' => true,
                    'variant_found' => true,
                    'product_sku_match' => true,
                    'product' => $product->name,
                    'price' => $product->price,
                    'stock' => $product->stock,
                    'available' => $product->stock > 0,
                ];
            }

            return [
                'found' => true,
                'variant_found' => false,
                'product' => $product->name,
                'message' => 'Requested variant or product code not found.',
            ];
        }

        if ($variantData->isNotEmpty()) {
            return [
                'found' => true,
                'product' => $product->name,
                'variants' => $variantData->all(),
            ];
        }

        return [
            'found' => true,
            'product' => $product->name,
            'price' => $product->price,
            'stock' => $product->stock,
            'available' => $product->stock > 0,
        ];
    }
}