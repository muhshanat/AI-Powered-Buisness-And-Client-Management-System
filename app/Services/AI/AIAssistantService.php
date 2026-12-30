<?php

namespace App\Services\AI;

use App\Models\Conversation;
use App\Models\Organization;
use App\Models\Product;
use Gemini\Laravel\Facades\Gemini;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class AIAssistantService
{
    protected ProductSearchService $productSearch;
    protected ProductInventoryService $productInventory;
    protected ProductDetailsService $productDetails;
    protected ChatOrderRequestService $chatOrderRequests;

    public function __construct(
        ProductSearchService $productSearch,
        ProductInventoryService $productInventory,
        ProductDetailsService $productDetails,
        ChatOrderRequestService $chatOrderRequests
    ) {
        $this->productSearch = $productSearch;
        $this->productInventory = $productInventory;
        $this->productDetails = $productDetails;
        $this->chatOrderRequests = $chatOrderRequests;
    }

    protected function generateAIResponse(
        int $organizationId,
        string $prompt
    ): string {
        $organization = Organization::query()
            ->with('aiSetting')
            ->findOrFail($organizationId);

        $primaryProvider = $organization->aiSetting?->provider
            ?? config('services.ai.provider', 'gemini');

        $providerMode = $organization->aiSetting?->provider_mode ?? 'auto';

        $fallbackProvider = $primaryProvider === 'gemini'
            ? 'groq'
            : 'gemini';

        try {
            return $this->generateWithProvider($primaryProvider, $prompt);
        } catch (\Throwable $primaryError) {
            if ($providerMode === 'manual') {
                Log::error('Selected AI provider failed in manual mode.', [
                    'organization_id' => $organizationId,
                    'provider' => $primaryProvider,
                    'error' => $primaryError->getMessage(),
                ]);

                throw $primaryError;
            }

            Log::warning('Primary AI provider failed; trying fallback.', [
                'organization_id' => $organizationId,
                'primary_provider' => $primaryProvider,
                'fallback_provider' => $fallbackProvider,
                'error' => $primaryError->getMessage(),
            ]);

            try {
                return $this->generateWithProvider($fallbackProvider, $prompt);
            } catch (\Throwable $fallbackError) {
                throw new RuntimeException(
                    "Both AI providers failed. Primary ({$primaryProvider}): "
                    . $primaryError->getMessage()
                    . ' Fallback (' . $fallbackProvider . '): '
                    . $fallbackError->getMessage(),
                    0,
                    $fallbackError
                );
            }
        }
    }

    private function generateWithProvider(
        string $provider,
        string $prompt
    ): string {
        if ($provider === 'gemini') {
            return $this->generateGeminiResponse($prompt);
        }

        if ($provider === 'groq') {
            return $this->generateGroqResponse($prompt);
        }

        throw new RuntimeException("Unsupported AI provider: {$provider}");
    }

    private function generateGeminiResponse(string $prompt): string
    {
        $response = Gemini::generativeModel(
            model: 'gemini-3.5-flash-lite'
        )->generateContent($prompt);

        $text = collect($response->candidates)
            ->flatMap(fn ($candidate) => $candidate->content->parts)
            ->filter(fn ($part) =>
                is_string($part->text) &&
                trim($part->text) !== ''
            )
            ->pluck('text')
            ->implode("\n");

        if (trim($text) === '') {
            throw new RuntimeException('Gemini returned no text response.');
        }

        return trim($text);
    }

    private function generateGroqResponse(string $prompt): string
    {
        $apiKey = config('services.groq.key');

        if (! $apiKey) {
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

        if (! is_string($answer) || trim($answer) === '') {
            throw new RuntimeException('Groq returned an empty response.');
        }

        return trim($answer);
    }

    private function normalizeProductText(string $text): string
    {
        return preg_replace(
            '/[^a-z0-9]+/i',
            '',
            mb_strtolower($text)
        ) ?? '';
    }

    private function customerFacingProductUrl(?string $url): ?string
    {
        if (! filled($url)) {
            return null;
        }

        return preg_replace(
            '#^https?://dev\.dreamsgallerybd\.com/products/#i',
            'https://dreamsgallerybd.com/product/',
            $url
        ) ?? $url;
    }

    private function appendProductLink(
        string $reply,
        ?string $sourceUrl
    ): string {
        $url = $this->customerFacingProductUrl($sourceUrl);

        if (! $url) {
            return $reply;
        }

        $reply = preg_replace('~https?://[^\s<]+~i', '', $reply) ?? $reply;

        $reply = preg_replace(
            '/(?:I can help you confirm your order here in chat\. You can also choose your variant and order on the website:|I can also help you complete the order here in chat\. You can choose your variant on the product page:)\s*/i',
            '',
            $reply
        ) ?? $reply;

        $reply = trim(
            preg_replace('/\n{3,}/', "\n\n", $reply) ?? $reply
        );

        return rtrim($reply)
            . "\n\nI can help you confirm your order here in chat. You can also choose your variant and order on the website:"
            . "\n"
            . $url;
    }

    private function addOrderPageLink(
        string $reply,
        array $intent,
        array $products
    ): string {
        $productIds = collect($intent['items'] ?? [])
            ->pluck('product_id')
            ->filter()
            ->map(fn ($id) => (int) $id)
            ->unique();

        if ($productIds->isEmpty()) {
            return $reply;
        }

        $product = collect($products)->first(
            fn ($item) =>
                $productIds->contains((int) ($item['id'] ?? 0))
                && filled($item['source_url'] ?? null)
        );

        if (! $product) {
            return $reply;
        }

        return $this->appendProductLink(
            $reply,
            $product['source_url'] ?? null
        );
    }

    private function getProductFromOrderSummary(
        Conversation $conversation,
        array $products
    ): ?array {
        $lastAssistantMessage = $conversation->messages()
            ->where('sender_type', 'organization')
            ->latest()
            ->value('message') ?? '';

        if (! preg_match(
            '/confirm|place this order|order details/i',
            $lastAssistantMessage
        )) {
            return null;
        }

        $normalizedSummary = $this->normalizeProductText($lastAssistantMessage);

        return collect($products)
            ->filter(function ($product) use ($normalizedSummary) {
                $normalizedName = $this->normalizeProductText(
                    (string) ($product['name'] ?? '')
                );

                return $normalizedName !== ''
                    && str_contains($normalizedSummary, $normalizedName);
            })
            ->sortByDesc(fn ($product) => strlen(
                $this->normalizeProductText(
                    (string) ($product['name'] ?? '')
                )
            ))
            ->first();
    }

    private function handleChatOrder(
        Conversation $conversation,
        string $message
    ): ?string {
        $products = Product::query()
            ->where('organization_id', $conversation->organization_id)
            ->where('status', 'active')
            ->where('is_draft', false)
            ->where('purchasable', true)
            ->with([
                'variants' => function ($query) {
                    $query->where('published', true);
                },
            ])
            ->limit(150)
            ->get()
            ->map(function (Product $product) {
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'sku' => $product->sku,
                    'source_url' => $product->source_url,
                    'price' => $product->price,
                    'stock' => $product->stock,
                    'available' => $product->stock > 0,
                    'variants' => $product->variants
                        ->map(fn ($variant) => [
                            'id' => $variant->id,
                            'name' => $variant->title,
                            'sku' => $variant->sku,
                            'price' => $variant->price,
                            'stock' => $variant->stock,
                            'available' => (bool) $variant->stock_status
                                && $variant->stock > 0,
                        ])
                        ->values()
                        ->all(),
                ];
            })
            ->values()
            ->all();

        $history = $conversation->messages()
            ->latest()
            ->limit(20)
            ->get()
            ->reverse()
            ->map(fn ($chatMessage) =>
                strtoupper($chatMessage->sender_type)
                . ': '
                . $chatMessage->message
            )
            ->implode("\n");

        $prompt = "
You help a customer place an order in a business chat.

Customer name: {$conversation->customer_name}
Customer phone: {$conversation->customer_phone}
Customer email: {$conversation->customer_email}

Verified product catalog:
" . json_encode(
    $products,
    JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
) . "

Recent conversation:
{$history}

Latest customer message:
{$message}

Return only valid JSON with this shape:
{
  \"action\": \"not_order|collect_details|await_confirmation|create_order\",
  \"reply\": \"message to send to the customer\",
  \"customer_confirmed\": false,
  \"customer_name\": null,
  \"customer_phone\": null,
  \"customer_email\": null,
  \"delivery_address\": null,
  \"items\": [
    {
      \"product_id\": null,
      \"variant_id\": null,
      \"quantity\": null
    }
  ]
}

