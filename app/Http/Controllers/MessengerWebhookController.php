<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\MessengerConnection;
use App\Services\AI\AIAssistantService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class MessengerWebhookController extends Controller
{
    public function verify(Request $request)
    {
        $mode = $request->query('hub_mode');
        $token = $request->query('hub_verify_token');
        $challenge = $request->query('hub_challenge');

        if (
            $mode === 'subscribe'
            && $token === config('services.messenger.verify_token')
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
                if (! empty($event['message']['is_echo'])) {
                    continue;
                }

                $pageId = $event['recipient']['id'] ?? null;
                $senderId = $event['sender']['id'] ?? null;
                $messageText = $event['message']['text'] ?? null;

                if (! $pageId || ! $senderId || ! $messageText) {
                    continue;
                }

                $connection = MessengerConnection::query()
                    ->where('page_id', $pageId)
                    ->where('is_connected', true)
                    ->first();

                if (! $connection) {
                    Log::warning('Messenger Page connection not found', [
                        'page_id' => $pageId,
                    ]);

                    continue;
                }

                $customerName = 'Facebook Customer';
                $customerAvatarUrl = null;

                try {
                    $profileResponse = Http::timeout(5)->get(
                        "https://graph.facebook.com/v27.0/{$senderId}",
                        [
                            'fields' => 'first_name,last_name,profile_pic',
                            'access_token' => $connection->access_token,
                        ]
                    );

                    if ($profileResponse->successful()) {
                        $profile = $profileResponse->json();

                        $fullName = trim(
                            ($profile['first_name'] ?? '')
                            . ' '
                            . ($profile['last_name'] ?? '')
                        );

                        if ($fullName !== '') {
                            $customerName = $fullName;
                        }

                        $customerAvatarUrl = $profile['profile_pic'] ?? null;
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

                $conversation = DB::transaction(function () use (
                    $connection,
                    $senderId,
                    $messageText,
                    $event,
                    $customerName,
                    $customerAvatarUrl
                ) {
                    $messageTime = isset($event['timestamp'])
                        ? now()->setTimestamp(
                            (int) ($event['timestamp'] / 1000)
                        )
                        : now();

                    $conversation = Conversation::withTrashed()
                        ->where('organization_id', $connection->organization_id)
                        ->where('channel', 'facebook')
                        ->where('messenger_sender_id', $senderId)
                        ->first();

                    if ($conversation && $conversation->trashed()) {
                        $conversation->restore();
                    }

                    if (! $conversation) {
                        $conversation = Conversation::create([
                            'organization_id' => $connection->organization_id,
                            'public_token' => Str::random(64),
                            'customer_name' => $customerName,
                            'customer_avatar_url' => $customerAvatarUrl,
                            'messenger_sender_id' => $senderId,
                            'subject' => 'Facebook Messenger',
                            'channel' => 'facebook',
                            'status' => 'open',
                            'last_message_at' => $messageTime,
                        ]);
                    } else {
                        $updates = [];

                        if (
                            $conversation->customer_name === 'Facebook Customer'
                            && $customerName !== 'Facebook Customer'
                        ) {
                            $updates['customer_name'] = $customerName;
                        }

                        if (
                            $customerAvatarUrl
                            && $conversation->customer_avatar_url !== $customerAvatarUrl
                        ) {
                            $updates['customer_avatar_url'] = $customerAvatarUrl;
                        }

                        if ($updates) {
                            $conversation->update($updates);
                        }
                    }

                    $conversation->messages()->create([
                        'sender_type' => 'customer',
                        'message' => $messageText,
                    ]);

                    $conversation->update([
                        'last_message_at' => $messageTime,
                    ]);

                    return $conversation;
                });

                if ($conversation->status !== 'open') {
                    continue;
                }

                try {
                    $aiReply = $aiAssistant->chat(
                        $conversation->organization_id,
                        $messageText,
                        $conversation
                    );

                    $sendResponse = Http::timeout(15)->post(
                        'https://graph.facebook.com/v27.0/'
                            . $connection->page_id
                            . '/messages?access_token='
                            . urlencode($connection->access_token),
                        [
                            'recipient' => [
                                'id' => $senderId,
                            ],
                            'messaging_type' => 'RESPONSE',
                            'message' => [
                                'text' => $aiReply,
                            ],
                        ]
                    );

                    $sendResponse->throw();

                    $conversation->messages()->create([
                        'sender_type' => 'organization',
                        'message' => $aiReply,
                    ]);

                    $conversation->update([
                        'last_message_at' => now(),
                    ]);

                    Log::info('AI Messenger reply sent', [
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

        return response('EVENT_RECEIVED', 200);
    }
}