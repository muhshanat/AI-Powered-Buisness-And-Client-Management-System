<?php

namespace App\Services\AI;

use App\Models\Conversation;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ChatOrderRequestService
{
    public function createPendingOrder(
        Conversation $conversation,
        array $payload
    ): Order {
        $validated = Validator::make($payload, [
            'customer_confirmed' => ['required', 'accepted'],
            'customer_name' => ['nullable', 'string', 'max:255'],
            'customer_phone' => ['nullable', 'string', 'max:30'],
            'customer_email' => ['nullable', 'email', 'max:255'],
            'delivery_address' => ['required', 'string', 'max:2000'],
            'delivery_charge' => ['nullable', 'numeric', 'min:0'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'min:1'],
            'items.*.variant_id' => ['nullable', 'integer', 'min:1'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:999'],
        ])->validate();

        $customerName = trim(
            (string) ($validated['customer_name'] ?? $conversation->customer_name ?? '')
        );

        $customerPhone = trim(
            (string) ($validated['customer_phone'] ?? $conversation->customer_phone ?? '')
        );

        $customerEmail = trim(
            (string) ($validated['customer_email'] ?? $conversation->customer_email ?? '')
        );

        if ($customerName === '' || $customerPhone === '') {
            throw ValidationException::withMessages([
                'customer' => 'The customer name and phone number are required.',
            ]);
        }

        return DB::transaction(function () use (
            $conversation,
            $validated,
            $customerName,
            $customerPhone,
            $customerEmail
        ) {
            $subtotalInCents = 0;
            $orderLines = [];

            foreach ($validated['items'] as $index => $item) {
                $product = Product::query()
                    ->where('organization_id', $conversation->organization_id)
                    ->where('status', 'active')
                    ->where('is_draft', false)
                    ->where('purchasable', true)
                    ->lockForUpdate()
                    ->find($item['product_id']);

                if (! $product) {
                    throw ValidationException::withMessages([
                        "items.$index.product_id" =>
                            'A requested product is no longer available.',
                    ]);
                }

                $quantity = (int) $item['quantity'];
                $variant = null;
                $variantId = $item['variant_id'] ?? null;

                $hasPublishedVariants = $product->variants()
                    ->where('published', true)
                    ->exists();

                if ($hasPublishedVariants && ! $variantId) {
                    throw ValidationException::withMessages([
                        "items.$index.variant_id" =>
                            'Choose an available product variant.',
                    ]);
                }

                if ($variantId) {
                    $variant = ProductVariant::query()
                        ->where('product_id', $product->id)
                        ->where('published', true)
                        ->lockForUpdate()
                        ->find($variantId);

                    if (! $variant) {
                        throw ValidationException::withMessages([
                            "items.$index.variant_id" =>
                                'That product variant is unavailable.',
                        ]);
                    }

                    if (! $variant->stock_status || $variant->stock < $quantity) {
                        throw ValidationException::withMessages([
                            "items.$index.quantity" =>
                                'There is not enough stock for that variant.',
                        ]);
                    }

                    $unitPrice = (float) $variant->price;
                    $variantName = trim((string) $variant->title);

                    $productName = $variantName !== ''
                        && mb_strtolower($variantName)
                            !== mb_strtolower(trim($product->name))
                        ? $product->name . ' — ' . $variantName
                        : $product->name;
                } else {
                    if ($product->stock < $quantity) {
                        throw ValidationException::withMessages([
                            "items.$index.quantity" =>
                                'There is not enough stock for that product.',
                        ]);
                    }

                    $unitPrice = (float) $product->price;
                    $productName = $product->name;
                }

                $lineTotalInCents = (int) round($unitPrice * 100) * $quantity;
                $subtotalInCents += $lineTotalInCents;

                $orderLines[] = [
                    'product_id' => $product->id,
                    'product_name' => $productName,
                    'quantity' => $quantity,
                    'unit_price' => number_format($unitPrice, 2, '.', ''),
                    'total_price' => number_format(
                        $lineTotalInCents / 100,
                        2,
                        '.',
                        ''
                    ),
                ];
            }

            $deliveryCharge = (float) ($validated['delivery_charge'] ?? 0);
            $deliveryChargeInCents = (int) round($deliveryCharge * 100);
            $totalInCents = $subtotalInCents + $deliveryChargeInCents;

            $conversation->update([
                'customer_name' => $customerName,
                'customer_phone' => $customerPhone,
                'customer_email' => $customerEmail !== ''
                    ? $customerEmail
                    : $conversation->customer_email,
            ]);

            $order = Order::create([
                'organization_id' => $conversation->organization_id,
                'conversation_id' => $conversation->id,
                'source' => 'chat',
                'order_number' => 'CHAT-'
                    . now()->format('ymdHis')
                    . '-'
                    . Str::upper(Str::random(4)),
                'customer_name' => $customerName,
                'customer_email' => $customerEmail !== '' ? $customerEmail : null,
                'customer_phone' => $customerPhone,
                'delivery_address' => $validated['delivery_address'],
                'subtotal' => number_format(
                    $subtotalInCents / 100,
                    2,
                    '.',
                    ''
                ),
                'delivery_charge' => number_format(
                    $deliveryChargeInCents / 100,
                    2,
                    '.',
                    ''
                ),
                'total_amount' => number_format(
                    $totalInCents / 100,
                    2,
                    '.',
                    ''
                ),
                'payment_method' => null,
                'payment_status' => 'unpaid',
                'status' => 'pending',
                'notes' => 'Created from customer chat. Pending organization review.',
            ]);

            foreach ($orderLines as $orderLine) {
                $order->items()->create($orderLine);
            }

            return $order->load('items');
        });
    }
}