Rules:
- Use action not_order for ordinary questions or product browsing.
- Use catalog IDs exactly. Never invent product IDs, variant IDs, prices, or stock.
- Select a product only when its name or SKU matches the customer's request.
- If no catalog product matches the requested name or SKU, say it was not found. Do not substitute another product.
- Facebook does not provide the customer's phone, email, or delivery address. Ask the customer for any missing details.
- Phone number and delivery address are required. Email is optional.
- Never guess customer contact details.
- If the product, required variant, quantity, phone number, or delivery address is missing, use collect_details and ask for it.
- When you identify a product, include its catalog product_id in items, even if you still need to ask for the variant, quantity, or address.
- If all details are available but the customer has not confirmed the final summary, use await_confirmation. Summarize the product, variant, quantity, phone number, and delivery address, then ask for confirmation.
- Use create_order only after the customer explicitly confirms that complete summary.
- If the latest message gives a phone number or delivery address, or is a short confirmation, and the recent conversation shows an existing order request, continue that order using its earlier product and details. Do not use not_order just because the latest message does not repeat the product name.
- If required order details are still missing, use collect_details and ask only for those missing details.
- For create_order, set customer_confirmed to true and include the name, phone, optional email, delivery address, and item IDs and quantities.
- Do not include product URLs or website links. The application adds a product link only when a catalog product ID is selected.
- The organization reviews the request and confirms availability and delivery charges. Do not claim the order is fully confirmed.
- Reply in the customer's language.
";

        $raw = trim($this->generateAIResponse(
            $conversation->organization_id,
            $prompt
        ));

        $raw = preg_replace('/^```(?:json)?\s*/i', '', $raw) ?? $raw;
        $raw = preg_replace('/\s*```$/', '', $raw) ?? $raw;

        $intent = json_decode($raw, true);

        if (! is_array($intent)) {
            $firstBrace = strpos($raw, '{');
            $lastBrace = strrpos($raw, '}');

            if (
                $firstBrace !== false
                && $lastBrace !== false
                && $lastBrace >= $firstBrace
            ) {
                $json = substr(
                    $raw,
                    $firstBrace,
                    $lastBrace - $firstBrace + 1
                );

                $intent = json_decode($json, true);
            }
        }

        if (! is_array($intent)) {
            Log::warning('AI returned invalid chat order JSON.', [
                'conversation_id' => $conversation->id,
                'response' => $raw,
                'json_error' => json_last_error_msg(),
            ]);

            return 'Sorry, I could not process that message. Please try again or contact support.';
        }

        $action = $intent['action'] ?? 'not_order';
        $reply = is_string($intent['reply'] ?? null)
            ? trim($intent['reply'])
            : '';

        if ($action === 'not_order') {
            return null;
        }

        /*
         * If the customer is confirming an order, recover its product ID
         * from the latest assistant order summary. This avoids relying on
         * the AI to repeat the numeric catalog ID correctly.
         */
        $summaryProduct = $this->getProductFromOrderSummary(
            $conversation,
            $products
        );

        if ($summaryProduct) {
            $items = $intent['items'] ?? [];

            if (! is_array($items) || $items === []) {
                $items = [[]];
            }

            $items[0]['product_id'] = (int) $summaryProduct['id'];
            $intent['items'] = $items;
        }

        $requestedProductIds = collect($intent['items'] ?? [])
            ->pluck('product_id')
            ->filter()
            ->map(fn ($id) => (int) $id)
            ->unique();

        $selectedCatalogProduct = $requestedProductIds->isNotEmpty()
            ? collect($products)->first(
                fn ($product) =>
                    $requestedProductIds->contains((int) ($product['id'] ?? 0))
            )
            : null;

        $messageTerms = preg_split(
            '/[^\pL\pN]+/u',
            mb_strtolower($message),
            -1,
            PREG_SPLIT_NO_EMPTY
        ) ?: [];

        $stopWords = [
            'the', 'and', 'for', 'want', 'need', 'buy', 'order',
            'please', 'available', 'this', 'that', 'with',
            'phone', 'mobile', 'number', 'address', 'delivery',
            'confirm', 'confirmed', 'confirmation', 'yes', 'yeah',
            'yep', 'okay', 'ok',
        ];

        $messageTerms = array_values(array_unique(array_filter(
            $messageTerms,
            fn ($term) =>
                mb_strlen($term) >= 3
                && ! in_array($term, $stopWords, true)
        )));

        $isOrderFollowUp = preg_match(
            '/\b(phone|mobile|number|address|delivery|confirm|confirmed|confirmation|yes|yeah|yep|okay|ok)\b/i',
            $message
        ) === 1;

        if (! $isOrderFollowUp && count($messageTerms) >= 2) {
            if (! $selectedCatalogProduct) {
                return "I couldn't find that exact product in the catalog. Please check the product name or SKU, or contact support.";
            }

            $productText = mb_strtolower(
                ($selectedCatalogProduct['name'] ?? '')
                . ' '
                . ($selectedCatalogProduct['sku'] ?? '')
            );

            foreach ($selectedCatalogProduct['variants'] ?? [] as $variant) {
                $productText .= ' '
                    . ($variant['name'] ?? '')
                    . ' '
                    . ($variant['sku'] ?? '');
            }

            $productTerms = preg_split(
                '/[^\pL\pN]+/u',
                $productText,
                -1,
                PREG_SPLIT_NO_EMPTY
            ) ?: [];

            $matchingTerms = count(array_intersect(
                $messageTerms,
                array_unique($productTerms)
            ));

            if ($matchingTerms < 2) {
                Log::warning('AI selected a product that does not match the customer message.', [
                    'conversation_id' => $conversation->id,
                    'message' => $message,
                    'selected_product_id' => $selectedCatalogProduct['id'] ?? null,
                    'selected_product_name' => $selectedCatalogProduct['name'] ?? null,
                ]);

                return "I couldn't find that exact product in the catalog. Please check the product name or SKU, or contact support.";
            }
        }

        if (in_array($action, ['collect_details', 'await_confirmation'], true)) {
            $reply = $reply !== ''
                ? $reply
                : 'Please share the missing order details so I can prepare your request.';

            return $this->addOrderPageLink(
                $reply,
                $intent,
                $products
            );
        }

        if (
            $action !== 'create_order' ||
            ($intent['customer_confirmed'] ?? false) !== true
        ) {
            $reply = $reply !== ''
                ? $reply
                : 'Please confirm the product, quantity, and delivery address before I submit the request.';

            return $this->addOrderPageLink(
                $reply,
                $intent,
                $products
            );
        }

        try {
            $order = $this->chatOrderRequests->createPendingOrder(
                $conversation,
                [
                    'customer_confirmed' => true,
                    'customer_name' => $intent['customer_name'] ?? null,
                    'customer_phone' => $intent['customer_phone'] ?? null,
                    'customer_email' => $intent['customer_email'] ?? null,
                    'delivery_address' => $intent['delivery_address'] ?? null,
                    'delivery_charge' => null,
                    'items' => $intent['items'] ?? [],
                ]
            );
        } catch (ValidationException $exception) {
            Log::warning('Chat order request could not be created.', [
                'conversation_id' => $conversation->id,
                'errors' => $exception->errors(),
            ]);

            return 'I could not submit that request because product availability or details may have changed. Please check the product and variant details, then confirm again.';
        }

        $reply = "Your order request {$order->order_number} was sent to the organization for review. The organization will confirm availability and delivery charges.";

        return $this->addOrderPageLink(
            $reply,
            $intent,
            $products
        );
    }

    public function chat(
        int $organizationId,
        string $message,
        ?Conversation $conversation = null
    ): string {
        $organization = Organization::query()
            ->with([
                'aiSetting',
                'aiTrainingExamples',
                'aiKnowledgeEntries',
            ])
            ->findOrFail($organizationId);

        $aiSetting = $organization->aiSetting;

        $conversationHistory = $conversation
            ? $conversation->messages()
                ->latest()
                ->limit(20)
                ->get()
                ->reverse()
                ->map(fn ($chatMessage) =>
                    strtoupper($chatMessage->sender_type)
                    . ': '
                    . $chatMessage->message
                )
                ->implode("\n")
            : 'No previous conversation history.';

        if (
            $conversation
            && in_array($conversation->channel, ['website', 'facebook'], true)
        ) {
            $orderReply = $this->handleChatOrder($conversation, $message);

            if ($orderReply !== null) {
                return $orderReply;
            }
        }

        $trainingExamples = $organization->aiTrainingExamples
            ->map(fn ($example) => [
                'question' => $example->question,
                'answer' => $example->answer,
            ])
            ->values()
            ->all();

        $knowledgeEntries = $organization->aiKnowledgeEntries
            ->map(fn ($entry) => [
                'title' => $entry->title,
                'content' => $entry->content,
            ])
            ->values()
            ->all();

        $normalize = fn (string $text) => trim(
            preg_replace(
                '/\s+/u',
                ' ',
                preg_replace(
                    '/[^\pL\pN\s]/u',
                    ' ',
                    mb_strtolower($text)
                )
            )
        );

        $normalizedMessage = $normalize($message);

        foreach ($trainingExamples as $example) {
            if ($normalize($example['question']) === $normalizedMessage) {
                return $example['answer'];
            }
        }

        $assistantName = filled($aiSetting?->assistant_name)
            ? $aiSetting->assistant_name
            : 'TanovaFlow Assistant';

        $welcomeMessage = filled($aiSetting?->welcome_message)
            ? $aiSetting->welcome_message
            : 'No custom welcome message set.';

        $businessInstructions = filled($aiSetting?->instructions)
            ? $aiSetting->instructions
            : 'No additional business instructions set.';

        $responseLanguage = match ($aiSetting?->response_language ?? 'auto') {
            'bn' => 'Reply in Bangla.',
            'en' => 'Reply in English.',
            'both' => 'Give the answer in both Bangla and English.',
            default => 'Reply in the same language the customer used.',
        };

        $keywordPrompt = "
You route customer questions for a business assistant.

Assistant name:
{$assistantName}

Business instructions:
{$businessInstructions}

Language instruction:
{$responseLanguage}

Saved question and answer examples:
" . json_encode(
    $trainingExamples,
    JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
) . "

