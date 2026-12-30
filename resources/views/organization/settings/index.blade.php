@extends('organization.layouts.app')

@section('title', 'Organization Settings')
@section('heading', 'Organization Settings')

@push('styles')
<style>
    .settings-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        
        margin: 0 auto 24px;
        align-items: start;
        row-gap: 5px;
        column-gap: 5px;

         max-width: none;
        margin-left: 0;
        margin-right: 0;
    }

    
    .content-card {
        box-sizing: border-box;
        width: 100%;
        max-width: 850px;
        margin: 24px auto;
        padding: 28px;
        border-radius: 14px;
        background: #fff;
        box-shadow: 0 3px 12px rgba(30, 70, 110, 0.06);
    }

    .settings-grid > .content-card {
        max-width: none;
        margin: 0;
        border-radius: 0;
    }

    .settings-grid > .content-card:first-child {
    grid-column: 1;
    grid-row: 2;
}

.settings-grid > .content-card:nth-child(2) {
    grid-column: 2;
    grid-row: 2;
}

.settings-grid > .two-factor-card {
    grid-column: 1 / -1;
    grid-row: 1;
    max-width: none;
    margin: 0;
}

    .page-header {
        margin-bottom: 24px;
        padding-bottom: 18px;
        border-bottom: 1px solid #edf1f5;
    }

    .page-header h2 {
        margin: 0 0 7px;
        color: #243b53;
        font-size: 22px;
    }

    .page-header p {
        margin: 0;
        color: #718096;
        font-size: 14px;
    }

    .form-group {
        display: flex;
        flex-direction: column;
        gap: 7px;
        margin-bottom: 17px;
    }

    .form-group label {
        color: #405b78;
        font-size: 14px;
        font-weight: 600;
    }

    .form-group input,
    .form-group textarea {
        box-sizing: border-box;
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #d5e0eb;
        border-radius: 7px;
        background: #fff;
        color: #34495e;
        font: inherit;
    }

    .form-group textarea {
        min-height: 100px;
        resize: vertical;
    }

    .form-group input:focus,
    .form-group textarea:focus {
        border-color: #3287d8;
        outline: 2px solid rgba(50, 135, 216, 0.12);
    }

    .btn.btn-view {
        display: inline-block;
        width: fit-content;
        padding: 11px 17px;
        border: 0;
        border-radius: 7px;
        background: #2877bd;
        color: #fff;
        cursor: pointer;
        font-weight: 600;
        text-decoration: none;
    }

    .btn.btn-view:hover {
        background: #1e649f;
    }

    .btn-danger {
        background: #d64545 !important;
    }

    .success-alert,
    .error-alert {
        margin-bottom: 18px;
        padding: 13px 16px;
        border-radius: 8px;
    }

    .success-alert {
        background: #e5f8ec;
        color: #237744;
    }

    .error-alert {
        background: #fff0f0;
        color: #c0392b;
    }

    .owner-photo-section {
        display: grid;
        grid-template-columns: 100px minmax(0, 1fr);
        column-gap: 18px;
        row-gap: 8px;
        align-items: start;
        margin-bottom: 24px;
    }

    .owner-photo {
        display: block;
        width: 96px;
        height: 96px;
        margin: 0;
        border-radius: 50%;
        object-fit: cover;
    }

    .owner-photo-fallback {
        display: flex;
        align-items: center;
        justify-content: center;
        background: #e5f1ff;
        color: #2877bd;
        font-size: 32px;
        font-weight: 700;
    }

    .owner-photo-section > .owner-photo {
        grid-column: 1;
        grid-row: 1 / span 2;
    }

    .owner-photo-section > form {
        grid-column: 2;
        margin: 0;
    }

    .owner-photo-section .form-group {
        margin-bottom: 10px;
    }

    .owner-photo-section small {
        color: #718096;
    }

    .owner-photo-section input[type="file"] {
        padding: 9px;
        font-size: 14px;
    }

    .owner-photo-section input[type="file"]::file-selector-button {
        margin-right: 12px;
        padding: 8px 12px;
        border: 0;
        border-radius: 6px;
        background: #e8f2fc;
        color: #245c91;
        font-weight: 600;
        cursor: pointer;
    }

    .owner-photo-section form + form {
        margin-top: 4px;
    }

    .two-factor-status {
        margin-bottom: 18px;
        padding: 14px 16px;
        border-radius: 8px;
        background: #e5f8ec;
        color: #237744;
    }

    .two-factor-status.disabled {
        background: #fff7e6;
        color: #946200;
    }


    .org-content {
      padding-top: 10px;
      padding-left: 40px;
      padding-right: 40px;
     
                   }



.page-header h2 {
    font-size: 20px;
}

.page-header p,
.two-factor-status {
    font-size: 14px;
}

.form-group label,
.settings-grid label {
    font-size: 13px;
}

.form-group input,
.form-group textarea,
.two-factor-card input {
    font-size: 14px;
    padding: 10px 12px;
}

.settings-grid .btn {
    padding: 9px 14px;
    font-size: 14px;
}

    @media (max-width: 900px) {
        .settings-grid {
            grid-template-columns: 1fr;
            margin: 14px;
        }

        .settings-grid > .content-card,
        .settings-grid > .two-factor-card {
            grid-column: 1;
            grid-row: auto;
        }
    }

    @media (max-width: 600px) {
        .content-card {
            margin: 14px;
            padding: 20px;
        }

        .settings-grid > .content-card {
            margin: 0;
        }

        .owner-photo-section {
            grid-template-columns: 1fr;
        }

        .owner-photo-section > .owner-photo,
        .owner-photo-section > form {
            grid-column: 1;
            grid-row: auto;
        }
    }
