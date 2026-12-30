<?php

namespace App\Services\AI;

use App\Models\Product;
use Illuminate\Support\Str;

class ProductSearchService
{
    public function search(int $organizationId, string $keyword)
    {
        $keyword = mb_strtolower(trim($keyword));

        // Replace punctuation with spaces, then normalize whitespace.
        $keyword = preg_replace('/[^\pL\pN\s-]/u', ' ', $keyword) ?? $keyword;
        $keyword = preg_replace('/\s+/u', ' ', $keyword) ?? $keyword;

        $stopWords = [
            'a', 'an', 'the',
            'do', 'does', 'did',
            'you', 'your',
            'sell', 'have', 'has',
            'want', 'need', 'looking',
            'for', 'please', 'show',
            'me', 'any',
            'product', 'products',
            'item', 'items',
        ];

        $terms = collect(explode(' ', $keyword))
            ->map(fn (string $term) => Str::singular($term))
            ->filter(fn (string $term) =>
                mb_strlen($term) >= 2 &&
                !in_array($term, $stopWords, true)
            )
            ->unique()
            ->values();

        if ($terms->isEmpty()) {
            return collect();
        }

        return Product::query()
            ->where('organization_id', $organizationId)
            ->whereNull('deleted_at')
            ->where('status', 'active')
            ->where('is_draft', false)
            ->where(function ($query) use ($terms) {
                foreach ($terms as $term) {
                    $like = '%' . $term . '%';

                    $query->orWhere('name', 'LIKE', $like)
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
                }
            })
            ->with('variants')
            ->limit(10)
            ->get()
            ->unique('id')
            ->values();
    }
}