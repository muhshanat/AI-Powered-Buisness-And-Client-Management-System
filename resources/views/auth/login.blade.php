
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Organization Login | TanovaFlow</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-white">

<div class="min-h-screen grid lg:grid-cols-2">

    <!-- LEFT BRANDING PANEL -->
    <div class="hidden lg:flex relative overflow-hidden bg-gradient-to-br from-slate-950 via-blue-950 to-indigo-950 text-white p-12 xl:p-16 flex-col justify-between">

        <div class="absolute -top-24 -right-24 w-96 h-96 bg-blue-500/20 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-32 -left-20 w-96 h-96 bg-indigo-500/20 rounded-full blur-3xl"></div>

        <!-- Brand -->
        <div class="relative z-10">
            <div class="flex items-center gap-3">
                <div class="w-11 h-11 rounded-xl bg-white/10 border border-white/20 flex items-center justify-center text-xl font-bold">
                    T
                </div>

                <span class="text-2xl font-bold tracking-tight">
                    TanovaFlow
                </span>
            </div>
        </div>

        <!-- Main Content -->
        <div class="relative z-10 max-w-xl">

            <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 border border-white/10 text-sm text-blue-200 mb-7">
                <span class="w-2 h-2 bg-green-400 rounded-full"></span>
                Your business, connected
            </span>

            <h1 class="text-4xl xl:text-5xl font-bold leading-tight mb-6">
                Manage your business.
                <span class="text-blue-400">
                    Simplify your workflow.
                </span>
            </h1>

            <p class="text-lg text-slate-300 leading-relaxed max-w-lg">
                Bring your products, services, customers, conversations,
                and business operations together in one workspace.
            </p>

            <!-- Dashboard Preview -->
            <div class="mt-12 p-5 rounded-2xl bg-white/5 border border-white/10 backdrop-blur-sm shadow-2xl">

                <div class="flex items-center justify-between mb-5">
                    <div>
                        <p class="text-sm text-slate-400">
                            Workspace overview
                        </p>

                        <p class="text-lg font-semibold mt-1">
                            Your business at a glance
                        </p>
                    </div>

                    <div class="w-10 h-10 rounded-xl bg-blue-500/20 flex items-center justify-center">
                        <svg class="w-5 h-5 text-blue-300"
                             fill="none"
                             stroke="currentColor"
                             viewBox="0 0 24 24">

                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M3 3v18h18M18 17V9m-5 8V5m-5 12v-5"/>
                        </svg>
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-3">

                    <div class="rounded-xl bg-white/5 p-3">
                        <div class="text-xs text-slate-400">Products</div>
                        <div class="text-xl font-semibold mt-2">Manage</div>
                    </div>

                    <div class="rounded-xl bg-white/5 p-3">
                        <div class="text-xs text-slate-400">Customers</div>
                        <div class="text-xl font-semibold mt-2">Connect</div>
                    </div>

                    <div class="rounded-xl bg-white/5 p-3">
                        <div class="text-xs text-slate-400">Operations</div>
                        <div class="text-xl font-semibold mt-2">Control</div>
                    </div>

                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="relative z-10 text-sm text-slate-400">
            © {{ date('Y') }} TanovaFlow. All rights reserved.
        </div>

    </div>


    <!-- RIGHT LOGIN PANEL -->
    <div class="flex items-center justify-center px-6 py-12 sm:px-10 lg:px-16">

        <div class="w-full max-w-md">

            <!-- Mobile Brand -->
            <div class="flex items-center gap-3 mb-12 lg:hidden">

                <div class="w-10 h-10 rounded-xl bg-blue-600 text-white flex items-center justify-center font-bold text-xl">
                    T
                </div>

                <span class="text-2xl font-bold text-slate-900">
                    TanovaFlow
                </span>

            </div>


            <!-- Heading -->
            <div class="mb-9">

                <p class="text-sm font-semibold text-blue-600 mb-3">
                    ORGANIZATION WORKSPACE
                </p>

                <h2 class="text-3xl font-bold text-slate-900 tracking-tight">
                    Welcome to TanovaFlow
                </h2>

                <p class="mt-3 text-slate-500">
                    Sign in to access your organization dashboard.
                </p>

            </div>


            <!-- Session Status -->
            <x-auth-session-status
                class="mb-5"
                :status="session('status')"
            />


            <!-- Login Form -->
            <form method="POST"
                  action="{{ route('login') }}"
                  class="space-y-6">

                @csrf

                <!-- Email Address -->
                <div>

                    <label for="email"
                           class="block text-sm font-medium text-slate-700 mb-2">
                        Email address
                    </label>

                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        autocomplete="username"
                        placeholder="name@company.com"
                        class="w-full px-4 py-3.5 rounded-xl border border-slate-200 bg-slate-50 text-slate-900 placeholder-slate-400 outline-none transition focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10"
                    >

                    <x-input-error
                        :messages="$errors->get('email')"
                        class="mt-2"
                    />

                </div>


                <!-- Password -->
                <div>

                    <div class="flex items-center justify-between mb-2">

                        <label for="password"
                               class="block text-sm font-medium text-slate-700">
                            Password
                        </label>

                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}"
                               class="text-sm font-medium text-blue-600 hover:text-blue-700">
                                Forgot password?
                            </a>
                        @endif

                    </div>


                    <!-- Password Input with Toggle -->
                    <div class="relative">

                        <input
                            id="password"
                            type="password"
                            name="password"
                            required
                            autocomplete="current-password"
                            placeholder="Enter your password"
                            class="w-full px-4 py-3.5 pr-12 rounded-xl border border-slate-200 bg-slate-50 text-slate-900 placeholder-slate-400 outline-none transition focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10"
                        >

                        <button
                            type="button"
                            id="togglePassword"
                            onclick="togglePasswordVisibility()"
                            class="absolute inset-y-0 right-0 px-4 flex items-center text-slate-400 hover:text-slate-700 transition"
                            aria-label="Show password"
                            aria-pressed="false"
                        >

                            <!-- Normal Eye Icon -->
                            <svg id="eyeIcon"
                                 class="w-5 h-5"
                                 fill="none"
                                 stroke="currentColor"
                                 viewBox="0 0 24 24">

                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M2.458 12C3.732 7.943 7.523 5 12 5s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7s-8.268-2.943-9.542-7z"/>

                                <circle cx="12"
                                        cy="12"
                                        r="3"
                                        stroke-width="2"/>

                            </svg>

                        </button>

                    </div>

                    <x-input-error
                        :messages="$errors->get('password')"
                        class="mt-2"
                    />

                </div>


                <!-- Remember Me -->
                <div class="flex items-center">

                    <input
                        id="remember_me"
                        type="checkbox"
                        name="remember"
                        value="1"
                        {{ old('remember') ? 'checked' : '' }}
                        class="w-4 h-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500"
                    >

                    <label for="remember_me"
                           class="ml-2 text-sm text-slate-600">
                        Remember me
                    </label>

                </div>


                <!-- Login Button -->
                <button
                    type="submit"
                    class="w-full py-3.5 px-4 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-semibold shadow-lg shadow-blue-600/20 transition duration-200 focus:outline-none focus:ring-4 focus:ring-blue-500/20"
                >
                    Sign in to your workspace
                </button>

                <div class="text-center mt-5 text-sm text-slate-500">
    Don't have an account?
    <a href="{{ route('organization.register') }}"
       class="font-semibold text-blue-600 hover:text-blue-700">
        Sign Up
    </a>
