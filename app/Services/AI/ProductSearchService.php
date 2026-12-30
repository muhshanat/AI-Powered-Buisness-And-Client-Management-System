<?php

namespace App\Services\AI;

use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

class ProductSearchService
{
    public function search(int $organizationId, string $keyword)
    {
        $keyword = mb_strtolower(trim($keyword));
        $keyword = preg_replace('/[^\pL\pN\s-]/u', ' ', $keyword) ?? $keyword;
        $keyword = preg_replace('/\s+/u', ' ', $keyword) ?? $keyword;

        if ($keyword === '') {
            return collect();
        }

        // Return products whose complete name matches first.
        $exactNameMatches = $this->baseQuery($organizationId)
            ->where('name', 'LIKE', '%' . $keyword . '%')
            ->orderByRaw(
                'CASE WHEN LOWER(name) = ? THEN 0 ELSE 1 END',
                [$keyword]
            )
            ->limit(10)
            ->get();

        if ($exactNameMatches->isNotEmpty()) {
            return $exactNameMatches;
        }

        $stopWords = [
            'a', 'an', 'the',
            'do', 'does', 'did',
            'i', 'you', 'your',
            'sell', 'have', 'has',
            'want', 'need', 'looking',
            'buy', 'buying', 'purchase', 'order',
            'for', 'please', 'show', 'tell',
            'me', 'any',
            'product', 'products',
            'item', 'items',
        ];

        // Keep both the original and singular form.
        // For example, this lets "Slides" match product names containing "Slides".
        $terms = collect(explode(' ', $keyword))
            ->filter(fn (string $term) =>
                mb_strlen($term) >= 2
                && ! in_array($term, $stopWords, true)
            )
            ->flatMap(fn (string $term) => [
                $term,
                Str::singular($term),
            ])
            ->unique()
            ->values();

        if ($terms->isEmpty()) {
            return collect();
        }

        return $this->baseQuery($organizationId)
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
            ->limit(10)
            ->get()
            ->unique('id')
            ->values();
    }

    private function baseQuery(int $organizationId): Builder
    {
        return Product::query()
            ->where('organization_id', $organizationId)
            ->whereNull('deleted_at')
            ->where('status', 'active')
            ->where('is_draft', false)
            ->with('variants');
    }
}