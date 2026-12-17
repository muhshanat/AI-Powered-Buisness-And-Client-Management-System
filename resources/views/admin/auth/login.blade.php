
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Super Admin Login | TanovaFlow</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            font-family: Inter, Arial, sans-serif;
            color: #f8fafc;
            background:
                radial-gradient(circle at 15% 15%, rgba(37, 99, 235, .20), transparent 35%),
                radial-gradient(circle at 85% 85%, rgba(14, 165, 233, .13), transparent 35%),
                #0b1220;
        }

        .login-wrapper {
            width: 100%;
            max-width: 430px;
        }

        .brand {
            text-align: center;
            margin-bottom: 30px;
        }

        .brand-icon {
            width: 62px;
            height: 62px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px;
            border-radius: 18px;
            color: white;
            background: linear-gradient(135deg, #2563eb, #0ea5e9);
            box-shadow: 0 10px 30px rgba(37, 99, 235, .3);
        }

        .brand-icon svg {
            width: 35px;
            height: 35px;
        }

        .brand h1 {
            font-size: 27px;
            font-weight: 750;
            letter-spacing: -.8px;
        }

        .brand h1 span {
            color: #60a5fa;
        }

        .brand p {
            color: #94a3b8;
            font-size: 13px;
            margin-top: 8px;
        }

        .login-card {
            background: rgba(22, 32, 49, .92);
            border: 1px solid rgba(148, 163, 184, .15);
            border-radius: 18px;
            padding: 34px;
            box-shadow: 0 25px 70px rgba(0, 0, 0, .35);
        }

        .card-heading {
            margin-bottom: 28px;
        }

        .card-heading h2 {
            font-size: 22px;
            margin-bottom: 8px;
        }

        .card-heading p {
            color: #94a3b8;
            font-size: 13px;
            line-height: 1.5;
        }

        .form-group {
            margin-bottom: 21px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #dbeafe;
            margin-bottom: 9px;
        }

        .input-wrapper {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #64748b;
            width: 18px;
            height: 18px;
            pointer-events: none;
        }

        .form-group input {
            width: 100%;
            height: 49px;
            padding: 0 45px;
            border: 1px solid #334155;
            border-radius: 9px;
            background: #101a2b;
            color: #f8fafc;
            font-size: 14px;
            outline: none;
            transition: .2s;
        }

        .form-group input:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, .13);
        }

        .form-group input::placeholder {
            color: #64748b;
        }

        .toggle-password {
            position: absolute;
            right: 13px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: none;
            color: #94a3b8;
            cursor: pointer;
            font-size: 11px;
            font-weight: 700;
        }

        .toggle-password:hover {
            color: #60a5fa;
        }

        .remember-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin: 5px 0 25px;
        }

        .remember-label {
            display: flex;
            align-items: center;
            gap: 9px;
            color: #cbd5e1;
            font-size: 12px;
            cursor: pointer;
        }

        .remember-label input {
            accent-color: #3b82f6;
            width: 15px;
            height: 15px;
        }

        .forgot-link {
            color: #60a5fa;
            font-size: 12px;
            text-decoration: none;
        }

        .forgot-link:hover {
            text-decoration: underline;
        }

        .login-button {
            width: 100%;
            height: 49px;
            border: none;
            border-radius: 9px;
            background: linear-gradient(135deg, #2563eb, #0ea5e9);
            color: white;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s;
            box-shadow: 0 7px 18px rgba(37, 99, 235, .2);
        }

        .login-button:hover {
            transform: translateY(-1px);
            box-shadow: 0 10px 25px rgba(37, 99, 235, .3);
        }

        .error-message {
            padding: 12px 14px;
            border: 1px solid rgba(248, 113, 113, .25);
            border-radius: 8px;
            background: rgba(127, 29, 29, .18);
            color: #fca5a5;
            font-size: 12px;
            margin-bottom: 20px;
            line-height: 1.6;
        }

        .success-message {
            padding: 12px 14px;
            border: 1px solid rgba(74, 222, 128, .25);
            border-radius: 8px;
            background: rgba(20, 83, 45, .2);
            color: #86efac;
            font-size: 12px;
            margin-bottom: 20px;
        }

        .security-note {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            margin-top: 24px;
            color: #64748b;
            font-size: 11px;
        }

        .security-note svg {
            width: 14px;
            height: 14px;
        }

        .footer {
            text-align: center;
            color: #64748b;
            font-size: 11px;
            margin-top: 25px;
        }

        @media (max-width: 480px) {
            body {
                padding: 16px;
            }

            .login-card {
                padding: 26px 21px;
            }

            .brand h1 {
                font-size: 24px;
            }
        }
    </style>
</head>

<body>

<div class="login-wrapper">

    <div class="brand">

        <div class="brand-icon">
            <svg viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="1.8"
                 stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 3 20 7.5V16.5L12 21 4 16.5V7.5L12 3Z"/>
                <path d="M4 7.5 12 12 20 7.5"/>
                <path d="M12 12V21"/>
            </svg>
        </div>

        <h1>Tanova<span>Flow</span></h1>
        <p>Super Admin Control Center</p>

    </div>

    <div class="login-card">

        <div class="card-heading">
            <h2>Welcome back</h2>
            <p>Sign in to manage your platform and organization accounts.</p>
        </div>

        @if (session('status'))
            <div class="success-message">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="error-message">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.submit') }}">
            @csrf

            <div class="form-group">
                <label for="email">Email address</label>

                <div class="input-wrapper">

                    <svg class="input-icon" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor"
                         stroke-width="1.8">
                        <rect x="3" y="5" width="18" height="14" rx="3"/>
                        <path d="m3 7 9 6 9-6"/>
                    </svg>

                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="admin@example.com"
                        autocomplete="username"
                        required
                        autofocus
                    >

                </div>
            </div>

            <div class="form-group">
                <label for="password">Password</label>

                <div class="input-wrapper">

                    <svg class="input-icon" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor"
                         stroke-width="1.8">
                        <rect x="4" y="10" width="16" height="11" rx="2"/>
                        <path d="M8 10V7a4 4 0 0 1 8 0v3"/>
                    </svg>

                    <input
                        id="password"
                        type="password"
                        name="password"
                        placeholder="Enter your password"
                        autocomplete="current-password"
                        required
                    >

                    <button
                        type="button"
                        class="toggle-password"
                        onclick="togglePassword()">
                        SHOW
                    </button>

                </div>
            </div>

            <div class="remember-row">

                <label class="remember-label" for="remember">
                    <input
                        id="remember"
                        type="checkbox"
                        name="remember"
                        value="1"
                    >
                    Remember me
                </label>

                @if (Route::has('password.request'))
                    <a class="forgot-link"
                       href="{{ route('password.request') }}">
                        Forgot password?
                    </a>
                @endif

            </div>

            <button type="submit" class="login-button">
                Sign In to Dashboard
            </button>

        </form>

        <div class="security-note">
            <svg viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="1.8">
                <path d="M12 3 20 7v5c0 5-3.5 8-8 9-4.5-1-8-4-8-9V7l8-4Z"/>
                <path d="m9 12 2 2 4-4"/>
            </svg>
            Secure Super Admin Access
        </div>

    </div>

    <div class="footer">
        © {{ date('Y') }} TanovaFlow. All rights reserved.
    </div>

</div>

<script>
    function togglePassword() {
        const password = document.getElementById('password');
        const button = document.querySelector('.toggle-password');

        if (password.type === 'password') {
            password.type = 'text';
            button.textContent = 'HIDE';
        } else {
            password.type = 'password';
            button.textContent = 'SHOW';
        }
    }
</script>

</body>
</html>
