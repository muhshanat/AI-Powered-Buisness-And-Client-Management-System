<?php

namespace App\Jobs;

use App\Models\Conversation;
use App\Models\Message;
use App\Services\AI\AIAssistantService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Throwable;

class GenerateAIReply implements ShouldQueue
{
    use Queueable;

    // Retry temporary Gemini failures up to 3 times.
    public int $tries = 3;

    public array $backoff = [10, 30, 60];

    public int $timeout = 120;

    public function __construct(
        public int $conversationId,
        public int $customerMessageId
    ) {
    }

    public function handle(AIAssistantService $aiAssistant): void
    {
        $conversation = Conversation::find($this->conversationId);

        if (!$conversation || $conversation->status !== 'open') {
            return;
        }

        $customerMessage = Message::where('conversation_id', $conversation->id)
            ->whereKey($this->customerMessageId)
            ->where('sender_type', 'customer')
            ->first();

        if (!$customerMessage) {
            return;
        }

        $aiReply = $aiAssistant->chat(
            $conversation->organization_id,
            $customerMessage->message
        );

        $conversation->messages()->create([
            'sender_type' => 'organization',
            'message' => $aiReply,
        ]);

        $conversation->update([
            'last_message_at' => now(),
        ]);
    }

    public function failed(?Throwable $exception): void
    {
        $conversation = Conversation::find($this->conversationId);

        if (!$conversation || $conversation->status !== 'open') {
            return;
        }

        $conversation->messages()->create([
            'sender_type' => 'organization',
            'message' => 'I am sorry, but our AI assistant is temporarily unavailable. Please try again later or wait for our support team to assist you.',
        ]);

        $conversation->update([
            'last_message_at' => now(),
        ]);
    }
}
