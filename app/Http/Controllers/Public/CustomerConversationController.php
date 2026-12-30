<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\Organization;
use App\Services\AI\AIAssistantService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use RuntimeException;

class CustomerConversationController extends Controller
{
    public function create(int $organizationId)
    {
        $organization = Organization::where('status', 'approved')
            ->findOrFail($organizationId);

        return view('public.chat.create', compact('organization'));
    }

    public function store(Request $request, int $organizationId)
    {
        $organization = Organization::where('status', 'approved')
            ->findOrFail($organizationId);

        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_email' => ['nullable', 'email', 'max:255'],
            'customer_phone' => ['required', 'string', 'max:30'],
            'subject' => ['nullable', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        $conversation = $organization->conversations()->create([
            'public_token' => Str::random(64),
            'customer_name' => $validated['customer_name'],
            'customer_email' => $validated['customer_email'] ?? null,
            'customer_phone' => $validated['customer_phone'],
            'subject' => $validated['subject'] ?? 'General Inquiry',
            'channel' => 'website',
            'status' => 'open',
            'last_message_at' => now(),
        ]);

        $conversation->messages()->create([
            'sender_type' => 'customer',
            'message' => $validated['message'],
        ]);

        return redirect()
            ->route('public.chat.show', $conversation->public_token)
            ->with('success', 'Your message has been sent successfully.');
    }

    public function show(string $token)
    {
        $conversation = Conversation::where('public_token', $token)
            ->where('channel', 'website')
            ->with('messages')
            ->firstOrFail();

        return view('public.chat.show', compact('conversation'));
    }

    public function reply(
        Request $request,
        string $token,
        AIAssistantService $aiAssistant
    ) {
         set_time_limit(120);
         
        $conversation = Conversation::where('public_token', $token)
            ->where('channel', 'website')
            ->firstOrFail();

        abort_if(
            $conversation->status === 'closed',
            403,
            'This conversation is closed.'
        );

        $validated = $request->validate([
            'message' => ['required', 'string', 'max:5000'],
        ]);

        $conversation->messages()->create([
            'sender_type' => 'customer',
            'message' => $validated['message'],
        ]);

        $conversation->update([
            'last_message_at' => now(),
        ]);

        if ($conversation->status === 'open') {
            try {
                $aiReply = trim((string) $aiAssistant->chat(
                    $conversation->organization_id,
                    $validated['message'],
                    $conversation
                ));

                if ($aiReply === '') {
                    throw new RuntimeException(
                        'The AI assistant returned an empty reply.'
                    );
                }
            } catch (\Throwable $e) {
                Log::error('AI customer chat reply failed', [
                    'conversation_id' => $conversation->id,
                    'error' => $e->getMessage(),
                ]);

                $aiReply = 'Sorry, I can’t answer that right now. Please try again or contact our support team.';
            }

            $conversation->messages()->create([
                'sender_type' => 'organization',
                'message' => $aiReply,
            ]);

            $conversation->update([
                'last_message_at' => now(),
            ]);
        }

        return redirect()
            ->route('public.chat.show', $conversation->public_token)
            ->with('success', 'Your message has been sent.');
    }
}