<?php

namespace App\Http\Controllers\Organization;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\Rule;

class ConversationController extends Controller
{
    private function currentOrganization()
    {
        return auth('organization')->user()
            ->organizations()
            ->where('organizations.status', 'approved')
            ->wherePivot('is_active', true)
            ->firstOrFail();
    }

    private function conversationList($organization)
    {
        return $organization->conversations()
            ->withCount('messages')
            ->with([
                'messages' => function ($query) {
                    $query->latest()->limit(1);
                },
            ])
            ->orderByDesc('last_message_at')
            ->paginate(20);
    }

    public function index()
    {
        $organization = $this->currentOrganization();
        $conversations = $this->conversationList($organization);

        return view('organization.conversations.index', compact(
            'organization',
            'conversations'
        ));
    }

    public function show(Conversation $conversation)
    {
        $organization = $this->currentOrganization();

        abort_unless(
            $conversation->organization_id === $organization->id,
            404
        );

        $conversations = $this->conversationList($organization);

        $conversation->load([
            'messages' => function ($query) {
                $query->orderBy('created_at');
            },
        ]);

        return view('organization.conversations.show', compact(
            'organization',
            'conversation',
            'conversations'
        ));
    }

    public function store(Request $request, Conversation $conversation)
    {
        $organization = $this->currentOrganization();

        abort_unless(
            $conversation->organization_id === $organization->id,
            404
        );

        abort_if(
            $conversation->status === 'closed',
            403,
            'This conversation is closed.'
        );

        $validated = $request->validate([
            'message' => ['nullable', 'string', 'max:5000'],
            'attachment' => ['nullable', 'file', 'max:5120'],
        ]);

        if (empty($validated['message']) && ! $request->hasFile('attachment')) {
            return back()->withErrors([
                'message' => 'Please enter a message or attach a file.',
            ]);
        }

        if ($conversation->channel === 'facebook') {
            if ($request->hasFile('attachment')) {
                return back()->withErrors([
                    'attachment' => 'Facebook attachments are not supported yet. Please send text only.',
                ]);
            }

            if (empty($validated['message'])) {
                return back()->withErrors([
                    'message' => 'Please enter a message.',
                ]);
            }

            $connection = $organization->messengerConnection;

            if (
                ! $connection
                || ! $connection->is_connected
                || ! $connection->access_token
            ) {
                return back()->withErrors([
                    'message' => 'Facebook Messenger is not connected.',
                ]);
            }

            $response = Http::post(
                'https://graph.facebook.com/v27.0/'
                    . $connection->page_id
                    . '/messages?access_token='
                    . urlencode($connection->access_token),
                [
                    'recipient' => [
                        'id' => $conversation->messenger_sender_id,
                    ],
                    'messaging_type' => 'RESPONSE',
                    'message' => [
                        'text' => $validated['message'],
                    ],
                ]
            );

            if (! $response->successful()) {
                \Log::error('Messenger reply failed', [
                    'conversation_id' => $conversation->id,
                    'response' => $response->json(),
                ]);

                return back()->withErrors([
                    'message' => 'Facebook could not send your reply. Check the Messenger connection and messaging permissions.',
                ]);
            }
        }

        $attachment = null;

        if ($request->hasFile('attachment')) {
            $attachment = $request->file('attachment')
                ->store('conversation-attachments', 'public');
        }

        $conversation->messages()->create([
            'sender_type' => 'organization',
            'message' => $validated['message'] ?? '',
            'attachment' => $attachment,
        ]);

        $conversation->update([
            'last_message_at' => now(),
        ]);

        return redirect()
            ->route('organization.conversations.show', $conversation->id)
            ->with('success', 'Message sent successfully.');
    }

    public function update(Request $request, Conversation $conversation)
    {
        $organization = $this->currentOrganization();

        abort_unless(
            $conversation->organization_id === $organization->id,
            404
        );

        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in(['open', 'pending', 'closed']),
            ],
        ]);

        $conversation->update($validated);

        return redirect()
            ->route('organization.conversations.show', $conversation->id)
            ->with('success', 'Conversation status updated successfully.');
    }
}