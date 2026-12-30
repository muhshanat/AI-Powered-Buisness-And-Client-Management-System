<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Organization Dashboard') | TanovaFlow</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #e2eaf3;
            color: #153451;
        }

        .org-layout {
            display: flex;
            min-height: 100vh;
        }

        .org-sidebar {
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 10;
            width: 250px;
            overflow-y: auto;
            padding: 25px 16px;
            background: #fff;
            border-right: 1px solid #d5e0ec;
        }

        .org-brand {
            display: flex;
            align-items: center;
            gap: 5px;
            padding: 0 12px 28px;
            color: #173b60;
            font-size: 21px;
            font-weight: 700;
        }

        .org-brand span {
            color: #287bd1;
        }

        .org-nav-label {
            padding: 15px 12px 8px;
            color: #8498ad;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .org-nav a {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 5px;
            padding: 12px;
            border-radius: 8px;
            color: #405b78;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: 0.2s;
        }

        .org-nav a:hover,
        .org-nav a.active {
            background: #e5f0fc;
            color: #1769b0;
        }

        .org-nav a.active {
            border-left: 3px solid #3287d8;
        }

        .org-nav-icon {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
        }

        .org-main {
            width: calc(100% - 250px);
            min-width: 0;
            margin-left: 250px;
        }

        .org-topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 70px;
            padding: 0 30px;
            background: #fff;
            border-bottom: 1px solid #d5e0ec;
        }

        .org-topbar h2 {
            color: #153b60;
            font-size: 18px;
        }

        .org-user {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #173b60;
            font-size: 13px;
            font-weight: 600;
        }

        .org-user-avatar {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            flex: 0 0 40px;
            overflow: hidden;
            border-radius: 50%;
            background: #e1effc;
            color: #2675bd;
            font-weight: 700;
            object-fit: cover;
        }

        .org-content {
            min-height: calc(100vh - 70px);
            padding: 30px;
        }

        .org-page-heading {
            margin-bottom: 25px;
            padding: 30px;
            border: 1px solid #d5e3f1;
            border-left: 4px solid #3287d8;
            border-radius: 13px;
            background: #f8fbff;
        }

        .org-page-heading h1 {
            margin-bottom: 9px;
            color: #153b60;
            font-size: 24px;
        }

        .org-page-heading p {
            color: #647f9c;
            font-size: 13px;
        }

        .org-card {
            padding: 25px;
            border: 1px solid #cbdbea;
            border-radius: 13px;
            background: #fff;
            box-shadow: 0 4px 12px rgba(30, 65, 100, 0.07);
        }

        .org-card h2 {
            color: #153b60;
            font-size: 19px;
        }

        .org-logout {
            display: flex;
            align-items: center;
            gap: 12px;
            width: 100%;
            padding: 12px;
            border: 0;
            border-radius: 8px;
            background: transparent;
            color: #d94e55;
            font-size: 13px;
            font-weight: 600;
            text-align: left;
            cursor: pointer;
        }

        .org-logout:hover {
            background: #fff0f0;
        }

        @media (max-width: 850px) {
            .org-sidebar {
                width: 210px;
            }

            .org-main {
                width: calc(100% - 210px);
                margin-left: 210px;
            }

            .org-content {
                padding: 20px;
            }
        }

        @media (max-width: 600px) {
            .org-sidebar {
                width: 65px;
                padding: 20px 8px;
            }

            .org-brand {
                justify-content: center;
                padding: 0 0 25px;
                font-size: 0;
            }

            .org-brand span {
                font-size: 20px;
            }

            .org-nav-label,
            .org-nav a span:not(:first-child),
            .org-logout span:not(:first-child) {
                display: none;
            }

            .org-nav a,
            .org-logout {
                justify-content: center;
                padding: 13px 5px;
            }

            .org-main {
                width: calc(100% - 65px);
                margin-left: 65px;
            }

            .org-topbar {
                padding: 0 15px;
            }

            .org-content {
                padding: 15px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>
<div class="org-layout">
    <aside class="org-sidebar">
        <div class="org-brand">
            Tanova<span>Flow</span>
        </div>

        <nav class="org-nav">
            <div class="org-nav-label">WORKSPACE</div>

            <a href="{{ route('organization.dashboard') }}"
               class="{{ request()->routeIs('organization.dashboard') ? 'active' : '' }}">
                <span>▦</span>
                <span>Dashboard</span>
            </a>

            <div class="org-nav-label">BUSINESS MANAGEMENT</div>

            

            <a href="{{ route('organization.website-connection.index') }}"
               class="{{ request()->routeIs('organization.website-connection.*') || request()->routeIs('organization.products.*') ? 'active' : '' }}">
                <span>▣</span>
                <span>Website-Connection</span>
            </a>

            <a href="{{ route('organization.orders.index') }}"
               class="{{ request()->routeIs('organization.orders.*') ? 'active' : '' }}">
                <span>🛒</span>
                <span>Order Request</span>
            </a>

            <div class="org-nav-label">COMMUNICATION</div>

            <a href="{{ route('organization.conversations.index') }}"
               class="{{ request()->routeIs('organization.conversations.*') ? 'active' : '' }}">
                <span>✉</span>
                <span>Conversations</span>
            </a>

            <a href="{{ route('organization.social-media.index') }}"
               class="{{ request()->routeIs('organization.social-media.*') ? 'active' : '' }}">
                <span>◎</span>
                <span>Social Media</span>
            </a>

            <a href="{{ route('organization.ai-assistant.index') }}"
               class="{{ request()->routeIs('organization.ai-assistant.*') ? 'active' : '' }}">
                <span>✧</span>
                <span>AI Assistant</span>
            </a>

            <div class="org-nav-label">SETTINGS</div>

            <a href="{{ route('organization.settings.index') }}"
               class="{{ request()->routeIs('organization.settings.*') ? 'active' : '' }}">
                <span>⚙</span>
                <span>Organization Settings</span>
            </a>
        </nav>

        <div style="margin-top:25px; border-top:1px solid #dce5ef; padding-top:15px;">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="org-logout">
                    <span>↪</span>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </aside>

    <main class="org-main">
        <header class="org-topbar">
            <h2>@yield('heading', 'Dashboard')</h2>

            @php
                $headerUser = auth('organization')->user();
            @endphp

            <div class="org-user">
                @if($headerUser->profile_photo_path)
                    <img
                        class="org-user-avatar"
                        src="{{ asset('storage/' . $headerUser->profile_photo_path) }}"
                        alt="{{ $headerUser->name }}"
                    >
                @elseif($headerUser->google_avatar)
                    <img
                        class="org-user-avatar"
                        src="{{ $headerUser->google_avatar }}"
                        alt="{{ $headerUser->name }}"
                    >
                @else
                    <div class="org-user-avatar">
                        {{ strtoupper(substr($headerUser->name ?: 'O', 0, 1)) }}
                    </div>
                @endif

                <div>
                    {{ $headerUser->name }}

                    <div style="font-size:11px; color:#71869d; font-weight:400;">
                        Organization Workspace
                    </div>
                </div>
            </div>
        </header>

        <section class="org-content">
            @yield('content')
        </section>
    </main>
</div>

@stack('scripts')
</body>
</html>