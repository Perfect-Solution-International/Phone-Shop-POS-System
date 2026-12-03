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
        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html {
            min-height: 100%;
            background-color: #050914;
            background-image:
                radial-gradient(ellipse 75% 55% at 50% 15%, rgba(6, 182, 212, 0.22), transparent 65%),
                radial-gradient(circle 480px at 80% 78%, rgba(124, 58, 237, 0.2), transparent 68%),
                radial-gradient(circle 440px at 20% 70%, rgba(79, 70, 229, 0.22), transparent 68%);
            background-repeat: no-repeat;
            background-attachment: fixed;
        }

        body {
            min-height: 100vh;
            min-height: 100dvh;
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background: transparent;
            color: #ffffff;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            -webkit-font-smoothing: antialiased;
        }

        .login-stage {
            flex: 1;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: clamp(1rem, 2.5vw, 1.85rem) 1rem;
        }

        /* Realistic Tall Smartphone Chassis */
        .phone-device-shell {
            position: relative;
            width: 100%;
            max-width: 336px;
            padding: 8px;
            border-radius: 48px;
            background: linear-gradient(160deg, #64748b 0%, #334155 22%, #0f172a 58%, #475569 100%);
            box-shadow:
                0 0 0 1px rgba(255, 255, 255, 0.2),
                0 32px 75px -12px rgba(0, 0, 0, 0.9),
                0 0 85px -18px rgba(6, 182, 212, 0.42);
        }

        .phone-btn-power {
            position: absolute;
            right: -3px;
            top: 175px;
            width: 2.5px;
            height: 64px;
            background: linear-gradient(180deg, #94a3b8, #475569);
            border-radius: 0 3px 3px 0;
        }
        .phone-btn-action {
            position: absolute;
            left: -3px;
            top: 122px;
            width: 2.5px;
            height: 22px;
            background: linear-gradient(180deg, #94a3b8, #475569);
            border-radius: 3px 0 0 3px;
        }
        .phone-btn-vol-up {
            position: absolute;
            left: -3px;
            top: 160px;
            width: 2.5px;
            height: 44px;
            background: linear-gradient(180deg, #94a3b8, #475569);
            border-radius: 3px 0 0 3px;
        }
        .phone-btn-vol-down {
            position: absolute;
            left: -3px;
            top: 214px;
            width: 2.5px;
            height: 44px;
            background: linear-gradient(180deg, #94a3b8, #475569);
            border-radius: 3px 0 0 3px;
        }

        /* OLED Screen */
        .phone-screen {
            position: relative;
            width: 100%;
            min-height: 675px;
            border-radius: 40px;
            background:
                radial-gradient(ellipse 100% 42% at 50% 6%, rgba(6, 182, 212, 0.26), transparent 68%),
                radial-gradient(circle 200px at 75% 24%, rgba(124, 58, 237, 0.28), transparent 70%),
                linear-gradient(180deg, #0c1428 0%, #091022 45%, #060a16 100%);
            border: 1px solid rgba(148, 163, 184, 0.14);
            overflow: hidden;
            padding: 0.8rem 1rem 0.75rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 0.7rem;
        }

        /* Status Bar + Dynamic Island */
        .phone-status-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0.05rem 0.35rem 0.15rem;
            font-size: 0.72rem;
            font-weight: 700;
            color: #e2e8f0;
        }

        .dynamic-island {
            width: 92px;
            height: 22px;
            background: #02040a;
            border-radius: 999px;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            padding-right: 7px;
            box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.08);
        }

        .camera-lens {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: radial-gradient(circle at 35% 35%, #38bdf8 0%, #1e3a8a 45%, #020617 100%);
        }

        .status-icons {
            display: inline-flex;
            align-items: center;
            gap: 0.28rem;
            color: #e2e8f0;
        }

        /* Holographic Dual-Phone Illustration */
        .hero-art-wrap {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            padding-top: 0.1rem;
        }

        .brand-lockup {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            margin-top: 0.15rem;
        }

        .brand-wordmark {
            font-size: 1.28rem;
            font-weight: 800;
            letter-spacing: 0.04em;
            color: #ffffff;
        }

        .login-heading {
            font-size: 1.05rem;
            font-weight: 800;
            color: #f8fafc;
            margin-top: 0.2rem;
            letter-spacing: -0.01em;
        }

        .login-subheading {
            font-size: 0.71rem;
            color: #94a3b8;
            margin-top: 0.12rem;
            font-weight: 500;
        }

        /* Glassmorphic Form Container inside Phone */
        .glass-auth-card {
            background: rgba(15, 23, 42, 0.72);
            border: 1px solid rgba(56, 189, 248, 0.25);
            border-radius: 20px;
            padding: 0.85rem;
            box-shadow:
                0 12px 30px rgba(0, 0, 0, 0.45),
                inset 0 1px 0 rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(12px);
        }

        /* Segmented Quick-Role Tabs */
        .segmented-tabs {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 0.25rem;
            background: rgba(2, 6, 23, 0.65);
            border: 1px solid rgba(148, 163, 184, 0.16);
            border-radius: 10px;
            padding: 0.2rem;
            margin-bottom: 0.78rem;
        }
        .demo-account-pill {
            background: transparent;
            border: none;
            border-radius: 8px;
            padding: 0.36rem 0.25rem;
            font-family: inherit;
            font-size: 0.71rem;
            font-weight: 700;
            color: #94a3b8;
            cursor: pointer;
            transition: all 0.15s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.28rem;
        }
        .demo-account-pill:hover {
            color: #e2e8f0;
        }
        .demo-account-pill.active {
            background: rgba(56, 189, 248, 0.18);
            color: #ffffff;
            box-shadow: inset 0 0 0 1px rgba(56, 189, 248, 0.45);
        }

        /* Alerts */
        .alert-box {
            padding: 0.48rem 0.65rem;
            border-radius: 10px;
            font-size: 0.7rem;
            margin-bottom: 0.65rem;
            line-height: 1.38;
        }
        .alert-error {
            background: rgba(239, 68, 68, 0.16);
            border: 1px solid rgba(239, 68, 68, 0.45);
            color: #fca5a5;
        }
        .alert-success {
            background: rgba(16, 185, 129, 0.16);
            border: 1px solid rgba(16, 185, 129, 0.45);
            color: #6ee7b7;
        }
        .alert-info {
            background: rgba(56, 189, 248, 0.14);
            border: 1px solid rgba(56, 189, 248, 0.38);
            color: #e0f2fe;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.4rem;
            flex-wrap: wrap;
        }

        /* Inputs */
        .field-group {
            margin-bottom: 0.68rem;
        }
        .field-group label {
            display: block;
            font-size: 0.7rem;
            font-weight: 600;
            color: #cbd5e1;
            margin-bottom: 0.26rem;
        }
        .input-box {
            position: relative;
            display: flex;
            align-items: center;
            background: rgba(30, 41, 59, 0.65);
            border: 1px solid rgba(148, 163, 184, 0.24);
            border-radius: 10px;
            padding: 0 0.72rem;
            transition: border-color 0.18s ease, box-shadow 0.18s ease;
        }
        .input-box:focus-within {
            border-color: #22d3ee;
            box-shadow: 0 0 0 2.5px rgba(34, 211, 238, 0.18);
        }
        .input-icon {
            color: #94a3b8;
            display: inline-flex;
            align-items: center;
            margin-right: 0.5rem;
            flex-shrink: 0;
        }
        .clean-input {
            width: 100%;
            border: none;
            background: transparent;
            color: #ffffff;
            font-family: inherit;
            font-size: 0.8rem;
            font-weight: 500;
            padding: 0.54rem 0;
            outline: none;
        }
        .clean-input::placeholder {
            color: #64748b;
        }
        .clean-input:-webkit-autofill,
        .clean-input:-webkit-autofill:focus {
            -webkit-box-shadow: 0 0 0 100px #1e293b inset !important;
            -webkit-text-fill-color: #ffffff !important;
        }
        .phone-eye-btn {
            background: none;
            border: none;
            color: #94a3b8;
            cursor: pointer;
            padding: 0.2rem;
            display: inline-flex;
            align-items: center;
            margin-left: 0.25rem;
        }
        .phone-eye-btn:hover {
            color: #ffffff;
        }

        .form-meta-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin: 0.05rem 0 0.78rem;
            font-size: 0.7rem;
        }
        .remember-wrap {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            color: #cbd5e1;
            font-weight: 500;
            cursor: pointer;
        }
        .remember-wrap input[type="checkbox"] {
            width: 13px;
            height: 13px;
            accent-color: #22d3ee;
            cursor: pointer;
        }
        .forgot-link {
            color: #38bdf8;
            text-decoration: none;
            font-weight: 600;
        }
        .forgot-link:hover {
            color: #7dd3fc;
            text-decoration: underline;
        }

        /* Vibrant Cyan -> Indigo -> Violet CTA */
        .pill-login-btn {
            width: 100%;
            height: 41px;
            border: none;
            border-radius: 11px;
            background: linear-gradient(90deg, #06b6d4 0%, #4f46e5 52%, #7c3aed 100%);
            color: #ffffff;
            font-family: inherit;
            font-size: 0.88rem;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
            box-shadow: 0 8px 22px -4px rgba(6, 182, 212, 0.45);
            transition: transform 0.15s ease, box-shadow 0.2s ease;
        }
        .pill-login-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 12px 26px -4px rgba(79, 70, 229, 0.65);
        }
        .pill-login-btn:disabled {
            opacity: 0.75;
            cursor: wait;
        }
        .btn-spinner {
            display: none;
            animation: spin 0.8s linear infinite;
        }
        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Bottom Trial Strip inside Phone */
        .phone-trial-banner {
            background: rgba(15, 23, 42, 0.82);
            border: 1px solid rgba(148, 163, 184, 0.18);
            border-radius: 12px;
            padding: 0.5rem 0.7rem;
            font-size: 0.69rem;
            color: #cbd5e1;
            text-align: center;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.35rem;
            flex-wrap: wrap;
        }
        .phone-trial-banner a {
            color: #38bdf8;
            font-weight: 700;
            text-decoration: none;
        }
        .phone-trial-banner a:hover {
            text-decoration: underline;
        }

        .phone-home-bar {
            width: 112px;
            height: 4px;
            border-radius: 999px;
            background: rgba(248, 250, 252, 0.35);
            margin: 0.15rem auto 0;
        }

        /* Page-Bottom Footer (Outside Login Container) */
        .page-bottom-footer {
            width: 100%;
            padding: 0.85rem 1.5rem;
            border-top: 1px solid rgba(148, 163, 184, 0.12);
            background: rgba(4, 7, 18, 0.55);
            backdrop-filter: blur(8px);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-wrap: wrap;
            gap: 0.5rem 1.25rem;
            font-size: 0.76rem;
            color: #94a3b8;
            text-align: center;
        }

        @media (max-width: 400px) {
            .phone-device-shell {
                border-radius: 36px;
                padding: 6px;
            }
            .phone-screen {
                border-radius: 30px;
                padding: 0.65rem 0.85rem;
            }
            .phone-btn-power,
            .phone-btn-action,
            .phone-btn-vol-up,
            .phone-btn-vol-down {
                display: none;
            }
        }
    </style>
</head>
<body data-application-name="{{ $applicationName }}" data-login-preview-url="{{ $loginPreviewUrl }}" data-login-url="{{ route('login', [], false) }}" data-login-store-url="{{ route('login.store', [], false) }}" data-csrf-url="{{ route('sanctum.csrf-cookie', [], false) }}">
    <main class="login-stage" id="login" role="main">
        <div class="phone-device-shell">
            <span class="phone-btn-action" aria-hidden="true"></span>
            <span class="phone-btn-vol-up" aria-hidden="true"></span>
            <span class="phone-btn-vol-down" aria-hidden="true"></span>
            <span class="phone-btn-power" aria-hidden="true"></span>

            <div class="phone-screen">
                <!-- Status Bar + Dynamic Island -->
                <div class="phone-status-bar" aria-hidden="true">
                    <span id="phoneLiveClock">{{ now()->format('H:i') }}</span>
                    <div class="dynamic-island">
                        <span class="camera-lens"></span>
                    </div>
                    <span class="status-icons">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor"><rect x="2" y="14" width="3" height="6" rx="1"></rect><rect x="7" y="10" width="3" height="10" rx="1"></rect><rect x="12" y="6" width="3" height="14" rx="1"></rect><rect x="17" y="2" width="3" height="18" rx="1"></rect></svg>
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M5 12.55a11 11 0 0 1 14.08 0"></path><path d="M8.53 16.11a6 6 0 0 1 6.95 0"></path><line x1="12" y1="20" x2="12.01" y2="20"></line></svg>
                        <svg width="17" height="13" viewBox="0 0 28 16" fill="none"><rect x="1" y="2" width="22" height="12" rx="3" stroke="currentColor" stroke-width="1.8"></rect><rect x="3.5" y="4.5" width="16" height="7" rx="1.5" fill="#10b981"></rect><path d="M25 6v4" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path></svg>
                    </span>
                </div>

                <!-- Holographic Dual-Phone POS Showcase Header -->
                <div class="hero-art-wrap">
                    <svg width="205" height="108" viewBox="0 0 220 115" fill="none" aria-hidden="true">
                        <defs>
                            <linearGradient id="ringGrad" x1="15" y1="75" x2="205" y2="40" gradientUnits="userSpaceOnUse">
                                <stop offset="0%" stop-color="#22d3ee" stop-opacity="0.85"/>
                                <stop offset="50%" stop-color="#6366f1" stop-opacity="0.9"/>
                                <stop offset="100%" stop-color="#a855f7" stop-opacity="0.85"/>
                            </linearGradient>
                            <linearGradient id="phoneBody1" x1="60" y1="12" x2="115" y2="98" gradientUnits="userSpaceOnUse">
                                <stop offset="0%" stop-color="#334155"/>
                                <stop offset="100%" stop-color="#0f172a"/>
                            </linearGradient>
                            <linearGradient id="phoneBody2" x1="102" y1="8" x2="158" y2="96" gradientUnits="userSpaceOnUse">
                                <stop offset="0%" stop-color="#06b6d4"/>
                                <stop offset="55%" stop-color="#4f46e5"/>
                                <stop offset="100%" stop-color="#1e1b4b"/>
                            </linearGradient>
                        </defs>
                        <!-- Back Orbit Ring -->
                        <ellipse cx="110" cy="64" rx="88" ry="26" transform="rotate(-10 110 64)" stroke="url(#ringGrad)" stroke-width="2" stroke-opacity="0.45" fill="rgba(56,189,248,0.05)"/>
                        <!-- Left Phone (Rear Camera View) -->
                        <g transform="rotate(-14 82 55)">
                            <rect x="58" y="14" width="48" height="86" rx="9" fill="url(#phoneBody1)" stroke="#64748b" stroke-width="1.4"/>
                            <rect x="63" y="20" width="18" height="18" rx="4" fill="#1e293b" stroke="#475569" stroke-width="0.9"/>
                            <circle cx="68" cy="25" r="2.6" fill="#0ea5e9"/>
                            <circle cx="75" cy="29" r="2.6" fill="#6366f1"/>
                            <circle cx="68" cy="33" r="2.6" fill="#38bdf8"/>
                        </g>
                        <!-- Right Phone (Screen View) -->
                        <g transform="rotate(10 132 52)">
                            <rect x="106" y="10" width="50" height="88" rx="9" fill="#090d16" stroke="#94a3b8" stroke-width="1.4"/>
                            <rect x="110" y="14" width="42" height="80" rx="6" fill="url(#phoneBody2)"/>
                            <rect x="124" y="17" width="14" height="3.5" rx="1.75" fill="#020617"/>
                            <path d="M114 48 C124 38, 138 60, 148 44" stroke="#67e8f9" stroke-width="1.8" fill="none" stroke-linecap="round"/>
                            <path d="M114 64 C126 52, 136 72, 148 58" stroke="#c4b5fd" stroke-width="1.5" fill="none" stroke-linecap="round"/>
                        </g>
                        <!-- Front Glowing Orbit Ring & Floating Chips -->
                        <path d="M26 78 C55 96, 165 82, 195 48" stroke="url(#ringGrad)" stroke-width="2.2" fill="none" stroke-linecap="round"/>
                        <rect x="34" y="62" width="18" height="18" rx="5" fill="#0f172a" stroke="#22d3ee" stroke-width="1.2"/>
                        <path d="M40 71 L43 74 L47 68" stroke="#22d3ee" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                        <rect x="166" y="64" width="18" height="18" rx="5" fill="#0f172a" stroke="#a855f7" stroke-width="1.2"/>
                        <rect x="171" y="69" width="8" height="8" rx="1.5" stroke="#c084fc" stroke-width="1.3"/>
                    </svg>

                    <div class="brand-lockup">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#38bdf8" stroke-width="2.2">
                            <rect x="5" y="2" width="14" height="20" rx="2.5"></rect>
                            <line x1="12" y1="18" x2="12.01" y2="18"></line>
                        </svg>
                        <span class="brand-wordmark">PHONE POS</span>
                    </div>
                    <h1 class="login-heading">WELCOME</h1>
                    <p class="login-subheading">Sign in to manage stock, POS &amp; repairs</p>
                </div>

                <!-- Glassmorphic Auth Card -->
                <div class="glass-auth-card">
                    <!-- Quick Role Segmented Tabs -->
                    <div class="segmented-tabs" role="tablist" aria-label="Quick Role Login">
                        <button type="button" onclick="fillDemoCredentials('shelinim.senevirathna@gmail.com', 'Abc-123456789', 'pillShopOwner')" class="demo-account-pill active" id="pillShopOwner">
                            <span>Owner</span>
                        </button>
                        <button type="button" onclick="fillDemoCredentials('s2@gmail.com', 'password123', 'pillStaff')" class="demo-account-pill" id="pillStaff">
                            <span>Cashier</span>
                        </button>
                        <button type="button" onclick="fillDemoCredentials('superadmin@pos.lk', 'password', 'pillSuperAdmin')" class="demo-account-pill" id="pillSuperAdmin">
                            <span>Admin</span>
                        </button>
                    </div>

                    @auth
                        <div class="alert-box alert-info">
                            <span>Signed in as: <strong>{{ auth()->user()->email }}</strong></span>
                            <a href="{{ auth()->user()->hasRole('Super Administrator') ? route('superadmin.dashboard') : route('shop.dashboard') }}" style="color: #38bdf8; font-weight: 700; text-decoration: underline;">Dashboard &rarr;</a>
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
                                <span>Active:</span>
                                <strong>{{ $currentUser->name }}</strong>
                            </div>
                            <div style="display: flex; gap: 0.65rem; align-items: center;">
                                @if (isset($currentDestination) && $currentDestination)
                                    <a href="{{ $currentDestination }}" style="color: #38bdf8; font-weight: 700; text-decoration: none;">Workspace &rarr;</a>
                                @endif
                                <a href="{{ route('logout') }}" style="color: #fca5a5; font-weight: 600; text-decoration: underline;">Log out</a>
                            </div>
                        </div>
                    @endif

                    <form id="fallbackLoginForm" method="POST" action="{{ route('login.store') }}" novalidate>
                        @csrf

                        <div class="field-group">
                            <label for="email">Email</label>
                            <div class="input-box">
                                <span class="input-icon" aria-hidden="true">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <rect x="2" y="4" width="20" height="16" rx="2"></rect>
                                        <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path>
                                    </svg>
                                </span>
                                <input
                                    id="email"
                                    name="email"
                                    type="email"
                                    autocomplete="username"
                                    inputmode="email"
                                    class="clean-input"
                                    value="{{ old('email', 'shelinim.senevirathna@gmail.com') }}"
                                    required
                                    autofocus
                                    placeholder="Email"
                                >
                            </div>
                        </div>

                        <div class="field-group">
                            <label for="password">Password</label>
                            <div class="input-box">
                                <span class="input-icon" aria-hidden="true">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                                        <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                                    </svg>
                                </span>
                                <input
                                    id="password"
                                    name="password"
                                    type="password"
                                    autocomplete="current-password"
                                    class="clean-input"
                                    value="{{ old('email') ? '' : 'Abc-123456789' }}"
                                    required
                                    placeholder="Password"
                                >
                                <button type="button" class="phone-eye-btn" onclick="toggleFallbackPassword('password', this)" aria-label="Toggle password visibility" title="Show / Hide Password">
                                    <svg id="eyeIconOpen" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                        <circle cx="12" cy="12" r="3"></circle>
                                    </svg>
                                    <svg id="eyeIconClosed" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="display: none;">
                                        <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path>
                                        <line x1="1" y1="1" x2="23" y2="23"></line>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <div class="form-meta-row">
                            <label class="remember-wrap" for="remember">
                                <input type="checkbox" id="remember" name="remember" value="1" checked>
                                <span>Remember me</span>
                            </label>
                            <a href="{{ route('password.request') }}" class="forgot-link">Forgot Password?</a>
                        </div>

                        <button type="submit" id="loginSubmitBtn" class="pill-login-btn">
                            <svg id="loginSpinner" class="btn-spinner" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                <circle cx="12" cy="12" r="10" stroke-opacity="0.25"></circle>
                                <path d="M12 2a10 10 0 0 1 10 10" stroke-linecap="round"></path>
                            </svg>
                            <span id="loginSubmitText">Login &rarr;</span>
                        </button>
                    </form>
                </div>

                <!-- Bottom Strip inside Phone -->
                <div class="phone-trial-banner">
                    <span>7-Day Free Trial Ready &bull; Don't have an account?</span>
                    <a href="{{ route('register') }}">Sign Up</a>
                </div>

                <div class="phone-home-bar" aria-hidden="true"></div>
            </div>
        </div>
    </main>

    <!-- Page-Bottom Footer (Outside Login Container) -->
    <footer class="page-bottom-footer" aria-label="Security and developer info">
        <span style="display: inline-flex; align-items: center; gap: 0.45rem;">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#10b981" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
            </svg>
            <span>Secure Multi-Tenant POS</span>
        </span>
        <span style="display: inline-flex; align-items: center; gap: 0.45rem;">
            <span>Developed by</span>
            <a href="https://www.perfectsolutioninternational.com/" target="_blank" rel="noopener noreferrer" title="Perfect Solution International — Visit Website" style="display: inline-flex; align-items: center; text-decoration: none;">
                <img src="{{ asset('images/perfect-solution-logo-transparent.png') }}" alt="Perfect Solution International" style="height: 22px; width: auto; object-fit: contain; display: block;">
            </a>
        </span>
    </footer>

    <script>
        function updatePhoneClock() {
            const el = document.getElementById('phoneLiveClock');
            if (!el) return;
            const d = new Date();
            el.textContent = String(d.getHours()).padStart(2, '0') + ':' + String(d.getMinutes()).padStart(2, '0');
        }
        updatePhoneClock();
        setInterval(updatePhoneClock, 30000);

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
