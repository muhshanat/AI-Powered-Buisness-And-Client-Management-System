<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\MessengerConnection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use App\Services\AI\AIAssistantService;

class MessengerWebhookController extends Controller
{
    public function verify(Request $request)
    {
        $mode = $request->query('hub_mode');
        $token = $request->query('hub_verify_token');
        $challenge = $request->query('hub_challenge');

        if (
            $mode === 'subscribe' &&
            $token === config('services.messenger.verify_token')
        ) {
            return response($challenge, 200);
        }

        return response('Verification failed', 403);
    }

    public function receive(
        Request $request,
        AIAssistantService $aiAssistant
    ) {
        $payload = $request->all();

        Log::info('Messenger Webhook Received', $payload);

        if (($payload['object'] ?? null) !== 'page') {
            return response('EVENT_RECEIVED', 200);
        }

        foreach ($payload['entry'] ?? [] as $entry) {
            foreach ($entry['messaging'] ?? [] as $event) {

                // Ignore messages sent by the Page itself.
                if (!empty($event['message']['is_echo'])) {
                    continue;
                }

                $pageId = $event['recipient']['id'] ?? null;
                $senderId = $event['sender']['id'] ?? null;
                $messageText = $event['message']['text'] ?? null;

                // Process incoming text messages only.
                if (!$pageId || !$senderId || !$messageText) {
                    continue;
                }

                // Identify the organization using its connected Page ID.
                $connection = MessengerConnection::where('page_id', $pageId)
                    ->where('is_connected', true)
                    ->first();

                if (!$connection) {
                    Log::warning('Messenger Page connection not found', [
                        'page_id' => $pageId,
                    ]);

                    continue;
                }

                // Default name if Facebook does not return profile details.
                $customerName = 'Facebook Customer';

                // Fetch the customer's Facebook profile.
                try {
                    $profileResponse = Http::timeout(5)->get(
                        "https://graph.facebook.com/v27.0/{$senderId}",
                        [
                            'fields' => 'first_name,last_name',
                            'access_token' => $connection->access_token,
                        ]
                    );

                    if ($profileResponse->successful()) {
                        $profile = $profileResponse->json();

                        $fullName = trim(
                            ($profile['first_name'] ?? '') . ' ' .
                            ($profile['last_name'] ?? '')
                        );

                        if ($fullName !== '') {
                            $customerName = $fullName;
                        }
                    } else {
                        Log::warning(
                            'Could not fetch Messenger customer profile',
                            [
                                'status' => $profileResponse->status(),
                                'response' => $profileResponse->json(),
                            ]
                        );
                    }

                } catch (\Throwable $e) {
                    Log::warning('Messenger profile request failed', [
                        'error' => $e->getMessage(),
                    ]);
                }

                // Save the conversation and incoming message.
                $conversation = DB::transaction(function () use (
                    $connection,
                    $senderId,
                    $messageText,
                    $event,
                    $customerName
                ) {
                    $messageTime = isset($event['timestamp'])
                        ? now()->setTimestamp(
                            (int) ($event['timestamp'] / 1000)
                        )
                        : now();

                    // Find the customer's existing conversation.
                    $conversation = Conversation::withTrashed()
                        ->where(
                            'organization_id',
                            $connection->organization_id
                        )
                        ->where('channel', 'facebook')
                        ->where('messenger_sender_id', $senderId)
                        ->first();

                    // Restore if previously deleted.
                    if ($conversation && $conversation->trashed()) {
                        $conversation->restore();
                    }

                    // Create a new conversation if necessary.
                    if (!$conversation) {
                        $conversation = Conversation::create([
                            'organization_id' => $connection->organization_id,
                            'public_token' => Str::random(64),
                            'customer_name' => $customerName,
                            'messenger_sender_id' => $senderId,
                            'subject' => 'Facebook Messenger',
                            'channel' => 'facebook',
                            'status' => 'open',
                            'last_message_at' => $messageTime,
                        ]);
                    } elseif (
                        $conversation->customer_name === 'Facebook Customer'
                        && $customerName !== 'Facebook Customer'
                    ) {
                        // Update the name of an existing customer.
                        $conversation->update([
                            'customer_name' => $customerName,
                        ]);
                    }

                    // Save the incoming customer message.
                    $conversation->messages()->create([
                        'sender_type' => 'customer',
                        'message' => $messageText,
                    ]);

                    // Update the latest message time.
                    $conversation->update([
                        'last_message_at' => $messageTime,
                    ]);

                    return $conversation;
                });

                // Generate an AI reply only for open conversations.
                if ($conversation->status === 'open') {
                    try {
                        $aiReply = $aiAssistant->chat(
                            $conversation->organization_id,
                            $messageText
                        );

                        Log::info('AI Messenger reply generated', [
                            'conversation_id' => $conversation->id,
                        ]);

                    } catch (\Throwable $e) {
                        Log::error('AI Messenger reply failed', [
                            'conversation_id' => $conversation->id,
                            'error' => $e->getMessage(),
                        ]);
                    }
                }
            }
        }

        return response('EVENT_RECEIVED', 200);
    }
}
