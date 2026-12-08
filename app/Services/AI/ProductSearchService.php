<?php

namespace App\Services\AI;

use App\Models\Product;

class ProductSearchService
{
    public function search(int $organizationId, string $keyword)
    {
        $keyword = trim($keyword);

        if ($keyword === '') {
            return collect();
        }

        $like = '%' . $keyword . '%';

        return Product::query()
            ->where('organization_id', $organizationId)
            ->whereNull('deleted_at')
            ->where('status', 'active')
            ->where('is_draft', false)
            ->where(function ($query) use ($like) {

                $query->where('name', 'LIKE', $like)
                    ->orWhere('description', 'LIKE', $like)
                    ->orWhere('brand', 'LIKE', $like)
                    ->orWhere('sku', 'LIKE', $like)
                    ->orWhere('categories', 'LIKE', $like)
                    ->orWhere('attributes', 'LIKE', $like)
                    ->orWhereHas('variants', function ($variantQuery) use ($like) {
                        $variantQuery->where('title', 'LIKE', $like)
                            ->orWhere('sku', 'LIKE', $like)
                            ->orWhere('attributes', 'LIKE', $like);
                    });
            })
            ->with('variants')
            ->limit(10)
            ->get()
            ->unique('id')
            ->values();
    }
}