</div>

            </form>


            <!-- Bottom Footer -->
            <div class="mt-10 pt-6 border-t border-slate-100 text-center">

                <p class="text-xs text-slate-400">
                    Secure organization access · TanovaFlow
                </p>

            </div>

        </div>

    </div>

</div>


<!-- PASSWORD VISIBILITY SCRIPT -->
<script>
    function togglePasswordVisibility() {

        const passwordInput = document.getElementById('password');
        const eyeIcon = document.getElementById('eyeIcon');
        const toggleButton = document.getElementById('togglePassword');

        const isPasswordHidden = passwordInput.type === 'password';

        if (isPasswordHidden) {

            // Show password
            passwordInput.type = 'text';

            toggleButton.setAttribute('aria-label', 'Hide password');
            toggleButton.setAttribute('aria-pressed', 'true');

            // Eye with slash
            eyeIcon.innerHTML = `
                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M3 3l18 18"
                />

                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M10.585 10.587a2 2 0 002.828 2.828"
                />

                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M9.88 5.09A10.94 10.94 0 0112 5c4.478 0 8.268 2.943 9.542 7a10.97 10.97 0 01-4.132 5.411"
                />

                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M6.61 6.61A10.94 10.94 0 002.458 12c1.274 4.057 5.064 7 9.542 7 1.32 0 2.58-.26 3.73-.73"
                />
            `;

        } else {

            // Hide password
            passwordInput.type = 'password';

            toggleButton.setAttribute('aria-label', 'Show password');
            toggleButton.setAttribute('aria-pressed', 'false');

            // Normal eye
            eyeIcon.innerHTML = `
                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M2.458 12C3.732 7.943 7.523 5 12 5s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7s-8.268-2.943-9.542-7z"
                />

                <circle
                    cx="12"
                    cy="12"
                    r="3"
                    stroke-width="2"
                />
            `;
        }
    }
</script>

</body>
</html>
