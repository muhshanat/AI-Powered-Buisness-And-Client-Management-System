<?php

namespace App\Services\AI;

use Gemini\Laravel\Facades\Gemini;
use Illuminate\Support\Facades\Http;
use RuntimeException;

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

    /**
     * Generate text using the currently selected AI provider.
     */
    protected function generateAIResponse(string $prompt): string
    {
        $provider = config('services.ai.provider', 'gemini');

        if ($provider === 'gemini') {
            $response = Gemini::generativeModel(
                model: 'gemini-3.5-flash-lite'
            )->generateContent($prompt);

            return $response->text();
        }

        if ($provider === 'groq') {
            $apiKey = config('services.groq.key');

            if (!$apiKey) {
                throw new RuntimeException('Groq API key is missing.');
            }

            $response = Http::withToken($apiKey)
                ->acceptJson()
                ->timeout(45)
                ->post(
                    'https://api.groq.com/openai/v1/chat/completions',
                    [
                        'model' => config(
                            'services.groq.model',
                            'openai/gpt-oss-120b'
                        ),
                        'messages' => [
                            [
                                'role' => 'user',
                                'content' => $prompt,
                            ],
                        ],
                        'temperature' => 0.2,
                        'max_completion_tokens' => 1200,
                    ]
                );

            $response->throw();

            $answer = $response->json('choices.0.message.content');

            if (!is_string($answer) || trim($answer) === '') {
                throw new RuntimeException(
                    'Groq returned an empty response.'
                );
            }

            return $answer;
        }

        throw new RuntimeException(
            "Unsupported AI provider: {$provider}"
        );
    }

    public function chat(int $organizationId, string $message): string
    {
        // Step 1: Extract product name and requested variant.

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

        $keywordText = $this->generateAIResponse($keywordPrompt);

        // Remove optional Markdown JSON formatting.
        $keywordText = trim($keywordText);
        $keywordText = preg_replace('/^```(?:json)?\s*/i', '', $keywordText);
        $keywordText = preg_replace('/\s*```$/', '', $keywordText);

        $extracted = json_decode($keywordText, true);

        $keyword = $extracted['product_keyword'] ?? '';
        $variant = $extracted['variant_keyword'] ?? null;

        if (!$keyword) {
            return "Could you please tell me which product you're interested in?";
        }

        // Step 2: Search products.

        $products = $this->productSearch->search(
            $organizationId,
            $keyword
        );

        // Step 3: Select the correct product and collect inventory.

        $selectedProduct = null;
        $inventoryInfo = null;

        if ($variant) {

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

        // Step 4: Handle unavailable products.

        if (!$selectedProduct) {
            return "Sorry, I couldn't find an available matching product or variant. Would you like me to connect you with our support team?";
        }

        // Step 5: Get verified product details.

        $details = $this->productDetails->getDetails(
            $organizationId,
            $selectedProduct->id
        );

        // Step 6: Generate the final customer response.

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

        return $this->generateAIResponse($prompt);
    }
}
