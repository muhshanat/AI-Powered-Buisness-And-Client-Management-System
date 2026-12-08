<?php

namespace App\Services\AI;

use Gemini\Laravel\Facades\Gemini;

class AIAssistantService
{
    protected ProductSearchService $productSearch;
    protected ProductInventoryService $productInventory;
    protected ProductDetailsService $productDetails;

    public function __construct(
        ProductSearchService $productSearch,
        ProductInventoryService $productInventory,
        ProductDetailsService $productDetails
    ) {
        $this->productSearch = $productSearch;
        $this->productInventory = $productInventory;
        $this->productDetails = $productDetails;
    }

    public function chat(int $organizationId, string $message): string
    {
        // Step 1: Extract product name and variant separately.
        $keywordPrompt = "
Extract the product name and requested variant from the customer message.

Return only valid JSON in this format:
{
    \"product_keyword\": \"product name\",
    \"variant_keyword\": \"variant name or null\"
}

Do not include conversational phrases.

Customer message:
{$message}
";

        $keywordResponse = Gemini::generativeModel(
            model: 'gemini-3.5-flash-lite'
        )->generateContent($keywordPrompt);

        $extracted = json_decode(
            trim($keywordResponse->text()),
            true
        );

        $keyword = $extracted['product_keyword'] ?? '';
        $variant = $extracted['variant_keyword'] ?? null;

        if (!$keyword) {
            return "Could you please tell me which product you're interested in?";
        }

        // Step 2: Search products using the product name only.
        $products = $this->productSearch->search(
            $organizationId,
            $keyword
        );

        
// Step 3: Select the correct product and collect available variants.
$selectedProduct = null;
$inventoryInfo = null;

if ($variant) {

    // Specific variant requested: find the matching available product.
    foreach ($products as $product) {

        if (!$product->purchasable) {
            continue;
        }

        $inventory = $this->productInventory->check(
            $organizationId,
            $product->id,
            $variant
        );

        if (
            ($inventory['variant_found'] ?? false) &&
            ($inventory['variants'][0]['available'] ?? false)
        ) {
            $selectedProduct = $product;
            $inventoryInfo = $inventory;
            break;
        }
    }

} else {

    // No variant requested: collect available variants from all matching products.
    $availableVariants = [];

    foreach ($products as $product) {

        if (!$product->purchasable) {
            continue;
        }

        $inventory = $this->productInventory->check(
            $organizationId,
            $product->id
        );

        if (!empty($inventory['variants'])) {

            foreach ($inventory['variants'] as $item) {

                if ($item['available'] ?? false) {
                    $availableVariants[] = $item;
                }
            }

        } elseif ($inventory['available'] ?? false) {

            $availableVariants[] = [
                'name' => 'Default',
                'price' => $inventory['price'],
                'stock' => $inventory['stock'],
                'available' => true,
            ];
        }

        if (!$selectedProduct) {
            $selectedProduct = $product;
        }
    }

    if (!empty($availableVariants)) {
        $inventoryInfo = [
            'found' => true,
            'product' => $selectedProduct->name,
            'variants' => $availableVariants,
        ];
    } else {
        $selectedProduct = null;
    }
}

        // Step 4: Handle unavailable or unmatched products.
        if (!$selectedProduct) {
            return "Sorry, I couldn't find an available matching product or variant. Would you like me to connect you with our support team?";
        }

        // Step 5: Get product details.
        $details = $this->productDetails->getDetails(
            $organizationId,
            $selectedProduct->id
        );

        // Step 6: Ask Gemini to write the final answer.
        $prompt = "
You are a friendly shopping assistant for TanovaFlow.

Answer the customer's question using ONLY the verified information below.

Rules:
- Never invent prices, stock, colors, or product details.
- The Verified inventory section is the source of truth for availability.
- When multiple variants are listed in Verified inventory, mention ALL of them.
- Include each available variant's name, price, and stock.
- Do not include unavailable variants.
- If stock is 1, say only one item is available.
- If information is missing, offer human support.
- Keep the answer short and friendly.

Customer message:
{$message}

Verified product details:
" . json_encode($details, JSON_PRETTY_PRINT) . "

Verified inventory:
" . json_encode($inventoryInfo, JSON_PRETTY_PRINT);

        $response = Gemini::generativeModel(
            model: 'gemini-3.5-flash-lite'
        )->generateContent($prompt);

        return $response->text();
    }
}
