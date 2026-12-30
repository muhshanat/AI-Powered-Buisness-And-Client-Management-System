@extends('organization.layouts.app')

@section('title', 'Set Up Two Factor Authentication')

@section('content')
<div class="settings-page">
    <div class="settings-card">
        <h1>Set Up Two Factor Authentication</h1>
        <p>Scan this QR code with an authenticator app, then enter its six digit code below.</p>

      <div class="qr-code">
    {!! \SimpleSoftwareIO\QrCode\Facades\QrCode::size(220)->generate($otpauthUrl) !!}
</div>

<p>
    If you can’t scan the QR code, choose
    <strong>Enter setup key manually</strong> in your authenticator app.
    Select a time based code and use this key:
</p>

<p class="secret-key">{{ $secret }}</p>

        

        <form method="POST" action="{{ route('organization.two-factor.enable') }}">
            @csrf

            <label for="code">Six digit code</label>
            <input
                id="code"
                name="code"
                type="text"
                inputmode="numeric"
                autocomplete="one-time-code"
                pattern="[0-9]{6}"
                maxlength="6"
                required
            >

            @error('code')
                <p class="error-message">{{ $message }}</p>
            @enderror

            <button type="submit">Enable 2FA</button>
        </form>

        <a href="{{ route('organization.settings.index') }}">Back to Organization Settings</a>
    </div>
</div>
@endsection

@push('styles')
<style>
    .settings-page {
        max-width: 760px;
        margin: 36px auto;
        padding: 0 20px;
    }

    .settings-card {
        padding: 30px;
        background: #fff;
        border: 1px solid #d9e3ef;
        border-radius: 14px;
        color: #17395f;
    }

    .settings-card h1 {
        margin: 0 0 10px;
        font-size: 25px;
    }

    .settings-card > p {
        color: #687f99;
    }

    .qr-code {
        display: flex;
        justify-content: center;
        margin: 24px 0;
    }

    .secret-label {
        margin-bottom: 8px;
        font-weight: 600;
    }

    .secret-key {
        display: block;
        overflow-wrap: anywhere;
        padding: 12px;
        background: #f2f6fb;
        border-radius: 8px;
    }

    .settings-card form {
        display: grid;
        gap: 10px;
        max-width: 360px;
        margin: 24px 0;
    }

    .settings-card input {
        padding: 12px;
        border: 1px solid #ccd9e8;
        border-radius: 8px;
        font: inherit;
    }

    .settings-card button {
        width: fit-content;
        padding: 11px 18px;
        border: 0;
        border-radius: 8px;
        background: #287bd1;
        color: #fff;
        font-weight: 600;
        cursor: pointer;
    }

    .error-message {
        margin: 0;
        color: #c62828;
    }
</style>
@endpush