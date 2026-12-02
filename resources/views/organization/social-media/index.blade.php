@extends('organization.layouts.app')

@section('title', 'Social Media')
@section('heading', 'Social Media Connections')

@push('styles')
<style>
    .social-page-intro {
        margin-bottom: 22px;
        color: #647f9c;
        font-size: 13px;
    }

    .success-alert,
    .error-alert {
        border-radius: 8px;
        padding: 12px 14px;
        margin-bottom: 18px;
        font-size: 13px;
    }

    .success-alert {
        background: #e4f8ed;
        color: #16834b;
        border: 1px solid #b7ebc9;
    }

    .error-alert {
        background: #fff0f0;
        color: #c03945;
        border: 1px solid #f5c2c7;
    }

    .social-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px;
    }

    .social-card {
        background: #fff;
        border: 1px solid #d5e0ec;
        border-radius: 14px;
        padding: 28px 22px;
        box-shadow: 0 4px 12px rgba(30, 65, 100, 0.05);
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        min-height: 240px;
    }

    .social-icon {
        width: 64px;
        height: 64px;
        border-radius: 18px;
        display: grid;
        place-items: center;
        color: #fff;
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 16px;
    }

    .social-icon.facebook { background: #1877f2; }
    .social-icon.instagram {
        background: linear-gradient(135deg, #f58529, #dd2a7b 50%, #8134af);
    }
    .social-icon.whatsapp { background: #25d366; }

    .social-card h2 {
        font-size: 16px;
        color: #153b60;
        margin-bottom: 8px;
    }

    .social-card p {
        font-size: 12px;
        color: #71869d;
        line-height: 1.5;
        margin-bottom: 18px;
        flex: 1;
    }

    .status-pill {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
        margin-bottom: 16px;
        background: #fff4df;
        color: #b7791f;
    }

    .status-pill.connected {
        background: #e4f8ed;
        color: #16834b;
    }

    .connect-btn,
    .disconnect-btn {
        width: 100%;
        border: none;
        border-radius: 9px;
        padding: 12px 14px;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        text-decoration: none;
        display: inline-block;
        box-sizing: border-box;
        text-align: center;
    }

    .connect-btn {
        color: #fff;
    }

    .connect-btn.facebook { background: #1877f2; }
    .connect-btn.instagram { background: #dd2a7b; }
    .connect-btn.whatsapp { background: #25d366; }

    .disconnect-btn {
        background: #fff0f0;
        color: #c03945;
        border: 1px solid #f5c2c7;
    }

    .page-picker {
        background: #fff;
        border: 1px solid #d5e0ec;
        border-radius: 14px;
        padding: 22px;
        margin-bottom: 18px;
        box-shadow: 0 4px 12px rgba(30, 65, 100, 0.05);
    }

    .page-picker h3 {
        font-size: 15px;
        color: #153b60;
        margin-bottom: 8px;
    }

    .page-picker p {
        font-size: 12px;
        color: #71869d;
        margin-bottom: 14px;
    }

    .page-picker select {
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #d5e0ec;
        border-radius: 8px;
        margin-bottom: 12px;
        font-size: 13px;
    }

    @media (max-width: 900px) {
        .social-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')
<p class="social-page-intro">
    Connect your social channels so customer messages appear in Conversations.
</p>

@if(session('success'))
    <div class="success-alert">{{ session('success') }}</div>
@endif

@if($errors->any())
    <div class="error-alert">
        {{ $errors->first() }}
    </div>
@endif

@if(!empty($facebookPages))
    <div class="page-picker">
        <h3>Select a Facebook Page</h3>
        <p>Your Facebook account has multiple Pages. Choose one to connect.</p>

        <form method="POST" action="{{ route('organization.social-media.facebook.select-page') }}">
            @csrf
            <select name="page_id" required>
                @foreach($facebookPages as $page)
                    <option value="{{ $page['id'] }}">{{ $page['name'] }}</option>
                @endforeach
            </select>
            <button type="submit" class="connect-btn facebook">Connect selected Page</button>
        </form>
    </div>
@endif

<div class="social-grid">

    <div class="social-card">
        <div class="social-icon facebook">f</div>
        <h2>Facebook</h2>
        <p>Connect your Facebook Page for Messenger chats.</p>

        <span class="status-pill {{ $facebookConnected ? 'connected' : '' }}">
            {{ $facebookConnected ? 'Connected' : 'Not connected' }}
        </span>

        @if($facebookConnected)
            <form method="POST" action="{{ route('organization.social-media.disconnect') }}">
                @csrf
                <input type="hidden" name="channel" value="facebook">
                <button type="submit" class="disconnect-btn">Disconnect</button>
            </form>
        @else
            <a
                href="{{ route('organization.social-media.facebook.redirect') }}"
                class="connect-btn facebook"
            >
                Connect with Facebook
            </a>
        @endif
    </div>

    <div class="social-card">
        <div class="social-icon instagram">◎</div>
        <h2>Instagram</h2>
        <p>Connect Instagram to receive and reply to DMs.</p>

        <span class="status-pill {{ $instagramConnected ? 'connected' : '' }}">
            {{ $instagramConnected ? 'Connected' : 'Not connected' }}
        </span>

        @if($instagramConnected)
            <form method="POST" action="{{ route('organization.social-media.disconnect') }}">
                @csrf
                <input type="hidden" name="channel" value="instagram">
                <button type="submit" class="disconnect-btn">Disconnect</button>
            </form>
        @else
            <form method="POST" action="{{ route('organization.social-media.connect-instagram') }}">
                @csrf
                <button type="submit" class="connect-btn instagram">Connect with Instagram</button>
            </form>
        @endif
    </div>

    <div class="social-card">
        <div class="social-icon whatsapp">W</div>
        <h2>WhatsApp</h2>
        <p>Connect WhatsApp Business for customer messaging.</p>

        <span class="status-pill {{ $whatsappConnected ? 'connected' : '' }}">
            {{ $whatsappConnected ? 'Connected' : 'Not connected' }}
        </span>

        @if($whatsappConnected)
            <form method="POST" action="{{ route('organization.social-media.disconnect') }}">
                @csrf
                <input type="hidden" name="channel" value="whatsapp">
                <button type="submit" class="disconnect-btn">Disconnect</button>
            </form>
        @else
            <form method="POST" action="{{ route('organization.social-media.connect-whatsapp') }}">
                @csrf
                <button type="submit" class="connect-btn whatsapp">Connect with WhatsApp</button>
            </form>
        @endif
    </div>

</div>
@endsection