</style>
@endpush

@section('content')

@if(session('success'))
    <div class="content-card success-alert">
        {{ session('success') }}
    </div>
@endif

@if(session('info'))
    <div class="content-card success-alert">
        {{ session('info') }}
    </div>
@endif

@if($errors->any())
    <div class="content-card error-alert">
        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

<div class="settings-grid">
    <div class="content-card">
        <div class="page-header">
            <h2>Organization Profile</h2>
            <p>Update your organization’s contact and business details.</p>
        </div>

        <form action="{{ route('organization.settings.profile.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="name">Organization Name</label>
                <input id="name" name="name" type="text"
                       value="{{ old('name', $organization->name) }}"
                       required maxlength="255">
            </div>

            <div class="form-group">
                <label for="email">Organization Email</label>
                <input id="email" name="email" type="email"
                       value="{{ old('email', $organization->email) }}"
                       required maxlength="255">
            </div>

            <div class="form-group">
                <label for="phone">Phone</label>
                <input id="phone" name="phone" type="text"
                       value="{{ old('phone', $organization->phone) }}"
                       maxlength="50">
            </div>

            <div class="form-group">
                <label for="website">Website</label>
                <input id="website" name="website" type="text"
                       value="{{ old('website', $organization->website) }}"
                       maxlength="255" placeholder="https://example.com">
            </div>

            <div class="form-group">
                <label for="address">Address</label>
                <textarea id="address" name="address" rows="3"
                          maxlength="2000">{{ old('address', $organization->address) }}</textarea>
            </div>

            <div class="form-group">
                <label for="description">Business Description</label>
                <textarea id="description" name="description" rows="5"
                          maxlength="5000">{{ old('description', $organization->description) }}</textarea>
            </div>

            <button type="submit" class="btn btn-view">
                Save Organization Profile
            </button>
        </form>
    </div>

    <div class="content-card">
        <div class="page-header">
            <h2>Owner Information</h2>
            <p>Update the account details and profile photo for the signed-in owner.</p>
        </div>

        <div class="owner-photo-section">
            @if($owner->profile_photo_path)
                <img class="owner-photo"
                     src="{{ asset('storage/' . $owner->profile_photo_path) }}"
                     alt="{{ $owner->name }}">
            @elseif($owner->google_avatar)
                <img class="owner-photo"
                     src="{{ $owner->google_avatar }}"
                     alt="{{ $owner->name }}">
            @else
                <div class="owner-photo owner-photo-fallback">
                    {{ mb_strtoupper(mb_substr($owner->name ?: 'O', 0, 1)) }}
                </div>
            @endif

            <form action="{{ route('organization.settings.owner.photo.update') }}"
                  method="POST" enctype="multipart/form-data">
                @csrf

                <div class="form-group">
                    <label for="profile_photo">Owner Profile Photo</label>
                    <input id="profile_photo" type="file" name="profile_photo"
                           accept=".jpg,.jpeg,.png,.webp" required>
                    <small>JPG, PNG, or WebP. Maximum size 2 MB.</small>
                </div>

                <button type="submit" class="btn btn-view">Upload Photo</button>
            </form>

            @if($owner->profile_photo_path)
                <form action="{{ route('organization.settings.owner.photo.delete') }}"
                      method="POST"
                      onsubmit="return confirm('Remove the owner profile photo?')">
                    @csrf
                    @method('DELETE')

                    <button type="submit" class="btn btn-view btn-danger">
                        Remove Photo
                    </button>
                </form>
            @endif
        </div>

        <form action="{{ route('organization.settings.owner.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="owner_name">Owner Name</label>
                <input id="owner_name" name="name" type="text"
                       value="{{ old('name', $owner->name) }}"
                       required maxlength="255">
            </div>

            <div class="form-group">
                <label for="owner_email">Owner Email</label>
                <input id="owner_email" name="email" type="email"
                       value="{{ old('email', $owner->email) }}"
                       required maxlength="255">
            </div>

            <button type="submit" class="btn btn-view">
                Save Owner Information
            </button>
        </form>
    </div>

    <div class="content-card two-factor-card">
        <div class="page-header">
            <h2>Two Factor Authentication</h2>
            <p>Add an authenticator code when signing in to your organization account.</p>
        </div>

        @if($owner->google2fa_enabled)
            <div class="two-factor-status">
                Two factor authentication is enabled for your owner account.
            </div>

            <form action="{{ route('organization.two-factor.disable') }}"
                  method="POST"
                  onsubmit="return confirm('Disable two factor authentication?')">
                @csrf
                @method('DELETE')

                <div class="form-group">
                    <label for="disable_code">Current authenticator code</label>
                    <input id="disable_code" name="code" type="text"
                           inputmode="numeric" autocomplete="one-time-code"
                           pattern="[0-9]{6}" maxlength="6" required>
                </div>

                <button type="submit" class="btn btn-view btn-danger">
                    Disable 2FA
                </button>
            </form>
        @else
            <div class="two-factor-status disabled">
                Two factor authentication is currently disabled.
            </div>

            <a class="btn btn-view"
               href="{{ route('organization.two-factor.setup') }}">
                Set Up 2FA
            </a>
        @endif
    </div>
</div>
@endsection