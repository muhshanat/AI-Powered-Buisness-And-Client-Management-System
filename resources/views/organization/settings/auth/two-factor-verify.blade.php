@extends('organization.layouts.app')

@section('title', 'Verify Your Login')

@section('content')
<div class="two-factor-page">
    <div class="two-factor-card">
        <h1>Verify it’s you</h1>
        <p>Enter the six digit code from your authenticator app to finish signing in.</p>

        <form method="POST" action="{{ route('organization.two-factor.verify.submit') }}">
            @csrf

            <label for="code">Authenticator code</label>
            <input
                id="code"
                name="code"
                type="text"
                inputmode="numeric"
                autocomplete="one-time-code"
                pattern="[0-9]{6}"
                maxlength="6"
                required
                autofocus
            >

            @error('code')
                <p class="error-message">{{ $message }}</p>
            @enderror

            <button type="submit">Verify and Continue</button>
        </form>
    </div>
</div>
@endsection

@push('styles')
<style>
    .two-factor-page {
        display: grid;
        min-height: 65vh;
        place-items: center;
        padding: 24px;
    }

    .two-factor-card {
        width: min(100%, 460px);
        padding: 30px;
        background: #fff;
        border: 1px solid #d9e3ef;
        border-radius: 14px;
        color: #17395f;
    }

    .two-factor-card h1 {
        margin: 0 0 10px;
        font-size: 25px;
    }

    .two-factor-card > p {
        color: #687f99;
    }

    .two-factor-card form {
        display: grid;
        gap: 12px;
        margin-top: 24px;
    }

    .two-factor-card input {
        padding: 12px;
        border: 1px solid #ccd9e8;
        border-radius: 8px;
        font: inherit;
    }

    .two-factor-card button {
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