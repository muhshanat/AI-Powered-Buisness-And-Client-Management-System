@php
    $channel = strtolower($channel ?? 'website');
@endphp

<span class="inbox-platform-mark channel-mark-{{ $channel }}"
      title="{{ ucfirst($channel) }}"
      aria-label="{{ ucfirst($channel) }}">

    @if($channel === 'facebook')
        <svg viewBox="0 0 24 24" aria-hidden="true">
            <path fill="currentColor"
                  d="M13.5 21v-8h2.7l.4-3.1h-3.1V8c0-.9.3-1.5 1.6-1.5h1.7V3.7c-.3 0-1.3-.1-2.5-.1-2.5 0-4.2 1.5-4.2 4.3v2.1H7.3v3.1h2.8v8h3.4z"/>
        </svg>
    @elseif($channel === 'instagram')
        <svg viewBox="0 0 24 24" aria-hidden="true">
            <rect x="3" y="3" width="18" height="18" rx="5"
                  fill="none" stroke="currentColor" stroke-width="2"/>
            <circle cx="12" cy="12" r="4"
                    fill="none" stroke="currentColor" stroke-width="2"/>
            <circle cx="17.5" cy="6.8" r="1.2" fill="currentColor"/>
        </svg>
    @elseif($channel === 'whatsapp')
        <svg viewBox="0 0 24 24" aria-hidden="true">
            <path d="M20 11.7a8 8 0 0 1-11.8 7L4 20l1.2-4A8 8 0 1 1 20 11.7Z"
                  fill="none" stroke="currentColor" stroke-width="1.8"
                  stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M9 8.2c.2-.4.4-.4.7-.4h.5c.2 0 .4.1.5.4l.8 1.8c.1.2 0 .4-.1.6l-.6.7c.5 1 1.3 1.8 2.4 2.3l.7-.8c.2-.2.4-.2.6-.1l1.7.8c.3.1.4.3.4.5v.5c0 .3-.2.6-.5.7-.5.2-1.2.3-2 .1-2.4-.6-4.7-2.8-5.2-5.2-.2-.8-.1-1.4.1-1.9Z"
                  fill="currentColor"/>
        </svg>
    @else
        <svg viewBox="0 0 24 24" aria-hidden="true">
            <circle cx="12" cy="12" r="9" fill="none"
                    stroke="currentColor" stroke-width="2"/>
            <path d="M3 12h18M12 3a15 15 0 0 1 0 18M12 3a15 15 0 0 0 0 18"
                  fill="none" stroke="currentColor" stroke-width="1.5"/>
        </svg>
    @endif
</span>