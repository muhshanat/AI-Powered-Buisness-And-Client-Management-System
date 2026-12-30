@extends('organization.layouts.app')

@section('title', 'Conversations')
@section('heading', 'Conversations')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/organization-conversations.css') }}">
@endpush

@section('content')
<div class="inbox-page">

    <aside class="inbox-list">
        <div class="inbox-list-header">
            <h2>Inbox</h2>
            <span>{{ $conversations->total() }}</span>
        </div>

        @forelse($conversations as $item)
            @php
                $channel = strtolower($item->channel ?? 'website');

                $channelLabel = match ($channel) {
                    'facebook' => 'Facebook',
                    'instagram' => 'Instagram',
                    'whatsapp' => 'WhatsApp',
                    'sms' => 'SMS',
                    default => 'Website',
                };

                $latestMessage = $item->messages->first();
            @endphp

            <a class="inbox-list-item {{ $item->id === $conversation->id ? 'selected' : '' }}"
               href="{{ route('organization.conversations.show', $item->id) }}">

                <span class="inbox-avatar-wrap">
                    @if($item->customer_avatar_url)
                        <img class="inbox-customer-photo"
                             src="{{ $item->customer_avatar_url }}"
                             alt="{{ $item->customer_name }}"
                             loading="lazy">
                    @else
                        <span class="inbox-customer-avatar">
                            {{ mb_strtoupper(mb_substr($item->customer_name ?: 'C', 0, 1)) }}
                        </span>
                    @endif

                    @include('organization.conversations.partials.channel-icon', [
                        'channel' => $channel,
                    ])
                </span>

                <span class="inbox-item-content">
                    <span class="inbox-item-top">
                        <strong>{{ $item->customer_name }}</strong>
                        <small>
                            {{ $item->last_message_at
                                ? $item->last_message_at->format('h:i A')
                                : '' }}
                        </small>
                    </span>

                    <span class="inbox-item-preview">
                        {{ $latestMessage?->message
                            ?: ($latestMessage?->attachment ? 'Attachment' : 'No messages yet') }}
                    </span>

                    <span class="inbox-item-bottom">
                        <small>{{ $channelLabel }}</small>
                        <span class="conversation-badge {{ $item->status }}">
                            {{ ucfirst($item->status) }}
                        </span>
                    </span>
                </span>
            </a>
        @empty
            <div class="inbox-empty-list">
                No conversations yet.
            </div>
        @endforelse

        @if($conversations->hasPages())
            <div class="inbox-pagination">
                {{ $conversations->links() }}
            </div>
        @endif
    </aside>

    <main class="inbox-chat-panel">
        @php
            $channel = strtolower($conversation->channel ?? 'website');

            $channelLabel = match ($channel) {
                'facebook' => 'Facebook Messenger',
                'instagram' => 'Instagram',
                'whatsapp' => 'WhatsApp',
                'sms' => 'SMS',
                default => 'Website chat',
            };

            $customerInitial = mb_strtoupper(
                mb_substr($conversation->customer_name ?: 'C', 0, 1)
            );
        @endphp

        <header class="inbox-chat-header">
            <div class="inbox-chat-person">
                @if($conversation->customer_avatar_url)
                    <img class="inbox-customer-photo inbox-header-photo"
                         src="{{ $conversation->customer_avatar_url }}"
                         alt="{{ $conversation->customer_name }}">
                @else
                    <span class="inbox-customer-avatar">
                        {{ $customerInitial }}
                    </span>
                @endif

                <div class="inbox-chat-identity">
                    <h2>{{ $conversation->customer_name }}</h2>

                    <div class="inbox-chat-meta">
                        <span class="inbox-channel-pill channel-{{ $channel }}">
                            {{ $channelLabel }}
                        </span>

                        @if($conversation->customer_phone)
                            <span>{{ $conversation->customer_phone }}</span>
                        @elseif($conversation->customer_email)
                            <span>{{ $conversation->customer_email }}</span>
                        @endif
                    </div>
                </div>
            </div>

            <form action="{{ route('organization.conversations.update', $conversation->id) }}"
                  method="POST"
                  class="inbox-status-form">
                @csrf
                @method('PUT')

                <select name="status" aria-label="Conversation status">
                    <option value="open" {{ $conversation->status === 'open' ? 'selected' : '' }}>
                        Open
                    </option>
                    <option value="pending" {{ $conversation->status === 'pending' ? 'selected' : '' }}>
                        Pending
                    </option>
                    <option value="closed" {{ $conversation->status === 'closed' ? 'selected' : '' }}>
                        Closed
                    </option>
                </select>

                <button type="submit">Update</button>
            </form>
        </header>

        @if(session('success'))
            <div class="success-alert inbox-alert">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="error-alert inbox-alert">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <div class="chat-messages inbox-chat-messages">
            @forelse($conversation->messages as $message)
                <div class="message-row {{ $message->sender_type === 'organization' ? 'outgoing' : 'incoming' }}">
                    <div class="message-bubble">
                        <span class="message-sender">
                            {{ $message->sender_type === 'organization'
                                ? $organization->name
                                : $conversation->customer_name }}
                        </span>

                        @if($message->message)
                           @php
    $messageText = e($message->message);

    $messageText = preg_replace_callback(
        '~https?://[^\s<]+~',
        function ($matches) {
            $url = $matches[0];

            return '<a href="' . $url . '" target="_blank" rel="noopener noreferrer">'
                . $url
                . '</a>';
        },
        $messageText
    );
@endphp

<p>{!! nl2br($messageText) !!}</p>


                        @endif

                        @if($message->attachment)
                            <a href="{{ asset('storage/' . $message->attachment) }}"
                               target="_blank"
                               rel="noopener noreferrer">
                                View attachment
                            </a>
                        @endif

                        <small>{{ $message->created_at->format('d M Y, h:i A') }}</small>
                    </div>
                </div>
            @empty
                <div class="empty-chat">
                    No messages in this conversation yet.
                </div>
            @endforelse
        </div>

        @if(in_array($conversation->status, ['open', 'pending']))
            <form action="{{ route('organization.conversations.store', $conversation->id) }}"
                  method="POST"
                  enctype="multipart/form-data"
                  class="message-form inbox-message-form">
                @csrf

                <textarea name="message"
                          rows="3"
                          placeholder="Write a reply...">{{ old('message') }}</textarea>

                <div class="inbox-compose-bottom">
                    <input type="file" name="attachment" aria-label="Attach a file">
                    <button type="submit" class="btn btn-view">Send</button>
                </div>
            </form>
        @else
            <div class="conversation-closed-notice" role="status">
                <span class="closed-notice-icon" aria-hidden="true">i</span>

                <div class="closed-notice-text">
                    <strong>This conversation is closed</strong>
                    <span>Change the status to Open or Pending above to reply.</span>
                </div>
            </div>
        @endif
    </main>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const chat = document.querySelector('.inbox-chat-messages');

        if (chat) {
            requestAnimationFrame(() => {
                chat.scrollTop = chat.scrollHeight;
            });
        }
    });
</script>
@endpush