Saved business knowledge:
" . json_encode(
    $knowledgeEntries,
    JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
) . "

Recent conversation:
{$conversationHistory}

Return only valid JSON in this format:
{
    \"training_answer\": \"saved example answer if a saved example directly answers a non-product question, otherwise null\",
    \"knowledge_answer\": \"answer supported by saved business knowledge if it answers a non-product question, otherwise null\",
    \"product_keyword\": \"core product name or null\",
    \"variant_keyword\": \"requested variant or null\"
}

Rules:
- For product questions, set training_answer and knowledge_answer to null so the live product catalog is checked.
- Use saved answers only when they clearly answer the customer's non-product question.
- Use saved business knowledge only when it clearly answers the customer's non-product question.
- Do not invent business policies or details.
- If no saved example or knowledge answers the question, set both answers to null.
- Extract the complete product name when the customer provides it. Otherwise extract the most useful product search phrase.
- Do not include Markdown or conversational text.

Saved welcome message:
{$welcomeMessage}

Customer message:
{$message}
";

        $keywordText = $this->generateAIResponse(
            $organizationId,
            $keywordPrompt
        );

        $keywordText = trim($keywordText);
        $keywordText = preg_replace('/^```(?:json)?\s*/i', '', $keywordText) ?? $keywordText;
        $keywordText = preg_replace('/\s*```$/', '', $keywordText) ?? $keywordText;

        $extracted = json_decode($keywordText, true);

        if (is_array($extracted)) {
            $trainingAnswer = $extracted['training_answer'] ?? null;

            if (
                is_string($trainingAnswer) &&
                trim($trainingAnswer) !== ''
            ) {
                return trim($trainingAnswer);
            }

            $knowledgeAnswer = $extracted['knowledge_answer'] ?? null;

            if (
                is_string($knowledgeAnswer) &&
                trim($knowledgeAnswer) !== ''
            ) {
                return trim($knowledgeAnswer);
            }
        }

        $keyword = is_array($extracted)
            ? ($extracted['product_keyword'] ?? '')
            : '';

        $variant = is_array($extracted)
            ? ($extracted['variant_keyword'] ?? null)
            : null;

        $directProductMatches = Product::query()
            ->where('organization_id', $organizationId)
            ->where('status', 'active')
            ->where('is_draft', false)
            ->where('purchasable', true)
            ->whereNull('deleted_at')
            ->whereRaw(
                'LOWER(?) LIKE CONCAT("%", LOWER(name), "%")',
                [$message]
            )
            ->with('variants')
            ->get()
            ->sortByDesc(fn (Product $product) => mb_strlen($product->name))
            ->values();

        $stopWords = [
            'the', 'and', 'for', 'want', 'need', 'buy', 'order',
            'is', 'this', 'available', 'please', 'do', 'you',
            'have', 'has', 'it', 'in', 'stock', 'check', 'can',
            'confirm', 'confirmed', 'confirmation', 'yes', 'yeah', 'yep',
            'phone', 'mobile', 'number', 'address', 'delivery',
            'okay', 'ok',
        ];

        $termsFrom = function (string $text) use ($stopWords): array {
            $terms = preg_split(
                '/[^\pL\pN]+/u',
                mb_strtolower($text),
                -1,
                PREG_SPLIT_NO_EMPTY
            ) ?: [];

            return array_values(array_unique(array_filter(
                $terms,
                fn ($term) =>
                    mb_strlen($term) >= 3
                    && ! in_array($term, $stopWords, true)
            )));
        };

        $queryTerms = $termsFrom($message);
        $aiTerms = $termsFrom(
            trim((string) $keyword . ' ' . (string) ($variant ?? ''))
        );

        $isOrderFollowUp = preg_match(
            '/\b(phone|mobile|number|address|delivery|confirm|confirmed|confirmation|yes|yeah|yep|okay|ok)\b/i',
            $message
        ) === 1;

        $matchingTerms = count(array_intersect($queryTerms, $aiTerms));
        $requiredMatches = count($queryTerms) <= 1
            ? count($queryTerms)
            : (int) ceil(count($queryTerms) * 0.75);

        if (
            ! $isOrderFollowUp
            && $directProductMatches->isEmpty()
            && $queryTerms !== []
            && $matchingTerms < $requiredMatches
        ) {
            return "Sorry, I couldn't find that product in this organization's product catalog. Please check the product name or contact support.";
        }

        if ($directProductMatches->isNotEmpty()) {
            $products = $directProductMatches;
        } elseif (filled($keyword)) {
            $products = $this->productSearch->search(
                $organizationId,
                $keyword
            );
        } else {
            return "Could you please tell me which product you're interested in?";
        }

        $selectedProduct = null;
        $inventoryInfo = null;

        if ($variant) {
            foreach ($products as $product) {
                if (! $product->purchasable) {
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
            foreach ($products as $product) {
                if (! $product->purchasable) {
                    continue;
                }

                $inventory = $this->productInventory->check(
                    $organizationId,
                    $product->id
                );

                $availableVariants = [];

                if (! empty($inventory['variants'])) {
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

                if (! empty($availableVariants)) {
                    $selectedProduct = $product;
                    $inventoryInfo = [
                        'found' => true,
                        'product' => $product->name,
                        'variants' => $availableVariants,
                    ];

                    break;
                }
            }
        }

        if (! $selectedProduct) {
            return "Sorry, I couldn't find an available matching product or variant. Would you like me to connect you with our support team?";
        }

        $details = $this->productDetails->getDetails(
            $organizationId,
            $selectedProduct->id
        );

        $prompt = "
You are {$assistantName}, a friendly shopping assistant.

Use the saved welcome message only when it fits the customer's message.
Do not repeat it in every reply.

Saved welcome message:
{$welcomeMessage}

Business instructions:
{$businessInstructions}

Language instruction:
{$responseLanguage}

Recent conversation:
{$conversationHistory}

Answer using only the verified product information below.

Rules:
- Never invent prices, stock, colors, or product details.
- Verified inventory is the source of truth for availability.
- Mention all available variants for this product.
- Include each available variant's name, price, and stock.
- Do not include unavailable variants.
- If stock is 1, say only one item is available.
- If information is missing, offer human support.
- Start with one short sentence.
- Put each available variant on its own numbered line.
- Use this format: 1. Shade #01 — Price: 150.00 — Stock: 20
- Do not combine variants into one paragraph.
- Do not add a greeting unless the customer greets you.
- Do not include product URLs or website links. The application adds the product link once.
- Use plain text. Do not use bold markers or asterisks.
- Use the latest customer message to identify the product. Do not substitute a product mentioned earlier in the conversation.
- If the latest message includes a product code such as ER-54, return it as variant_keyword.

Customer message:
{$message}

Verified product details:
" . json_encode(
    $details,
    JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
) . "

Verified inventory:
" . json_encode(
    $inventoryInfo,
    JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
) . "
";

        $answer = $this->generateAIResponse(
            $organizationId,
            $prompt
        );

        return $this->appendProductLink(
            $answer,
            $selectedProduct->source_url
        );
    }
}