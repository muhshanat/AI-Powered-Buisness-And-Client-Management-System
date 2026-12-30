
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Organization Registration | TanovaFlow</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Segoe UI", Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            background: #ffffff;
            color: #17243a;
        }

        .register-wrapper {
            min-height: 100vh;
            display: grid;
            grid-template-columns: 1fr 1fr;
        }

        /* LEFT BRANDING PANEL */

        .brand-panel {
            background:
                radial-gradient(circle at 80% 10%, rgba(53, 102, 205, 0.28), transparent 35%),
                linear-gradient(145deg, #08142f, #1c285c);

            color: white;
            padding: 45px 7%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: sticky;
            top: 0;
            height: 100vh;
            overflow: hidden;
        }

        .brand-logo {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 22px;
            font-weight: 750;
            letter-spacing: -0.7px;
        }

        .logo-icon {
            width: 42px;
            height: 42px;
            border: 1px solid rgba(255,255,255,0.25);
            background: rgba(255,255,255,0.10);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
        }

        .brand-content {
            max-width: 570px;
            margin: 45px 0;
        }

        .brand-badge {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 10px 15px;
            border: 1px solid rgba(255,255,255,0.12);
            background: rgba(255,255,255,0.09);
            border-radius: 30px;
            font-size: 12px;
            color: #dce9ff;
            margin-bottom: 28px;
        }

        .status-dot {
            width: 8px;
            height: 8px;
            background: #4ade80;
            border-radius: 50%;
        }

        .brand-content h1 {
            font-size: clamp(30px, 3.2vw, 45px);
            line-height: 1.18;
            letter-spacing: -1.5px;
            margin-bottom: 22px;
        }

        .brand-content h1 span {
            color: #67a4ff;
        }

        .brand-description {
            font-size: 15px;
            line-height: 1.8;
            color: #c5d3ed;
            max-width: 480px;
        }

        /* BENEFITS CARD */

        .benefits-card {
            margin-top: 35px;
            padding: 22px;
            border: 1px solid rgba(255,255,255,0.12);
            background: rgba(255,255,255,0.07);
            border-radius: 16px;
            max-width: 540px;
        }

        .benefits-card h3 {
            font-size: 15px;
            margin-bottom: 18px;
        }

        .benefit-item {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 15px 0;
            color: #dce8fa;
            font-size: 13px;
        }

        .benefit-check {
            width: 23px;
            height: 23px;
            background: rgba(74,222,128,0.12);
            color: #4ade80;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 7px;
            font-weight: bold;
        }

        .brand-footer {
            font-size: 12px;
            color: #94a8cc;
            padding-top: 25px;
        }

        /* RIGHT FORM PANEL */

        .form-panel {
            background: #ffffff;
            padding: 55px 9%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            min-width: 0;
        }

        .form-container {
            width: 100%;
            max-width: 650px;
            margin: 0 auto;
        }

        .form-label {
            display: inline-block;
            color: #2869d9;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.5px;
            margin-bottom: 13px;
        }

        .form-heading {
            margin-bottom: 35px;
        }

        .form-heading h2 {
            font-size: 29px;
            color: #14233a;
            letter-spacing: -0.7px;
            margin-bottom: 10px;
        }

        .form-heading p {
            font-size: 14px;
            line-height: 1.6;
            color: #8491a1;
        }

        /* FORM SECTIONS */

        .section-heading {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 15px;
            color: #253d59;
            font-weight: 700;
            padding-bottom: 14px;
            border-bottom: 1px solid #e9edf3;
            margin: 28px 0 22px;
        }

        .section-number {
            width: 27px;
            height: 27px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #edf4ff;
            color: #2869d9;
            border-radius: 8px;
            font-size: 12px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 19px 17px;
        }

        .form-group {
            min-width: 0;
        }

        .form-group.full {
            grid-column: 1 / -1;
        }

        .form-group label {
            display: block;
            font-size: 12px;
            font-weight: 650;
            color: #34465c;
            margin-bottom: 9px;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            border: 1px solid #dce3eb;
            background: #fbfcfe;
            border-radius: 9px;
            padding: 13px 14px;
            font-size: 13px;
            color: #263e55;
            outline: none;
            transition: all 0.2s ease;
        }

        .form-group input {
            height: 47px;
        }

        .form-group textarea {
            min-height: 90px;
            resize: vertical;
            line-height: 1.5;
        }

        .form-group input::placeholder,
        .form-group textarea::placeholder {
            color: #a0aaba;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            background: #ffffff;
            border-color: #397fe6;
            box-shadow: 0 0 0 3px rgba(57,127,230,0.10);
        }

        /* PASSWORD */

        .password-wrapper {
            position: relative;
        }

        .password-wrapper input {
            padding-right: 45px;
        }

        .toggle-password {
            position: absolute;
            right: 13px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            cursor: pointer;
            color: #8491a1;
            font-size: 12px;
        }

        /* BUTTONS */

        .button-group {
            display: flex;
            gap: 12px;
            margin-top: 30px;
        }

        .btn {
            min-height: 49px;
            padding: 13px 20px;
            border: none;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 650;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: 0.2s;
        }

        .btn-primary {
            flex: 1;
            color: white;
            background: linear-gradient(100deg, #2563eb, #3479ed);
            box-shadow: 0 5px 14px rgba(37,99,235,0.18);
        }

        .btn-primary:hover {
            background: linear-gradient(100deg, #1d4ed8, #2563eb);
            transform: translateY(-1px);
        }

        .btn-secondary {
            padding-left: 25px;
            padding-right: 25px;
            color: #52657c;
            background: #f0f3f8;
        }

        .btn-secondary:hover {
            background: #e5eaf2;
        }

        .login-link {
            text-align: center;
            margin-top: 25px;
            color: #8491a1;
            font-size: 13px;
        }

        .login-link a {
            color: #2869d9;
            font-weight: 650;
            text-decoration: none;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        .secure-note {
            border-top: 1px solid #edf0f4;
            margin-top: 25px;
            padding-top: 20px;
            text-align: center;
            font-size: 11px;
            color: #9aa5b2;
        }

        /* RESPONSIVE */

        @media(max-width: 1000px) {
            .register-wrapper {
                grid-template-columns: 0.85fr 1.15fr;
            }

            .brand-panel {
                padding: 35px 6%;
            }

            .form-panel {
                padding: 45px 6%;
            }

            .brand-content h1 {
                font-size: 32px;
            }
        }

        @media(max-width: 760px) {
            .register-wrapper {
                grid-template-columns: 1fr;
            }

            .brand-panel {
                position: relative;
                height: auto;
                min-height: 390px;
                padding: 30px 25px;
            }

            .brand-content {
                margin: 45px 0 25px;
            }

            .brand-content h1 {
                font-size: 32px;
            }

            .benefits-card {
                margin-top: 25px;
            }

            .form-panel {
                padding: 40px 25px;
            }
        }

        @media(max-width: 500px) {
            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-group.full {
                grid-column: auto;
            }

            .form-heading h2 {
                font-size: 25px;
            }

            .button-group {
                flex-direction: column;
            }

            .btn-secondary {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<div class="register-wrapper">

    <!-- LEFT BRAND PANEL -->
    <aside class="brand-panel">

        <div class="brand-logo">
            <div class="logo-icon">T</div>
            <span>TanovaFlow</span>
        </div>

        <div class="brand-content">

            <div class="brand-badge">
                <span class="status-dot"></span>
                Your business, connected
            </div>

            <h1>
                Manage your business.
                <br>
                <span>Simplify your workflow.</span>
            </h1>

            <p class="brand-description">
                Bring your products, services, customers, conversations,
                and business operations together in one workspace.
            </p>

            <div class="benefits-card">

                <h3>Your business at a glance</h3>

                <div class="benefit-item">
                    <span class="benefit-check">✓</span>
                    Manage products and services
                </div>

                <div class="benefit-item">
                    <span class="benefit-check">✓</span>
                    Handle customer conversations
                </div>

                <div class="benefit-item">
                    <span class="benefit-check">✓</span>
                    Connect social media channels
                </div>

                <div class="benefit-item">
                    <span class="benefit-check">✓</span>
                    Use AI-powered customer assistance
                </div>

            </div>

        </div>

        <div class="brand-footer">
            © 2026 TanovaFlow. All rights reserved.
        </div>

    </aside>


    <!-- RIGHT REGISTRATION PANEL -->
    <main class="form-panel">

        <div class="form-container">

            <div class="form-heading">

                <span class="form-label">
                    ORGANIZATION REGISTRATION
                </span>

                <h2>Create your organization</h2>

                <p>
                    Enter your business and owner details to get started.
                </p>

            </div>


         <form method="POST" action="{{ route('organization.register.store') }}">
    @csrf

    @if ($errors->any())
        <div style="margin-bottom: 18px; color: #b42318;">
            Please correct the errors below and try again.
        </div>
    @endif

    <!-- ORGANIZATION INFORMATION -->

    <h3 class="section-heading">
        <span class="section-number">01</span>
        Organization Information
    </h3>

    <div class="form-grid">
        <div class="form-group full">
            <label for="organization_name">Organization Name</label>

            <input
                type="text"
                id="organization_name"
                name="organization_name"
                value="{{ old('organization_name') }}"
                required
                maxlength="255"
                placeholder="Enter organization's name"
            >

            @error('organization_name')
                <small style="color: #b42318;">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label for="organization_email">Organization Contact Email</label>

            <input
                type="email"
                id="organization_email"
                name="organization_email"
                value="{{ old('organization_email') }}"
                required
                maxlength="255"
                placeholder="business@example.com"
            >

            @error('organization_email')
                <small style="color: #b42318;">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label for="phone">Phone Number</label>

            <input
                type="tel"
                id="phone"
                name="phone"
                value="{{ old('phone') }}"
                required
                maxlength="50"
                placeholder="Enter phone number"
            >

            @error('phone')
                <small style="color: #b42318;">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group full">
            <label for="website">Website</label>

            <input
                type="url"
                id="website"
                name="website"
                value="{{ old('website') }}"
                maxlength="255"
                placeholder="https://example.com"
            >

            @error('website')
                <small style="color: #b42318;">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group full">
            <label for="address">Address</label>

            <input
                type="text"
                id="address"
                name="address"
                value="{{ old('address') }}"
                maxlength="2000"
                placeholder="Enter organization address"
            >

            @error('address')
                <small style="color: #b42318;">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group full">
            <label for="description">Description</label>

            <textarea
                id="description"
                name="description"
                maxlength="5000"
                placeholder="Briefly describe your organization and business"
            >{{ old('description') }}</textarea>

            @error('description')
                <small style="color: #b42318;">{{ $message }}</small>
            @enderror
        </div>
    </div>

    <!-- OWNER ACCOUNT DETAILS -->

    <h3 class="section-heading">
        <span class="section-number">02</span>
        Owner Account Details
    </h3>

    <div class="form-grid">
        <div class="form-group full">
            <label for="owner_name">Owner Full Name</label>

            <input
                type="text"
                id="owner_name"
                name="owner_name"
                value="{{ old('owner_name') }}"
                required
                maxlength="255"
                placeholder="Enter owner's full name"
            >

            @error('owner_name')
                <small style="color: #b42318;">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group full">
            <label for="owner_email">Owner Login Email</label>

            <input
                type="email"
                id="owner_email"
                name="owner_email"
                value="{{ old('owner_email') }}"
                required
                maxlength="255"
                placeholder="Enter owner's login email"
            >

            @error('owner_email')
                <small style="color: #b42318;">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label for="password">Password</label>

            <div class="password-wrapper">
                <input
                    type="password"
                    id="password"
                    name="password"
                    required
                    autocomplete="new-password"
                    placeholder="Create password"
                >

                <button
                    type="button"
                    class="toggle-password"
                    onclick="togglePassword('password', this)"
                >
                    Show
                </button>
            </div>

            @error('password')
                <small style="color: #b42318;">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label for="confirm_password">Confirm Password</label>

            <div class="password-wrapper">
                <input
                    type="password"
                    id="confirm_password"
                    name="password_confirmation"
                    required
                    autocomplete="new-password"
                    placeholder="Confirm password"
                >

                <button
                    type="button"
                    class="toggle-password"
                    onclick="togglePassword('confirm_password', this)"
                >
                    Show
                </button>
            </div>
        </div>
    </div>

    <!-- ACTION BUTTONS -->

    <div class="button-group">
        <button type="submit" class="btn btn-primary">
            Create Organization →
        </button>

        <a href="{{ route('login') }}" class="btn btn-secondary">
            Cancel
        </a>
    </div>
</form>


            <div class="login-link">
                Already have an account?
                <a href="/login">Sign in to your workspace</a>
            </div>


            <div class="secure-note">
                Secure organization registration · TanovaFlow
            </div>

        </div>

    </main>

</div>


<script>
    function togglePassword(id, button) {
        const input = document.getElementById(id);

        if (input.type === 'password') {
            input.type = 'text';
            button.textContent = 'Hide';
        } else {
            input.type = 'password';
            button.textContent = 'Show';
        }
    }
</script>

</body>
</html>
