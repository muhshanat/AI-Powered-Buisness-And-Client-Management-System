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
                    'facebook' => 'Facebook Messenger',
                    'instagram' => 'Instagram',
                    'whatsapp' => 'WhatsApp',
                    'sms' => 'SMS',
                    default => 'Website chat',
                };

                $latestMessage = $item->messages->first();
            @endphp

            <a class="inbox-list-item"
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

    <main class="inbox-empty-panel">
        <div class="inbox-empty-content">
            <h2>Select a conversation</h2>
            <p>Choose a customer from the inbox to view and reply to their messages.</p>
        </div>
    </main>

</div>
@endsection