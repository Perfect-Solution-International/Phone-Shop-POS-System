<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="robots" content="noindex, nofollow">
    <title>Login | {{ $applicationName }}</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-canvas: #050814;
            --bg-panel: #080b18;
            --brand-indigo: #4f46e5;
            --brand-indigo-light: #6366f1;
            --brand-violet: #7c3aed;
            --brand-violet-light: #8b5cf6;
            --text-white: #ffffff;
            --text-muted: #94a3b8;
            --border-glow: rgba(99, 102, 241, 0.72);
        }

        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html, body {
            min-height: 100vh;
            min-height: 100dvh;
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background-color: var(--bg-canvas);
            background-image:
                radial-gradient(ellipse 75% 55% at 50% 0%, rgba(79, 70, 229, 0.22), transparent 70%),
                radial-gradient(circle 480px at 80% 80%, rgba(124, 58, 237, 0.16), transparent 70%),
                radial-gradient(circle 420px at 15% 25%, rgba(79, 70, 229, 0.12), transparent 70%);
            color: var(--text-white);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: clamp(1rem, 3vw, 2rem);
            -webkit-font-smoothing: antialiased;
        }

        .login-wrapper {
            width: 100%;
            max-width: 920px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 1rem;
        }

        .login-split-card {
            position: relative;
            width: 100%;
            min-height: 540px;
            background: var(--bg-panel);
            border: 1.5px solid var(--border-glow);
            border-radius: 16px;
            box-shadow:
                0 0 38px rgba(79, 70, 229, 0.32),
                0 0 80px -15px rgba(124, 58, 237, 0.25),
                0 25px 60px rgba(0, 0, 0, 0.75);
            overflow: hidden;
            display: grid;
            grid-template-columns: 1fr 1fr;
        }

        /* Diagonal glowing gradient panel on the right */
        .welcome-diagonal-bg {
            position: absolute;
            inset: 0;
            pointer-events: none;
            z-index: 1;
        }

        .welcome-diagonal-bg::before {
            content: "";
            position: absolute;
            top: -12%;
            left: 44%;
            right: -18%;
            height: 126%;
            background: linear-gradient(135deg, #1e1b4b 0%, #4338ca 40%, #4f46e5 70%, #7c3aed 100%);
            transform: skewX(15deg);
            transform-origin: top left;
            border-left: 2px solid rgba(139, 92, 246, 0.9);
            box-shadow: -8px 0 30px rgba(99, 102, 241, 0.4);
        }

        .login-left {
            position: relative;
            z-index: 2;
            padding: 2.25rem 3rem 2.25rem 2.5rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-heading {
            font-size: 1.85rem;
            font-weight: 800;
            color: #ffffff;
            text-align: center;
            margin-bottom: 1.25rem;
            letter-spacing: -0.02em;
        }

        .login-right {
            position: relative;
            z-index: 2;
            padding: 2.5rem 2.35rem 2.5rem 5.5rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: flex-end;
            text-align: right;
        }

        .welcome-brand-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.3);
            backdrop-filter: blur(8px);
            color: #ffffff;
            padding: 0.35rem 0.85rem;
            border-radius: 9999px;
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            margin-bottom: 1rem;
            max-width: 100%;
        }

        .welcome-title {
            font-size: clamp(1.85rem, 3vw, 2.35rem);
            font-weight: 800;
            line-height: 1.1;
            color: #ffffff;
            text-transform: uppercase;
            letter-spacing: -0.01em;
            margin-bottom: 0.85rem;
            text-shadow: 0 4px 20px rgba(0, 0, 0, 0.35);
        }

        .welcome-desc {
            font-size: 0.875rem;
            line-height: 1.6;
            color: rgba(255, 255, 255, 0.9);
            max-width: 245px;
        }

        /* Quick Demo Account Pills */
        .demo-box {
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(99, 102, 241, 0.28);
            border-radius: 10px;
            padding: 0.55rem 0.65rem;
            margin-bottom: 1.25rem;
        }

        .demo-box-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 0.45rem;
            font-size: 0.68rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: var(--text-muted);
        }

        .demo-pills-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 0.35rem;
        }

        .demo-account-pill {
            background: rgba(15, 23, 42, 0.85);
            border: 1px solid rgba(148, 163, 184, 0.25);
            border-radius: 7px;
            padding: 0.4rem 0.5rem;
            text-align: left;
            cursor: pointer;
            transition: all 0.15s ease;
            color: #e2e8f0;
            width: 100%;
        }

        .demo-account-pill:hover {
            border-color: var(--brand-indigo-light);
            background: rgba(79, 70, 229, 0.18);
        }

        .demo-account-pill.active {
            border-color: var(--brand-violet-light);
            background: rgba(79, 70, 229, 0.28);
            box-shadow: 0 0 0 1px rgba(139, 92, 246, 0.5);
        }

        /* Underline Inputs matching the reference design */
        .underline-field {
            position: relative;
            margin-bottom: 1.35rem;
        }

        .underline-field label {
            display: block;
            font-size: 0.72rem;
            font-weight: 600;
            color: #94a3b8;
            margin-bottom: 0.25rem;
        }

        .underline-input-wrap {
            position: relative;
            display: flex;
            align-items: center;
            border-bottom: 1.5px solid rgba(255, 255, 255, 0.45);
            transition: border-color 0.2s ease;
        }

        .underline-input-wrap:focus-within {
            border-bottom-color: var(--brand-violet-light);
        }

        .underline-input {
            width: 100%;
            background: transparent;
            border: none;
            outline: none;
            color: #ffffff;
            font-size: 0.94rem;
            font-weight: 500;
            padding: 0.5rem 2.2rem 0.5rem 0;
            font-family: inherit;
        }

        .underline-input::placeholder {
            color: #64748b;
        }

        /* Prevent white autofill flash on dark background */
        .underline-input:-webkit-autofill,
        .underline-input:-webkit-autofill:hover,
        .underline-input:-webkit-autofill:focus {
            -webkit-text-fill-color: #ffffff;
            -webkit-box-shadow: 0 0 0px 1000px #080b18 inset;
            transition: background-color 5000s ease-in-out 0s;
        }

        .field-right-icon {
            position: absolute;
            right: 0.15rem;
            color: #e2e8f0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: none;
            border: none;
            padding: 0.25rem;
        }

        .field-right-btn {
            cursor: pointer;
            color: #cbd5e1;
            transition: color 0.15s ease;
        }

        .field-right-btn:hover {
            color: #ffffff;
        }

        .form-meta-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
            margin-bottom: 1.35rem;
            font-size: 0.78rem;
        }

        .remember-wrap {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            color: #cbd5e1;
            cursor: pointer;
            user-select: none;
        }

        .remember-wrap input[type="checkbox"] {
            accent-color: var(--brand-indigo-light);
            width: 15px;
            height: 15px;
            cursor: pointer;
        }

        .forgot-link {
            color: #a5b4fc;
            text-decoration: none;
            font-weight: 600;
        }

        .forgot-link:hover {
            color: #ffffff;
            text-decoration: underline;
        }

        .pill-login-btn {
            width: 100%;
            height: 44px;
            border: none;
            border-radius: 9999px;
            background: linear-gradient(90deg, #4338ca 0%, #6366f1 45%, #7c3aed 100%);
            color: #ffffff;
            font-size: 0.95rem;
            font-weight: 700;
            font-family: inherit;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            box-shadow: 0 8px 24px rgba(99, 102, 241, 0.45);
            transition: transform 0.15s ease, box-shadow 0.15s ease, opacity 0.15s ease;
        }

        .pill-login-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 10px 28px rgba(124, 58, 237, 0.55);
        }

        .pill-login-btn:active {
            transform: translateY(0);
        }

        .signup-row {
            margin-top: 1.15rem;
            text-align: center;
            font-size: 0.8rem;
            color: #cbd5e1;
        }

        .signup-row a {
            color: #a78bfa;
            font-weight: 700;
            text-decoration: none;
            margin-left: 0.25rem;
        }

        .signup-row a:hover {
            color: #ffffff;
            text-decoration: underline;
        }

        .alert-box {
            border-radius: 10px;
            padding: 0.7rem 0.85rem;
            margin-bottom: 1rem;
            font-size: 0.79rem;
            line-height: 1.4;
        }

        .alert-error {
            background: rgba(239, 68, 68, 0.14);
            border: 1px solid rgba(248, 113, 113, 0.45);
            color: #fecaca;
        }

        .alert-success {
            background: rgba(16, 185, 129, 0.14);
            border: 1px solid rgba(52, 211, 153, 0.45);
            color: #a7f3d0;
        }

        .alert-info {
            background: rgba(99, 102, 241, 0.16);
            border: 1px solid rgba(129, 140, 248, 0.45);
            color: #e0e7ff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .btn-spinner {
            display: none;
            animation: spin 0.8s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        .security-footer {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
            font-size: 0.72rem;
            color: #64748b;
            text-align: center;
        }

        @media (max-width: 780px) {
            .login-split-card {
                grid-template-columns: 1fr;
                min-height: auto;
            }
            .welcome-diagonal-bg::before {
                display: none;
            }
            .login-right {
                order: -1;
                background: linear-gradient(135deg, #1e1b4b 0%, #4f46e5 60%, #7c3aed 100%);
                align-items: center;
                text-align: center;
                padding: 1.75rem 1.5rem;
                border-bottom: 1.5px solid rgba(139, 92, 246, 0.6);
            }
            .welcome-desc {
                max-width: 100%;
            }
        }
    </style>
</head>
<body data-application-name="{{ $applicationName }}" data-login-preview-url="{{ $loginPreviewUrl }}" data-login-url="{{ route('login', [], false) }}" data-login-store-url="{{ route('login.store', [], false) }}" data-csrf-url="{{ route('sanctum.csrf-cookie', [], false) }}">
    <div class="login-wrapper" id="login">
        <main class="login-split-card" role="main">
            <div class="welcome-diagonal-bg" aria-hidden="true"></div>

            <!-- Left Panel: Login Form -->
            <section class="login-left">
                <h1 class="login-heading">Login</h1>

                @auth
                    <div class="alert-box alert-info">
                        <span>Logged in as: <strong>{{ auth()->user()->email }}</strong></span>
                        <a href="{{ auth()->user()->hasRole('Super Administrator') ? route('superadmin.dashboard') : route('shop.dashboard') }}" style="color: #a5b4fc; font-weight: 700; text-decoration: underline;">Go to Dashboard &rarr;</a>
                    </div>
                @endauth

                @if (session('status'))
                    <div class="alert-box alert-success" role="status">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert-box alert-error" role="alert">
                        <ul style="margin: 0; padding-left: 1.1rem;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (isset($currentUser) && $currentUser)
                    <div class="alert-box alert-info">
                        <div>
                            <span style="color: #a5b4fc;">Active:</span>
                            <strong>{{ $currentUser->name }}</strong>
                        </div>
                        <div style="display: flex; gap: 0.65rem; align-items: center;">
                            @if (isset($currentDestination) && $currentDestination)
                                <a href="{{ $currentDestination }}" style="color: #a5b4fc; font-weight: 700; text-decoration: none;">Workspace &rarr;</a>
                            @endif
                            <a href="{{ route('logout') }}" style="color: #fca5a5; font-weight: 600; text-decoration: underline;">Log out</a>
                        </div>
                    </div>
                @endif

                <form id="fallbackLoginForm" method="POST" action="{{ route('login.store') }}" novalidate>
                    @csrf

                    <!-- Quick Demo Accounts -->
                    <div class="demo-box">
                        <div class="demo-box-header">
                            <span>Quick Accounts</span>
                            <span style="color: #a5b4fc;">Click to fill</span>
                        </div>
                        <div class="demo-pills-grid">
                            <button type="button" onclick="fillDemoCredentials('shelinim.senevirathna@gmail.com', 'Abc-123456789', 'pillShopOwner')" class="demo-account-pill active" id="pillShopOwner" title="Shop Owner Account">
                                <div style="font-size: 0.72rem; font-weight: 700; display: flex; align-items: center; gap: 0.3rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="#818cf8" stroke-width="2.2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
                                    <span>Owner</span>
                                </div>
                                <div style="font-size: 0.63rem; color: #a5b4fc; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">shelinim...</div>
                            </button>
                            <button type="button" onclick="fillDemoCredentials('s2@gmail.com', 'password123', 'pillStaff')" class="demo-account-pill" id="pillStaff" title="Staff / Cashier Account">
                                <div style="font-size: 0.72rem; font-weight: 700; display: flex; align-items: center; gap: 0.3rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="#38bdf8" stroke-width="2.2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                                    <span>Cashier</span>
                                </div>
                                <div style="font-size: 0.63rem; color: #94a3b8; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">s2@gmail.com</div>
                            </button>
                            <button type="button" onclick="fillDemoCredentials('superadmin@pos.lk', 'password', 'pillSuperAdmin')" class="demo-account-pill" id="pillSuperAdmin" title="Super Admin Account">
                                <div style="font-size: 0.72rem; font-weight: 700; display: flex; align-items: center; gap: 0.3rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="#c084fc" stroke-width="2.2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
                                    <span>Admin</span>
                                </div>
                                <div style="font-size: 0.63rem; color: #94a3b8; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">superadmin...</div>
                            </button>
                        </div>
                    </div>

                    <!-- Email / Username Field -->
                    <div class="underline-field">
                        <label for="email">Email / Username</label>
                        <div class="underline-input-wrap">
                            <input
                                id="email"
                                name="email"
                                type="email"
                                autocomplete="username"
                                inputmode="email"
                                class="underline-input"
                                value="{{ old('email', 'shelinim.senevirathna@gmail.com') }}"
                                required
                                autofocus
                                placeholder="Enter your email"
                            >
                            <span class="field-right-icon" aria-hidden="true">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z"/>
                                </svg>
                            </span>
                        </div>
                    </div>

                    <!-- Password Field -->
                    <div class="underline-field">
                        <label for="password">Password</label>
                        <div class="underline-input-wrap">
                            <input
                                id="password"
                                name="password"
                                type="password"
                                autocomplete="current-password"
                                class="underline-input"
                                value="{{ old('email') ? '' : 'Abc-123456789' }}"
                                required
                                placeholder="Enter your password"
                            >
                            <button type="button" class="field-right-icon field-right-btn" onclick="toggleFallbackPassword('password', this)" aria-label="Toggle password visibility" title="Show / Hide Password">
                                <svg id="eyeIconOpen" width="17" height="17" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M18 8h-1V6c0-2.76-2.24-5-5-5S7 3.24 7 6v2H6c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V10c0-1.1-.9-2-2-2zm-6 9c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2zm3.1-9H8.9V6c0-1.71 1.39-3.1 3.1-3.1 1.71 0 3.1 1.39 3.1 3.1v2z"/>
                                </svg>
                                <svg id="eyeIconClosed" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display: none;">
                                    <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path>
                                    <line x1="1" y1="1" x2="23" y2="23"></line>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="form-meta-row">
                        <label class="remember-wrap" for="remember">
                            <input type="checkbox" id="remember" name="remember" value="1" checked>
                            <span>Keep me logged in</span>
                        </label>
                        <a href="{{ route('password.request') }}" class="forgot-link">Forgot password?</a>
                    </div>

                    <button type="submit" id="loginSubmitBtn" class="pill-login-btn">
                        <svg id="loginSpinner" class="btn-spinner" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <circle cx="12" cy="12" r="10" stroke-opacity="0.25"></circle>
                            <path d="M12 2a10 10 0 0 1 10 10" stroke-linecap="round"></path>
                        </svg>
                        <span id="loginSubmitText">Login</span>
                    </button>

                    <div class="signup-row">
                        Don't have an account?
                        <a href="{{ route('register') }}">Sign Up</a>
                    </div>
                </form>
            </section>

            <!-- Right Panel: Welcome Back Diagonal Banner -->
            <aside class="login-right">
                <div class="welcome-brand-pill">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3">
                        <rect x="5" y="2" width="14" height="20" rx="2" ry="2"></rect>
                        <line x1="12" y1="18" x2="12.01" y2="18"></line>
                    </svg>
                    <span>{{ $applicationName }}</span>
                </div>
                <h2 class="welcome-title">WELCOME<br>BACK!</h2>
                <p class="welcome-desc">
                    Smart Phone Shop POS, IMEI Stock Control, Cashier Tills &amp; Repair Management in one unified cloud workspace.
                </p>
            </aside>
        </main>

        <div class="security-footer" aria-label="Security status" style="flex-wrap: wrap; justify-content: center; gap: 0.5rem 1rem;">
            <span style="display: inline-flex; align-items: center; gap: 0.45rem;">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#10b981" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                </svg>
                <span>Secure Multi-Tenant POS &bull; 7-Day Free Trial Ready</span>
            </span>
            <span style="display: inline-flex; align-items: center; gap: 0.45rem;">
                <span>Developed by</span>
                <a href="https://www.perfectsolutioninternational.com/" target="_blank" rel="noopener noreferrer" title="Perfect Solution International — Visit Website" style="display: inline-flex; align-items: center; background: #ffffff; padding: 3px 8px; border-radius: 6px; text-decoration: none;">
                    <img src="{{ asset('images/perfect-solution-logo.jpg') }}" alt="Perfect Solution International" style="height: 20px; width: auto; object-fit: contain; display: block;">
                </a>
            </span>
        </div>
    </div>

    <script>
        function fillDemoCredentials(email, password, pillId) {
            const emailInput = document.getElementById('email');
            const passwordInput = document.getElementById('password');

            if (emailInput) emailInput.value = email;
            if (passwordInput) passwordInput.value = password;

            document.querySelectorAll('.demo-account-pill').forEach(function(pill) {
                pill.classList.remove('active');
            });

            if (pillId) {
                const targetPill = document.getElementById(pillId);
                if (targetPill) targetPill.classList.add('active');
            }
        }

        function toggleFallbackPassword(inputId, btn) {
            const input = document.getElementById(inputId);
            const eyeOpen = document.getElementById('eyeIconOpen');
            const eyeClosed = document.getElementById('eyeIconClosed');

            if (input.type === 'password') {
                input.type = 'text';
                if (eyeOpen) eyeOpen.style.display = 'none';
                if (eyeClosed) eyeClosed.style.display = 'inline-block';
                btn.setAttribute('aria-label', 'Hide password');
            } else {
                input.type = 'password';
                if (eyeOpen) eyeOpen.style.display = 'inline-block';
                if (eyeClosed) eyeClosed.style.display = 'none';
                btn.setAttribute('aria-label', 'Show password');
            }
        }

        const loginForm = document.getElementById('fallbackLoginForm');
        const emailField = document.getElementById('email');
        const passwordField = document.getElementById('password');
        if (emailField && passwordField) {
            emailField.addEventListener('input', function() {
                document.querySelectorAll('.demo-account-pill').forEach(p => p.classList.remove('active'));
                if (passwordField.value === 'Abc-123456789') {
                    passwordField.value = '';
                }
            });
        }
        const loginBtn = document.getElementById('loginSubmitBtn');
        const loginBtnText = document.getElementById('loginSubmitText');
        const loginSpinner = document.getElementById('loginSpinner');

        if (loginForm && loginBtn) {
            loginForm.addEventListener('submit', function() {
                loginBtn.disabled = true;
                if (loginSpinner) loginSpinner.style.display = 'inline-block';
                loginBtnText.textContent = 'Logging in...';
                loginBtn.style.opacity = '0.85';
                loginBtn.style.cursor = 'wait';
            });
        }
    </script>
</body>
</html>
