<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Shop Console') — {{ auth()->user()->shop->name ?? 'Phone Shop POS' }}</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <meta name="theme-color" content="#4f46e5">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    <script>
        (function() {
            if (localStorage.getItem('pos_theme') === 'dark') {
                document.documentElement.setAttribute('data-theme', 'dark');
            }
        })();
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        :root {
            --brand-navy-950: #060913;
            --brand-navy-900: #0a0f1d;
            --brand-navy-850: #10172a;
            --brand-navy-800: #1e293b;
            --brand-indigo-600: #4f46e5;
            --brand-indigo-500: #6366f1;
            --brand-indigo-700: #4338ca;
            --brand-cyan-500: #06b6d4;
            --brand-cyan-400: #22d3ee;
            --surface-card: #ffffff;
            --surface-bg: #f8fafc;
            --surface-border: #e2e8f0;
            --surface-border-subtle: #f1f5f9;
            --text-heading: #0f172a;
            --text-body: #1e293b;
            --text-muted: #475569;
            --color-success: #10b981;
            --color-warning: #f59e0b;
            --color-danger: #ef4444;
            --color-info: #3b82f6;
            --radius-xl: 18px;
            --radius-lg: 14px;
            --radius-md: 10px;
            --radius-sm: 6px;
            --shadow-card: 0 1px 3px 0 rgba(0, 0, 0, 0.04), 0 8px 24px -4px rgba(0, 0, 0, 0.05);
            --shadow-hover: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 16px 32px -4px rgba(0, 0, 0, 0.08);
        }

        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        /* Modern Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }

        /* Light / Dark Theme Overrides */
        [data-theme="dark"] {
            --surface-card: #111827;
            --surface-bg: #0b1120;
            --surface-border: #1f2937;
            --surface-border-subtle: #1e293b;
            --text-heading: #f8fafc;
            --text-body: #e2e8f0;
            --text-muted: #cbd5e1;
            color-scheme: dark;
        }
        html:not([data-theme="dark"]) .shop-content [style*="color: #94a3b8"],
        html:not([data-theme="dark"]) .shop-content [style*="color:#94a3b8"] {
            color: #475569 !important;
        }
        [data-theme="dark"] body,
        [data-theme="dark"] .shop-workspace {
            background-color: #0b1120;
            color: #e2e8f0;
        }
        [data-theme="dark"] .shop-topbar {
            background: rgba(15, 23, 42, 0.92);
            border-bottom-color: #1e293b;
        }
        [data-theme="dark"] .shop-topbar-title,
        [data-theme="dark"] .shop-topbar-title .page-title-text,
        [data-theme="dark"] .hero-meta h1,
        [data-theme="dark"] .metric-value,
        [data-theme="dark"] .card-title {
            color: #f8fafc !important;
        }
        [data-theme="dark"] .dashboard-hero-banner {
            background: linear-gradient(135deg, rgba(79, 70, 229, 0.16) 0%, rgba(15, 23, 42, 0.95) 100%);
            border-color: #312e81;
        }
        [data-theme="dark"] .card,
        [data-theme="dark"] .metric-card,
        [data-theme="dark"] .settlement-card,
        [data-theme="dark"] .outlet-card,
        [data-theme="dark"] .cashbook-filter-bar,
        [data-theme="dark"] .cashbook-metric-card,
        [data-theme="dark"] .cashbook-split-card,
        [data-theme="dark"] .phone-stat-card,
        [data-theme="dark"] .combobox-dropdown,
        [data-theme="dark"] .modal-box {
            background: #111827 !important;
            border-color: #1f2937 !important;
            color: #e2e8f0 !important;
        }
        [data-theme="dark"] .combobox-item {
            color: #e2e8f0 !important;
        }
        [data-theme="dark"] .combobox-item:hover {
            background: #1e293b !important;
            color: #93c5fd !important;
        }
        [data-theme="dark"] .combobox-item.selected {
            background: rgba(99, 102, 241, 0.25) !important;
            color: #c7d2fe !important;
        }
        [data-theme="dark"] .shop-content select option {
            background: #111827;
            color: #f8fafc;
        }
        [data-theme="dark"] .settlement-card.cash {
            background: linear-gradient(145deg, rgba(16, 185, 129, 0.14) 0%, #111827 100%) !important;
            border-color: rgba(16, 185, 129, 0.35) !important;
        }
        [data-theme="dark"] .settlement-card.card-pos {
            background: linear-gradient(145deg, rgba(59, 130, 246, 0.14) 0%, #111827 100%) !important;
            border-color: rgba(59, 130, 246, 0.35) !important;
        }
        [data-theme="dark"] .settlement-card.bank-qr {
            background: linear-gradient(145deg, rgba(139, 92, 246, 0.14) 0%, #111827 100%) !important;
            border-color: rgba(139, 92, 246, 0.35) !important;
        }
        [data-theme="dark"] .phone-table-row:hover td {
            background-color: #1e293b !important;
        }
        [data-theme="dark"] .cashbook-metric-sub {
            color: #94a3b8 !important;
        }
        [data-theme="dark"] .card-header,
        [data-theme="dark"] .modal-header,
        [data-theme="dark"] .modal-footer {
            background: #111827 !important;
            border-color: #1f2937 !important;
        }
        [data-theme="dark"] .data-table th {
            background: #0f172a !important;
            color: #94a3b8 !important;
            border-bottom-color: #1f2937 !important;
        }
        [data-theme="dark"] .data-table td {
            background: #111827 !important;
            color: #e2e8f0 !important;
            border-bottom-color: #1f2937 !important;
        }
        [data-theme="dark"] .data-table tr:hover td {
            background: #1e293b !important;
        }
        [data-theme="dark"] .form-control,
        [data-theme="dark"] .shop-content input:not([type="checkbox"]):not([type="radio"]):not([type="submit"]):not([type="button"]),
        [data-theme="dark"] .shop-content select,
        [data-theme="dark"] .shop-content textarea {
            background-color: #0f172a !important;
            color: #f8fafc !important;
            border-color: #334155 !important;
        }
        [data-theme="dark"] .shop-content input::placeholder,
        [data-theme="dark"] .shop-content textarea::placeholder {
            color: #64748b !important;
        }
        .shop-subnav-tabs {
            background: #f1f5f9 !important;
            border: 1px solid #e2e8f0 !important;
            border-radius: 12px !important;
            padding: 0.45rem !important;
            gap: 0.45rem !important;
        }
        .shop-subnav-tabs a.btn-secondary {
            background: #ffffff !important;
            color: #1e293b !important;
            border: 1.5px solid #cbd5e1 !important;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.05) !important;
        }
        .shop-subnav-tabs a.btn-secondary svg {
            color: #4f46e5;
        }
        .shop-subnav-tabs a.btn-secondary:hover {
            background: #eef2ff !important;
            color: #4338ca !important;
            border-color: #818cf8 !important;
            transform: translateY(-1px);
        }
        .shop-subnav-tabs a.btn-primary {
            background: linear-gradient(135deg, #4f46e5 0%, #6366f1 55%, #7c3aed 100%) !important;
            color: #ffffff !important;
            border: 1px solid rgba(255, 255, 255, 0.22) !important;
            box-shadow: 0 4px 14px rgba(79, 70, 229, 0.4) !important;
        }
        [data-theme="dark"] .shop-subnav-tabs {
            background: #0f172a !important;
            border-color: #1e293b !important;
        }
        [data-theme="dark"] .shop-subnav-tabs a.btn-secondary {
            background: #172033 !important;
            color: #f1f5f9 !important;
            border: 1.5px solid rgba(99, 102, 241, 0.38) !important;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.25) !important;
        }
        [data-theme="dark"] .shop-subnav-tabs a.btn-secondary svg {
            color: #a5b4fc !important;
        }
        [data-theme="dark"] .shop-subnav-tabs a.btn-secondary:hover {
            background: #1e293b !important;
            color: #ffffff !important;
            border-color: #818cf8 !important;
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.25) !important;
        }
        [data-theme="dark"] .badge-success {
            background: rgba(16, 185, 129, 0.16) !important;
            color: #34d399 !important;
            border: 1px solid rgba(16, 185, 129, 0.3) !important;
        }
        [data-theme="dark"] .badge-danger {
            background: rgba(239, 68, 68, 0.16) !important;
            color: #f87171 !important;
            border: 1px solid rgba(239, 68, 68, 0.3) !important;
        }
        [data-theme="dark"] .badge-warning {
            background: rgba(245, 158, 11, 0.16) !important;
            color: #fbbf24 !important;
            border: 1px solid rgba(245, 158, 11, 0.3) !important;
        }
        [data-theme="dark"] .badge-info {
            background: rgba(59, 130, 246, 0.16) !important;
            color: #60a5fa !important;
            border: 1px solid rgba(59, 130, 246, 0.3) !important;
        }
        [data-theme="dark"] .btn-secondary,
        [data-theme="dark"] .btn-outline,
        [data-theme="dark"] .shop-content a.btn:not(.btn-primary):not(.btn-success):not(.btn-danger):not(.btn-warning),
        [data-theme="dark"] .shop-content button.btn:not(.btn-primary):not(.btn-success):not(.btn-danger):not(.btn-warning) {
            background: #1e293b !important;
            color: #e2e8f0 !important;
            border-color: #334155 !important;
        }
        [data-theme="dark"] .btn-secondary:hover,
        [data-theme="dark"] .btn-outline:hover {
            background: #334155 !important;
            color: #ffffff !important;
        }
        [data-theme="dark"] .theme-toggle-btn {
            background: #1e293b !important;
            color: #fde047 !important;
            border-color: #334155 !important;
        }

        /* System-Wide User-Friendly Dark Mode Surface & Text Harmonization */
        [data-theme="dark"] .shop-content [style*="background: #fff"],
        [data-theme="dark"] .shop-content [style*="background:#fff"],
        [data-theme="dark"] .shop-content [style*="background: #ffffff"],
        [data-theme="dark"] .shop-content [style*="background:#ffffff"],
        [data-theme="dark"] .shop-content [style*="background-color: #fff"],
        [data-theme="dark"] .shop-content [style*="background-color: #ffffff"],
        [data-theme="dark"] .shop-content [style*="background: rgb(255, 255, 255)"],
        [data-theme="dark"] .shop-content [style*="background-color: rgb(255, 255, 255)"] {
            background: #111827 !important;
            background-color: #111827 !important;
            border-color: #1f2937 !important;
        }
        [data-theme="dark"] .shop-content [style*="background: #f8fafc"],
        [data-theme="dark"] .shop-content [style*="background:#f8fafc"],
        [data-theme="dark"] .shop-content [style*="background-color: #f8fafc"],
        [data-theme="dark"] .shop-content [style*="background: #f1f5f9"],
        [data-theme="dark"] .shop-content [style*="background:#f1f5f9"],
        [data-theme="dark"] .shop-content [style*="background: #fbfcfe"],
        [data-theme="dark"] .shop-content [style*="background: #fbfcfd"],
        [data-theme="dark"] .shop-content [style*="background: rgb(248, 250, 252)"],
        [data-theme="dark"] .shop-content [style*="background-color: rgb(248, 250, 252)"],
        [data-theme="dark"] .shop-content [style*="background: rgb(241, 245, 249)"],
        [data-theme="dark"] .shop-content [style*="background-color: rgb(241, 245, 249)"] {
            background: #0f172a !important;
            background-color: #0f172a !important;
            border-color: #1e293b !important;
        }
        [data-theme="dark"] .shop-content [style*="background: #f0fdf4"],
        [data-theme="dark"] .shop-content [style*="background: #ecfdf5"],
        [data-theme="dark"] .shop-content [style*="background: #dcfce7"],
        [data-theme="dark"] .shop-content [style*="background-color: #ecfdf5"] {
            background: rgba(16, 185, 129, 0.13) !important;
            border-color: rgba(16, 185, 129, 0.32) !important;
        }
        [data-theme="dark"] .shop-content [style*="background: #fef2f2"],
        [data-theme="dark"] .shop-content [style*="background: #fee2e2"],
        [data-theme="dark"] .shop-content [style*="background: #fff1f2"],
        [data-theme="dark"] .shop-content [style*="background: #ffe4e6"],
        [data-theme="dark"] .shop-content [style*="background-color: #fef2f2"] {
            background: rgba(239, 68, 68, 0.13) !important;
            border-color: rgba(239, 68, 68, 0.32) !important;
        }
        [data-theme="dark"] .shop-content [style*="background: #eff6ff"],
        [data-theme="dark"] .shop-content [style*="background: #eef2ff"],
        [data-theme="dark"] .shop-content [style*="background: #e0e7ff"],
        [data-theme="dark"] .shop-content [style*="background: #f0f9ff"],
        [data-theme="dark"] .shop-content [style*="background: #e0f2fe"],
        [data-theme="dark"] .shop-content [style*="background-color: #eff6ff"] {
            background: rgba(59, 130, 246, 0.14) !important;
            border-color: rgba(59, 130, 246, 0.32) !important;
        }
        [data-theme="dark"] .shop-content [style*="background: #fffbeb"],
        [data-theme="dark"] .shop-content [style*="background: #fef3c7"],
        [data-theme="dark"] .shop-content [style*="background: #fff7ed"] {
            background: rgba(245, 158, 11, 0.14) !important;
            border-color: rgba(245, 158, 11, 0.32) !important;
        }
        [data-theme="dark"] .shop-content [style*="background: #faf5ff"],
        [data-theme="dark"] .shop-content [style*="background: #f5f3ff"] {
            background: rgba(139, 92, 246, 0.14) !important;
            border-color: rgba(139, 92, 246, 0.32) !important;
        }
        [data-theme="dark"] .shop-content [style*="color: #000"],
        [data-theme="dark"] .shop-content [style*="color:#000"],
        [data-theme="dark"] .shop-content [style*="color: #0f172a"],
        [data-theme="dark"] .shop-content [style*="color:#0f172a"],
        [data-theme="dark"] .shop-content [style*="color: #1e293b"],
        [data-theme="dark"] .shop-content [style*="color:#1e293b"] {
            color: #f8fafc !important;
        }
        [data-theme="dark"] .shop-content [style*="color: #334155"],
        [data-theme="dark"] .shop-content [style*="color:#334155"],
        [data-theme="dark"] .shop-content [style*="color: #475569"],
        [data-theme="dark"] .shop-content [style*="color:#475569"] {
            color: #e2e8f0 !important;
        }
        [data-theme="dark"] .shop-content [style*="color: #64748b"],
        [data-theme="dark"] .shop-content [style*="color:#64748b"],
        [data-theme="dark"] .shop-content [style*="color: #94a3b8"] {
            color: #cbd5e1 !important;
        }
        [data-theme="dark"] .shop-content h1,
        [data-theme="dark"] .shop-content h2,
        [data-theme="dark"] .shop-content h3,
        [data-theme="dark"] .shop-content h4,
        [data-theme="dark"] .shop-content label {
            color: #f8fafc;
        }
        [data-theme="dark"] .shop-content [style*="color: #065f46"],
        [data-theme="dark"] .shop-content [style*="color: #166534"],
        [data-theme="dark"] .shop-content [style*="color: #15803d"],
        [data-theme="dark"] .shop-content [style*="color: #047857"],
        [data-theme="dark"] .shop-content [style*="color: #14532d"] {
            color: #34d399 !important;
        }
        [data-theme="dark"] .shop-content [style*="color: #991b1b"],
        [data-theme="dark"] .shop-content [style*="color: #b91c1c"],
        [data-theme="dark"] .shop-content [style*="color: #dc2626"] {
            color: #f87171 !important;
        }
        [data-theme="dark"] .shop-content [style*="color: #4338ca"],
        [data-theme="dark"] .shop-content [style*="color: #3730a3"],
        [data-theme="dark"] .shop-content [style*="color: #1e40af"],
        [data-theme="dark"] .shop-content [style*="color: #1d4ed8"],
        [data-theme="dark"] .shop-content [style*="color: #0369a1"] {
            color: #93c5fd !important;
        }
        [data-theme="dark"] .shop-content [style*="color: #92400e"],
        [data-theme="dark"] .shop-content [style*="color: #b45309"],
        [data-theme="dark"] .shop-content [style*="color: #d97706"],
        [data-theme="dark"] .shop-content [style*="color: #78350f"] {
            color: #fbbf24 !important;
        }
        [data-theme="dark"] .shop-content table th {
            background: #0f172a !important;
            color: #cbd5e1 !important;
            border-color: #1f2937 !important;
        }
        [data-theme="dark"] .shop-content table td {
            border-color: #1f2937 !important;
            color: #f1f5f9 !important;
        }
        [data-theme="dark"] .shop-content table td span:not(.badge):not([class*="badge-"]),
        [data-theme="dark"] .shop-content table td strong:not(.badge),
        [data-theme="dark"] .shop-content table td p,
        [data-theme="dark"] .shop-content table td div {
            color: #e2e8f0 !important;
        }
        [data-theme="dark"] .phone-thumb-placeholder {
            background: rgba(99, 102, 241, 0.14) !important;
            border-color: rgba(99, 102, 241, 0.32) !important;
            color: #a5b4fc !important;
        }
        [data-theme="dark"] .shop-content .card,
        [data-theme="dark"] .shop-content .card-body,
        [data-theme="dark"] .shop-content p,
        [data-theme="dark"] .shop-content li {
            color: #e2e8f0;
        }
        [data-theme="dark"] .shop-content .badge {
            color: #e2e8f0;
        }
        [data-theme="dark"] .shop-content .badge-success {
            background: rgba(16, 185, 129, 0.2) !important;
            color: #34d399 !important;
            border: 1px solid rgba(16, 185, 129, 0.4) !important;
        }
        [data-theme="dark"] .shop-content .badge-danger {
            background: rgba(239, 68, 68, 0.2) !important;
            color: #fca5a5 !important;
            border: 1px solid rgba(239, 68, 68, 0.4) !important;
        }
        [data-theme="dark"] .shop-content .badge-warning {
            background: rgba(245, 158, 11, 0.2) !important;
            color: #fcd34d !important;
            border: 1px solid rgba(245, 158, 11, 0.4) !important;
        }
        [data-theme="dark"] .shop-content .badge-info {
            background: rgba(59, 130, 246, 0.2) !important;
            color: #93c5fd !important;
            border: 1px solid rgba(59, 130, 246, 0.4) !important;
        }
        [data-theme="dark"] .shop-content .badge-purple {
            background: rgba(139, 92, 246, 0.2) !important;
            color: #c4b5fd !important;
            border: 1px solid rgba(139, 92, 246, 0.4) !important;
        }
        [data-theme="dark"] .shop-content h1,
        [data-theme="dark"] .shop-content h2,
        [data-theme="dark"] .shop-content h3,
        [data-theme="dark"] .shop-content h4,
        [data-theme="dark"] .shop-content label {
            color: #f8fafc !important;
        }
        ::-webkit-scrollbar-track {
            background: transparent;
        }
        ::-webkit-scrollbar-thumb {
            background: rgba(148, 163, 184, 0.4);
            border-radius: 9999px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: rgba(100, 116, 139, 0.7);
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background-color: var(--surface-bg);
            color: var(--text-body);
            min-height: 100vh;
            display: flex;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        /* High-Tech Dark Sidebar */
        .shop-sidebar {
            width: 268px;
            background: linear-gradient(180deg, #070b16 0%, #050811 100%);
            color: #ffffff;
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
            border-right: 1px solid rgba(255, 255, 255, 0.08);
            position: sticky;
            top: 0;
            height: 100vh;
            overflow: hidden;
            box-shadow: 4px 0 24px -4px rgba(0, 0, 0, 0.35);
            z-index: 30;
        }

        .shop-brand {
            padding: 1.35rem 1.25rem;
            display: flex;
            align-items: center;
            gap: 0.85rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.07);
            background: rgba(255, 255, 255, 0.02);
            position: relative;
        }

        .shop-brand-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: linear-gradient(135deg, #06b6d4 0%, #4f46e5 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            box-shadow: 0 4px 16px rgba(6, 182, 212, 0.45), inset 0 1px 1px rgba(255, 255, 255, 0.4);
            border: 1px solid rgba(255, 255, 255, 0.2);
            flex-shrink: 0;
        }

        .shop-brand-text {
            display: flex;
            flex-direction: column;
            overflow: hidden;
            min-width: 0;
        }

        .shop-brand-title {
            font-size: 0.95rem;
            font-weight: 800;
            color: #ffffff;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            letter-spacing: -0.01em;
        }

        .shop-brand-subtitle {
            font-size: 0.6875rem;
            color: #38bdf8;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 0.35rem;
            margin-top: 2px;
        }

        .shop-brand-subtitle::before {
            content: '';
            display: inline-block;
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background-color: #10b981;
            box-shadow: 0 0 8px #10b981;
        }

        .shop-nav {
            padding: 1rem 0.85rem;
            display: flex;
            flex-direction: column;
            gap: 0.3rem;
            flex: 1;
            overflow-y: auto;
        }

        .shop-nav-header {
            font-size: 0.6875rem;
            font-weight: 750;
            text-transform: uppercase;
            letter-spacing: 0.09em;
            color: #475569;
            padding: 0.85rem 0.65rem 0.35rem;
        }

        /* Ultra-Clean Modern Sidebar Navigation */
        .shop-nav {
            padding: 1rem 0.85rem;
            display: flex;
            flex-direction: column;
            gap: 0.4rem;
            flex: 1;
            overflow-y: auto;
        }

        .shop-nav-header {
            font-size: 0.6875rem;
            font-weight: 750;
            text-transform: uppercase;
            letter-spacing: 0.09em;
            color: #475569;
            padding: 0.85rem 0.65rem 0.35rem;
        }

        .shop-nav-divider {
            height: 1px;
            background: rgba(255, 255, 255, 0.06);
            margin: 0.5rem 0.35rem;
        }

        .shop-nav-item {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.625rem 0.8rem;
            color: #94a3b8;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 550;
            border-radius: 10px;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
        }

        .shop-nav-item svg {
            flex-shrink: 0;
            opacity: 0.85;
            transition: transform 0.2s ease, opacity 0.2s ease;
        }

        .shop-nav-item:hover {
            color: #ffffff;
            background-color: rgba(255, 255, 255, 0.06);
            transform: translateX(3px);
        }

        .shop-nav-item:hover svg {
            opacity: 1;
            transform: scale(1.08);
        }

        .shop-nav-item.active {
            color: #ffffff;
            background: linear-gradient(90deg, rgba(79, 70, 229, 0.22) 0%, rgba(6, 182, 212, 0.12) 100%);
            border-left: 3px solid #06b6d4;
            font-weight: 650;
            box-shadow: inset 0 0 16px rgba(6, 182, 212, 0.06);
        }

        .shop-nav-item.active svg {
            color: #38bdf8;
            opacity: 1;
        }

        .shop-nav-badge {
            margin-left: auto;
            padding: 0.15rem 0.55rem;
            border-radius: 9999px;
            font-size: 0.6875rem;
            font-weight: 700;
            background: rgba(255, 255, 255, 0.1);
            color: #e2e8f0;
            letter-spacing: 0.02em;
        }

        /* Modern Glass User Footer */
        .shop-user-footer {
            flex-shrink: 0;
            padding: 0.95rem 1.1rem;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            background: rgba(4, 7, 14, 0.7);
            backdrop-filter: blur(10px);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.65rem;
        }

        .shop-user-meta {
            display: flex;
            align-items: center;
            gap: 0.7rem;
            overflow: hidden;
            min-width: 0;
            text-decoration: none;
            padding: 0.35rem 0.5rem;
            margin: -0.35rem 0 -0.35rem -0.5rem;
            border-radius: 8px;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
            flex: 1;
        }

        .shop-user-meta:hover {
            background: rgba(255, 255, 255, 0.08);
            transform: translateX(2px);
        }

        .shop-user-meta:hover .shop-user-name {
            color: #38bdf8;
        }

        .shop-user-meta:hover .shop-user-avatar {
            transform: scale(1.06);
            box-shadow: 0 0 12px rgba(6, 182, 212, 0.5);
        }

        .shop-user-meta.active {
            background: rgba(6, 182, 212, 0.15);
            border: 1px solid rgba(6, 182, 212, 0.35);
        }

        .shop-user-avatar {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: linear-gradient(135deg, #06b6d4 0%, #4f46e5 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            font-size: 0.875rem;
            font-weight: 800;
            flex-shrink: 0;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.35);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .shop-user-details {
            display: flex;
            flex-direction: column;
            overflow: hidden;
            min-width: 0;
        }

        .shop-user-name {
            font-size: 0.8125rem;
            font-weight: 700;
            color: #f1f5f9;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            line-height: 1.25;
        }

        .shop-user-role {
            font-size: 0.6875rem;
            color: #38bdf8;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            font-weight: 700;
            margin-top: 2px;
        }

        .shop-logout-btn {
            background: rgba(239, 68, 68, 0.12);
            border: 1px solid rgba(239, 68, 68, 0.28);
            color: #fca5a5;
            padding: 0.4rem 0.7rem;
            border-radius: 8px;
            font-size: 0.75rem;
            font-weight: 650;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            text-decoration: none;
            flex-shrink: 0;
        }

        .shop-logout-btn:hover {
            background: #ef4444;
            color: #ffffff;
            border-color: #ef4444;
            transform: translateY(-1px);
            box-shadow: 0 4px 10px rgba(239, 68, 68, 0.4);
        }

        /* Main Workspace Container */
        .shop-workspace {
            flex: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
            overflow-x: hidden;
            background: #f8fafc;
        }

        /* Glassmorphic Responsive Topbar */
        .shop-topbar {
            min-height: 64px;
            height: auto;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid rgba(226, 232, 240, 0.85);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 0.65rem 1rem;
            padding: 0.75rem clamp(0.85rem, 2vw, 1.75rem);
            position: sticky;
            top: 0;
            z-index: 25;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.03);
            width: 100%;
            max-width: 100%;
            box-sizing: border-box;
        }

        .shop-topbar-left {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            min-width: 0;
            flex: 1 1 auto;
        }

        .shop-topbar-title {
            font-size: clamp(0.95rem, 1.5vw, 1.15rem);
            font-weight: 800;
            color: var(--text-heading);
            display: flex;
            align-items: center;
            gap: 0.5rem 0.65rem;
            letter-spacing: -0.02em;
            flex-wrap: wrap;
            line-height: 1.35;
            min-width: 0;
        }

        .page-title-text {
            line-height: 1.35;
            display: inline;
            word-break: normal;
            overflow-wrap: break-word;
        }

        .topbar-branch-name {
            display: inline-block;
            max-width: 140px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            vertical-align: middle;
        }

        .shop-topbar-actions {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            flex-wrap: wrap;
            margin-left: auto;
            flex-shrink: 0;
        }

        .shop-topbar-actions .btn {
            white-space: nowrap;
        }

        .shop-plan-pill {
            font-size: 0.6875rem;
            padding: 0.22rem 0.65rem;
            border-radius: 9999px;
            font-weight: 750;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            background: linear-gradient(135deg, #e0f2fe 0%, #e0e7ff 100%);
            color: #0369a1;
            border: 1px solid #bae6fd;
            white-space: nowrap;
        }

        .shop-content {
            padding: clamp(0.85rem, 1.6vw, 1.25rem);
            flex: 1;
        }

        /* Generic Utilities */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.55rem 1.1rem;
            font-size: 0.875rem;
            font-weight: 600;
            border-radius: 8px;
            border: 1px solid transparent;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.15s ease;
        }

        .btn-primary {
            background: linear-gradient(135deg, #4f46e5 0%, #6366f1 55%, #7c3aed 100%);
            color: #ffffff;
            box-shadow: 0 3px 10px rgba(79, 70, 229, 0.28);
        }
        .btn-primary:hover {
            opacity: 0.98;
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(99, 102, 241, 0.42);
        }

        .btn-secondary {
            background-color: #ffffff;
            color: var(--text-heading);
            border-color: var(--surface-border);
        }
        .btn-secondary:hover {
            background-color: #f1f5f9;
        }

        .btn-success {
            background-color: var(--color-success);
            color: #ffffff;
        }

        .btn-danger {
            background-color: var(--color-danger);
            color: #ffffff;
        }

        .btn-sm {
            padding: 0.35rem 0.75rem;
            font-size: 0.8125rem;
        }

        .card {
            background-color: var(--surface-card);
            border: 1px solid var(--surface-border);
            border-radius: 14px;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
            margin-bottom: 1rem;
            overflow: hidden;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }
        [data-theme="dark"] .card,
        [data-theme="dark"] .metric-card,
        [data-theme="dark"] .stat-card {
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.32);
        }
        .metric-card:hover,
        .stat-card:hover {
            transform: translateY(-2px);
            border-color: rgba(99, 102, 241, 0.55) !important;
            box-shadow: 0 8px 24px rgba(79, 70, 229, 0.16) !important;
        }
        .form-control:focus,
        .shop-content input:focus,
        .shop-content select:focus,
        .shop-content textarea:focus {
            outline: none;
            border-color: #6366f1 !important;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.2) !important;
        }

        /* Global Metrics Grid & Modern Stat Cards */
        .metrics-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 0.85rem;
            margin-bottom: 1.1rem;
        }

        .stat-card {
            background: #ffffff;
            border: 1px solid var(--surface-border);
            border-radius: 14px;
            padding: 1.35rem 1.4rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04);
            transition: all 0.2s ease;
            position: relative;
            overflow: hidden;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.07);
            border-color: #cbd5e1;
        }

        .stat-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 0.75rem;
        }

        .stat-card-title {
            font-size: 0.75rem;
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .stat-card-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .stat-card-value {
            font-size: 1.625rem;
            font-weight: 800;
            color: var(--text-heading);
            line-height: 1.2;
            letter-spacing: -0.02em;
            margin-bottom: 0.35rem;
        }

        .stat-card-change {
            font-size: 0.75rem;
            color: #64748b;
            display: flex;
            align-items: center;
            gap: 0.35rem;
        }

        .card-header {
            padding: 0.85rem 1.15rem;
            border-bottom: 1px solid var(--surface-border);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .card-title {
            font-size: 1rem;
            font-weight: 700;
            color: var(--text-heading);
        }

        .card-body {
            padding: 1.1rem 1.25rem;
        }

        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }

        table.data-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            font-size: 0.875rem;
        }

        table.data-table th {
            background-color: #f8fafc;
            color: var(--text-muted);
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.6875rem;
            letter-spacing: 0.05em;
            padding: 0.65rem 1rem;
            border-bottom: 1px solid var(--surface-border);
        }

        table.data-table td {
            padding: 0.72rem 1rem;
            border-bottom: 1px solid var(--surface-border);
            color: var(--text-body);
            vertical-align: middle;
        }

        table.data-table tr:hover td {
            background-color: #f8fafc;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            padding: 0.2rem 0.6rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .badge-success { background: #dcfce7; color: #15803d; }
        .badge-warning { background: #fef3c7; color: #b45309; }
        .badge-danger { background: #fee2e2; color: #b91c1c; }
        .badge-info { background: #e0f2fe; color: #0369a1; }
        .badge-purple { background: #f3e8ff; color: #7e22ce; }

        /* Modal system */
        .modal-backdrop {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(15, 23, 42, 0.65);
            backdrop-filter: blur(3px);
            z-index: 1200;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }

        .modal-backdrop.open {
            display: flex;
        }

        .modal-box {
            background: #ffffff;
            border-radius: 14px;
            max-width: 650px;
            width: 100%;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1);
        }

        /* Quick Search Modal & Filter Pills */
        .search-filter-pill {
            background: #ffffff;
            border: 1px solid #cbd5e1;
            color: #475569;
            font-size: 0.72rem;
            font-weight: 650;
            padding: 0.22rem 0.65rem;
            border-radius: 9999px;
            cursor: pointer;
            white-space: nowrap;
            transition: all 0.15s ease;
        }
        .search-filter-pill:hover {
            background: #f1f5f9;
            color: #0f172a;
        }
        .search-filter-pill.active {
            background: #4f46e5;
            border-color: #4f46e5;
            color: #ffffff;
        }
        .quick-search-result-item {
            padding: 0.6rem 0.85rem;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            background: #ffffff;
            margin-bottom: 0.45rem;
            transition: all 0.15s ease;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 0.75rem;
            text-decoration: none;
            color: inherit;
        }
        .quick-search-result-item:hover {
            border-color: #c7d2fe;
            background: #f8fafc;
            transform: translateY(-1px);
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
        }
        .search-category-header {
            font-size: 0.7rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #64748b;
            margin: 0.75rem 0 0.4rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        @keyframes modalSpin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        .modal-header {
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid var(--surface-border);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .modal-header h3 {
            font-size: 1.125rem;
            font-weight: 700;
            color: var(--text-heading);
        }

        .modal-close {
            background: none;
            border: none;
            font-size: 1.25rem;
            cursor: pointer;
            color: var(--text-muted);
        }

        .modal-body {
            padding: 1.5rem;
        }

        .form-group {
            margin-bottom: 1.15rem;
        }

        .form-group label {
            display: block;
            font-size: 0.8125rem;
            font-weight: 600;
            margin-bottom: 0.4rem;
            color: var(--text-heading);
        }

        .form-control {
            width: 100%;
            padding: 0.6rem 0.85rem;
            font-size: 0.875rem;
            border: 1.5px solid var(--surface-border);
            border-radius: 8px;
            color: var(--text-heading);
            background: #ffffff;
            transition: border-color 0.15s ease;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--brand-indigo-600);
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.12);
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        .alert {
            padding: 0.875rem 1.15rem;
            border-radius: 8px;
            margin-bottom: 1.25rem;
            font-size: 0.875rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .alert-success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .alert-danger { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }

        /* Mobile Off-Canvas Sidebar & Overlay */
        .shop-sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(6, 9, 19, 0.65);
            backdrop-filter: blur(2px);
            z-index: 1040;
            opacity: 0;
            transition: opacity 0.25s ease;
        }

        .shop-sidebar-overlay.active {
            display: block;
            opacity: 1;
        }

        .mobile-sidebar-toggle {
            display: none;
            background: none;
            border: none;
            color: var(--text-heading);
            padding: 0.35rem;
            border-radius: 6px;
            cursor: pointer;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .mobile-sidebar-toggle:hover {
            background: #f1f5f9;
        }

        .sidebar-close-btn {
            display: none;
            background: none;
            border: none;
            color: #94a3b8;
            font-size: 1.5rem;
            cursor: pointer;
            margin-left: auto;
            line-height: 1;
            padding: 0.2rem 0.45rem;
            border-radius: 4px;
        }

        .sidebar-close-btn:hover {
            color: #ffffff;
            background: rgba(255, 255, 255, 0.12);
        }

        /* Responsive Breakpoints */
        @media (max-width: 1250px) {
            .shop-topbar {
                padding: 0.65rem 1rem;
                gap: 0.5rem 0.75rem;
            }
            .shop-topbar-title {
                font-size: 1rem;
            }
            .shop-topbar-actions {
                gap: 0.4rem;
            }
            .shop-topbar-actions .topbar-action-text {
                font-size: 0.75rem;
            }
            .shop-topbar-actions .btn {
                padding: 0.32rem 0.58rem;
            }
            .topbar-branch-name {
                max-width: 95px;
            }
        }

        @media (max-width: 1080px) {
            body {
                position: relative;
                overflow-x: hidden;
            }

            .mobile-sidebar-toggle {
                display: inline-flex;
            }

            .sidebar-close-btn {
                display: block;
            }

            .shop-sidebar {
                position: fixed;
                top: 0;
                left: 0;
                bottom: 0;
                width: 280px;
                max-width: 85vw;
                height: 100vh;
                z-index: 1050;
                transform: translateX(-100%);
                transition: transform 0.28s cubic-bezier(0.4, 0, 0.2, 1);
                box-shadow: none;
            }

            .shop-sidebar.open {
                transform: translateX(0);
                box-shadow: 12px 0 35px -5px rgba(0, 0, 0, 0.5);
            }

            .shop-workspace {
                width: 100%;
                min-width: 0;
            }

            .shop-topbar {
                min-height: 58px;
                height: auto;
                padding: 0.65rem 1rem;
                gap: 0.5rem;
            }

            .shop-content {
                padding: 1.15rem 1rem;
            }

            .form-row {
                grid-template-columns: 1fr;
                gap: 0.75rem;
            }

            /* Responsive 2-column grids */
            .grid-2col, [style*="grid-template-columns: 1fr 1fr"], [style*="grid-template-columns: 1fr 380px"], [style*="grid-template-columns: 360px 1fr"] {
                grid-template-columns: 1fr !important;
            }

            .shop-subnav-tabs,
            .pos-subnav {
                -webkit-overflow-scrolling: touch;
                scrollbar-width: none;
            }

            .table-responsive {
                -webkit-overflow-scrolling: touch;
            }
        }

        @media (max-width: 640px) {
            [style*="grid-template-columns: 1.15fr 1fr"],
            [style*="grid-template-columns: 1.35fr 1fr"],
            [style*="grid-template-columns: 165px 1fr auto"] {
                grid-template-columns: 1fr !important;
            }

            .metrics-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 0.65rem;
            }

            table.data-table th,
            table.data-table td {
                padding: 0.55rem 0.65rem;
                font-size: 0.8rem;
            }
        }

        @media (max-width: 440px) {
            .metrics-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 860px) {
            .shop-topbar-actions .topbar-action-text {
                display: none;
            }
            .shop-topbar-actions .btn {
                padding: 0.35rem 0.6rem;
                font-size: 0.75rem;
            }
            .shop-topbar-title {
                font-size: 0.95rem;
            }
        }

        @media (max-width: 768px) {
            .shop-topbar {
                padding: 0.5rem 0.75rem;
                gap: 0.5rem;
            }

            .shop-topbar-title {
                font-size: 0.9rem;
            }

            .shop-plan-pill {
                display: none;
            }

            .card-header {
                flex-direction: column;
                align-items: stretch !important;
                gap: 0.75rem;
            }

            .card-header form {
                flex-direction: column;
                width: 100%;
            }

            .card-header form input,
            .card-header form select {
                max-width: 100% !important;
                width: 100% !important;
            }

            .modal-box {
                width: 95vw !important;
                max-width: 95vw !important;
                margin: 0.5rem auto !important;
                max-height: 92vh;
            }

            .modal-header, .modal-body, .modal-footer {
                padding: 0.85rem 1rem;
            }
        }

        @media (max-width: 480px) {
            .shop-topbar {
                padding: 0.55rem 0.65rem;
                gap: 0.45rem;
            }

            .shop-topbar-left {
                width: 100%;
            }

            .shop-topbar-actions {
                width: 100%;
                justify-content: flex-end;
                margin-left: 0;
                padding-top: 0.35rem;
                border-top: 1px dashed rgba(226, 232, 240, 0.7);
            }

            .shop-content {
                padding: 0.65rem;
            }

            .card {
                border-radius: 8px;
            }

            .table th, .table td {
                padding: 0.5rem 0.65rem;
                font-size: 0.8rem;
            }

            .btn {
                padding: 0.45rem 0.75rem;
                font-size: 0.8rem;
            }
        }

        @media print {
            @page {
                margin: 0;
            }
            .shop-sidebar,
            .shop-topbar,
            .shop-sidebar-overlay,
            .mobile-sidebar-toggle,
            .alert,
            .no-print {
                display: none !important;
            }
            body {
                background: #ffffff !important;
                color: #0f172a !important;
                min-height: auto !important;
            }
            .shop-workspace,
            .shop-content {
                width: 100% !important;
                max-width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
            }
        }
    </style>
</head>
<body>
    <!-- Mobile Off-Canvas Backdrop -->
    <div class="shop-sidebar-overlay" id="shopSidebarOverlay" onclick="closeShopSidebar()"></div>

    <!-- Sidebar -->
    <aside class="shop-sidebar">
        <div class="shop-brand">
            <div class="shop-brand-icon">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                    <rect x="5" y="2" width="14" height="20" rx="3" ry="3"></rect>
                    <line x1="12" y1="18" x2="12.01" y2="18"></line>
                </svg>
            </div>
            <div class="shop-brand-text">
                <span class="shop-brand-title">{{ auth()->user()->shop->name ?? 'Phone Shop' }}</span>
                <a href="{{ route('shop.outlets.index') }}" class="shop-brand-subtitle" style="display: inline-flex; align-items: center; gap: 0.35rem; color: #38bdf8; text-decoration: none;" title="Manage & Switch Shop Branches">
                    <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
                    <span>Branch: {{ session('active_outlet_name', auth()->user()->shop->mainOutlet->name ?? 'Main Branch') }}</span>
                    <span style="font-size: 0.65rem; opacity: 0.7;">&rarr;</span>
                </a>
            </div>
            <button type="button" class="sidebar-close-btn" onclick="closeShopSidebar()" aria-label="Close navigation">&times;</button>
        </div>

        <nav class="shop-nav">
            <!-- 1. Dashboard -->
            <a href="{{ route('shop.dashboard') }}" class="shop-nav-item {{ request()->routeIs('shop.dashboard*') ? 'active' : '' }}" title="Dashboard & Shop Performance Overview">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
                <span>Dashboard</span>
            </a>

            <!-- 2. POS Counter & Sales -->
            <a href="{{ route('shop.pos') }}" class="shop-nav-item {{ (request()->routeIs('shop.pos*') && request('custom_sale') != '1') || request()->routeIs('shop.sales*') || request()->routeIs('shop.quotations*') ? 'active' : '' }}" title="Point of Sale Counter & Sold Invoices">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 9h20"></path><rect x="2" y="4" width="20" height="16" rx="2"></rect><path d="M6 16h4"></path><path d="M14 16h4"></path></svg>
                <span>POS &amp; Sales</span>
                <span class="shop-nav-badge" style="background:#06b6d4; color:#fff;">Live</span>
            </a>

            <!-- 2b. Custom Sales -->
            <a href="{{ route('shop.pos', ['custom_sale' => 1]) }}"
               onclick="if (typeof openQuickSellModal === 'function') { event.preventDefault(); openQuickSellModal('custom', 0, 'Custom Sale / Quick Bill', 0, 9999); }"
               class="shop-nav-item {{ request()->routeIs('shop.pos*') && request('custom_sale') == '1' ? 'active' : '' }}"
               title="Quick Custom Sale / Non-Inventory Service Billing">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="16"></line><line x1="8" y1="12" x2="16" y2="12"></line></svg>
                <span>Custom Sales</span>
            </a>

            <!-- 3. Inventory & Stock -->
            <a href="{{ route('shop.phones') }}" class="shop-nav-item {{ request()->routeIs('shop.phones*') || request()->routeIs('shop.trade-ins*') || request()->routeIs('shop.labels*') || request()->routeIs('shop.products*') || request()->routeIs('shop.spare-parts*') || request()->routeIs('shop.inventory*') || request()->routeIs('shop.purchases*') || request()->routeIs('shop.suppliers*') ? 'active' : '' }}" title="Stock Management (Phones, Accessories & Spare Parts)">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="5" y="2" width="14" height="20" rx="2"></rect><line x1="12" y1="18" x2="12.01" y2="18"></line></svg>
                <span>Inventory &amp; Stock</span>
            </a>

            <!-- 4. Repairs & Service -->
            <a href="{{ route('shop.repairs') }}" class="shop-nav-item {{ request()->routeIs('shop.repairs*') || request()->routeIs('shop.warranties*') || request()->routeIs('shop.notifications*') ? 'active' : '' }}" title="Repair Jobs, Tickets & Warranties">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"></path></svg>
                <span>Repairs &amp; Service</span>
            </a>

            <!-- 5. Cash & Reports (Option 2: Cashbook, Expenses, and Financial Reports) -->
            <a href="{{ route('shop.cashbook') }}" class="shop-nav-item {{ request()->routeIs('shop.cashbook*') || request()->routeIs('shop.reports*') || request()->routeIs('shop.expenses*') ? 'active' : '' }}" title="Daily Cashbook Drawer & Financial Reports">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
                <span>Cash &amp; Reports</span>
            </a>

            @if(auth()->user()?->isOwnerOrAdmin())
            <div class="shop-nav-divider"></div>

            <!-- 6. Store Management (Admin: Outlets, Settings, Staff) -->
            <a href="{{ route('shop.outlets.index') }}" class="shop-nav-item {{ request()->routeIs('shop.outlets*') || request()->routeIs('shop.settings*') || request()->routeIs('shop.transfers*') || request()->routeIs('shop.subscription*') || request()->routeIs('shop.staff*') ? 'active' : '' }}" title="Store Administration, Branches, Staff & Settings">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"></circle><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path></svg>
                <span>Store Management</span>
            </a>
            @endif

            @if(auth()->user()->hasRole('Super Administrator') || auth()->user()->can('superadmin.view'))
            <a href="{{ route('superadmin.dashboard') }}" class="shop-nav-item" style="color: #a5b4fc; margin-top: 0.75rem; border: 1px dashed rgba(165,180,252,0.3);">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"></polygon></svg>
                <span>Switch to SaaS Super Admin</span>
            </a>
            @endif
        </nav>

        <div class="shop-user-footer">
            <a href="{{ route('shop.profile') }}" class="shop-user-meta {{ request()->routeIs('shop.profile*') ? 'active' : '' }}" title="View & Edit My Profile ({{ auth()->user()->name }})">
                <div class="shop-user-avatar">
                    {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                </div>
                <div class="shop-user-details">
                    <span class="shop-user-name" title="{{ auth()->user()->name }}">{{ auth()->user()->name }}</span>
                    <span class="shop-user-role">{{ auth()->user()->roles->first()->name ?? 'Staff' }}</span>
                </div>
            </a>
            <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                @csrf
                <button type="submit" class="shop-logout-btn" title="Sign out of Shop Panel">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                        <polyline points="16 17 21 12 16 7"></polyline>
                        <line x1="21" y1="12" x2="9" y2="12"></line>
                    </svg>
                    <span>Log out</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Workspace -->
    <div class="shop-workspace">
        <header class="shop-topbar">
            <div class="shop-topbar-left">
                <button type="button" class="mobile-sidebar-toggle" onclick="openShopSidebar()" aria-label="Toggle navigation menu">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="3" y1="12" x2="21" y2="12"></line>
                        <line x1="3" y1="6" x2="21" y2="6"></line>
                        <line x1="3" y1="18" x2="21" y2="18"></line>
                    </svg>
                </button>
                <div class="shop-topbar-title">
                    <span class="page-title-text">@yield('page-title', 'Overview')</span>
                    <span class="shop-plan-pill">
                        {{ auth()->user()->shop->activeSubscription->plan->name ?? 'Free Trial' }}
                    </span>
                    @if(auth()->user()->hasRole('Super Administrator') || auth()->user()->can('superadmin.view'))
                        <span class="badge" style="background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%); color: #ffffff; padding: 0.2rem 0.55rem; border-radius: 9999px; font-size: 0.7rem; font-weight: 700; display: inline-flex; align-items: center; gap: 0.3rem;">
                            Super Admin Mode
                        </span>
                    @endif
                </div>
            </div>

            <div class="shop-topbar-actions">
                <button type="button" id="offlineStatusPill" onclick="window.posOfflineSync && window.posOfflineSync.sync()" class="btn btn-sm btn-secondary" style="border-radius: 9999px; font-size: 0.76rem; font-weight: 700; display: inline-flex; align-items: center; gap: 0.35rem; padding: 0.35rem 0.75rem; cursor: pointer;" title="Network & Offline Sync Status">
                    <span id="offlineStatusDot" style="width: 7px; height: 7px; border-radius: 50%; background: #10b981; display: inline-block;"></span>
                    <span class="topbar-action-text" id="offlineStatusLabel">Online</span>
                </button>
                <button type="button" onclick="toggleAppTheme()" class="btn btn-sm btn-secondary theme-toggle-btn" style="border-radius: 9999px; font-size: 0.78rem; font-weight: 700; display: inline-flex; align-items: center; gap: 0.35rem; padding: 0.35rem 0.75rem; cursor: pointer;" title="Switch Light / Dark Mode" aria-label="Toggle color theme">
                    <span class="theme-icon-slot">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path></svg>
                    </span>
                    <span class="topbar-action-text theme-label-slot">Dark</span>
                </button>
                @if(($lowStockReminder['enabled'] ?? false) && ($lowStockReminder['total_count'] ?? 0) > 0)
                    <button type="button" onclick="openLowStockModal()" class="btn btn-sm" style="background: #fffbeb; color: #b45309; border: 1px solid #fcd34d; border-radius: 9999px; font-size: 0.78rem; font-weight: 700; display: inline-flex; align-items: center; gap: 0.35rem; padding: 0.35rem 0.75rem; cursor: pointer;" title="Low Stock Reminder (Threshold ≤ {{ $lowStockReminder['threshold'] }})">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path><path d="M13.73 21a2 2 0 0 1-3.46 0"></path></svg>
                        <span class="topbar-action-text">Low Stock ({{ $lowStockReminder['total_count'] }})</span>
                    </button>
                @endif
                @if(auth()->user()->hasRole('Super Administrator') || auth()->user()->can('superadmin.view'))
                    <a href="{{ route('superadmin.dashboard') }}" class="btn btn-sm" style="background: #1e1b4b; color: #c7d2fe; border: 1px solid #4f46e5; font-size: 0.78rem; display: inline-flex; align-items: center; gap: 0.35rem;" title="Return to Platform Super Admin">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
                        <span class="topbar-action-text">Super Admin</span>
                    </a>
                @endif
                <a href="{{ route('shop.outlets.index') }}" class="btn btn-sm btn-secondary" style="border-radius: 9999px; font-size: 0.78rem; display: inline-flex; align-items: center; gap: 0.35rem; padding: 0.35rem 0.75rem;" title="Manage Outlets & Switch Branch">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
                    <span class="topbar-action-text"><strong class="topbar-branch-name">{{ session('active_outlet_name', auth()->user()->shop->mainOutlet->name ?? 'Main') }}</strong></span>
                </a>
            </div>
        </header>

        <main class="shop-content">
            @if(session('success'))
                <div class="alert alert-success">
                    <span>{{ session('success') }}</span>
                    <button type="button" onclick="this.parentElement.style.display='none'" style="background:none;border:none;cursor:pointer;">&times;</button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">
                    <span>{{ session('error') }}</span>
                    <button type="button" onclick="this.parentElement.style.display='none'" style="background:none;border:none;cursor:pointer;">&times;</button>
                </div>
            @endif

            @yield('content')
        </main>
        @include('partials.developed-by-footer')
    </div>

    <!-- Global Quick Search & Live Repair Tracker Modal -->
    <div id="quickSearchModal" class="modal-backdrop" style="z-index: 1200;">
        <div class="modal-box search-modal-box" style="max-width: 680px; width: 95%; max-height: 88vh; display: flex; flex-direction: column; border-radius: 14px; overflow: hidden; background: #ffffff; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);">
            <!-- Header -->
            <div class="modal-header" style="background: #ffffff; border-bottom: 1px solid #e2e8f0; padding: 0.75rem 1.15rem; display: flex; align-items: center; justify-content: space-between;">
                <div style="display: flex; align-items: center; gap: 0.5rem;">
                    <div style="background: #eef2ff; color: #4f46e5; width: 32px; height: 32px; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                    </div>
                    <div>
                        <h3 style="margin: 0; font-size: 0.95rem; font-weight: 800; color: #0f172a;">Quick Search &amp; Live Tracking</h3>
                        <p style="margin: 0; font-size: 0.7rem; color: #64748b;">Instant lookup for repairs, phones (IMEI), sales invoices &amp; customers</p>
                    </div>
                </div>
                <button type="button" class="modal-close" onclick="closeModal('quickSearchModal')" style="width: 28px; height: 28px; border-radius: 6px; display: flex; align-items: center; justify-content: center; background: #f1f5f9; border: none; font-size: 1.1rem; color: #475569; cursor: pointer;">&times;</button>
            </div>

            <!-- Search Input Bar -->
            <div style="padding: 0.75rem 1.15rem 0.55rem; background: #f8fafc; border-bottom: 1px solid #e2e8f0;">
                <div style="position: relative;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#64748b" stroke-width="2.2" style="position: absolute; left: 0.85rem; top: 50%; transform: translateY(-50%); pointer-events: none;"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                    <input 
                        type="text" 
                        id="globalSearchInput" 
                        class="form-control" 
                        placeholder="Search Job #, IMEI, Phone, Customer name, Invoice #..." 
                        autocomplete="off"
                        style="padding-left: 2.35rem; padding-right: 2.25rem; height: 38px; font-size: 0.85rem; border-radius: 8px; border: 1.5px solid #cbd5e1; box-shadow: 0 1px 2px rgba(0,0,0,0.03);"
                    >
                    <button 
                        type="button" 
                        id="globalSearchClearBtn" 
                        onclick="clearGlobalSearch()" 
                        style="display: none; position: absolute; right: 0.65rem; top: 50%; transform: translateY(-50%); background: none; border: none; font-size: 1.1rem; color: #94a3b8; cursor: pointer; padding: 0.2rem;"
                    >&times;</button>
                </div>
                
                <!-- Filter Pills -->
                <div id="searchFilterPillsRow" style="display: flex; gap: 0.35rem; margin-top: 0.5rem; overflow-x: auto; padding-bottom: 0.2rem;">
                    <button type="button" class="search-filter-pill active" onclick="setSearchFilter('all', this)">All</button>
                    <button type="button" class="search-filter-pill" onclick="setSearchFilter('repairs', this)">Repairs (<span id="countRepairs">0</span>)</button>
                    <button type="button" class="search-filter-pill" onclick="setSearchFilter('phones', this)">Phones &amp; IMEI (<span id="countPhones">0</span>)</button>
                    <button type="button" class="search-filter-pill" onclick="setSearchFilter('sales', this)">Invoices (<span id="countSales">0</span>)</button>
                    <button type="button" class="search-filter-pill" onclick="setSearchFilter('customers', this)">Customers (<span id="countCustomers">0</span>)</button>
                </div>
            </div>

            <!-- Body Area: Scrollable -->
            <div style="flex: 1; overflow-y: auto; padding: 1rem 1.15rem; min-height: 240px; max-height: 55vh;">
                <!-- Live Repair Tracking Card View (Shown when tracking is active) -->
                <div id="quickTrackLiveCard" style="display: none; margin-bottom: 1rem;">
                    <div style="background: #ffffff; border: 1.5px solid #818cf8; border-radius: 10px; padding: 1rem; box-shadow: 0 4px 12px -2px rgba(79, 70, 229, 0.12);">
                        <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 0.5rem; flex-wrap: wrap;">
                            <div>
                                <div style="display: flex; align-items: center; gap: 0.4rem;">
                                    <span class="badge" id="trackCardJobNo" style="background: #4f46e5; color: #ffffff; font-weight: 700; font-size: 0.75rem; padding: 0.2rem 0.5rem;">REP-0000</span>
                                    <h4 id="trackCardDevice" style="margin: 0; font-size: 0.95rem; font-weight: 800; color: #0f172a;">Apple iPhone</h4>
                                </div>
                                <div style="font-size: 0.72rem; color: #64748b; margin-top: 0.25rem;">
                                    Customer: <strong id="trackCardCustomer" style="color: #334155;">-</strong> &bull; Phone: <span id="trackCardPhone">-</span> &bull; IMEI: <span id="trackCardImei" style="font-family: monospace;">-</span>
                                </div>
                            </div>
                            <div style="text-align: right;">
                                <span id="trackCardStatusBadge" class="badge" style="background: #e0e7ff; color: #4338ca; font-size: 0.75rem; font-weight: 700; padding: 0.25rem 0.6rem;">Status</span>
                                <div style="font-size: 0.68rem; color: #94a3b8; margin-top: 0.2rem;" id="trackCardDate">Received Oct 28</div>
                            </div>
                        </div>

                        <!-- Progress Bar -->
                        <div style="margin: 0.85rem 0 0.5rem;">
                            <div style="display: flex; justify-content: space-between; font-size: 0.72rem; font-weight: 700; color: #475569; margin-bottom: 0.3rem;">
                                <span>Repair Progress</span>
                                <span id="trackCardPercent">0%</span>
                            </div>
                            <div style="background: #e2e8f0; border-radius: 9999px; height: 7px; overflow: hidden;">
                                <div id="trackCardProgressBar" style="background: linear-gradient(90deg, #4f46e5, #06b6d4); height: 100%; width: 0%; transition: width 0.4s ease;"></div>
                            </div>
                        </div>

                        <!-- Info Grid -->
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.65rem; background: #f8fafc; border-radius: 8px; padding: 0.65rem 0.85rem; margin-top: 0.75rem; font-size: 0.78rem;">
                            <div>
                                <span style="color: #64748b; font-size: 0.7rem; display: block;">Reported Issue:</span>
                                <strong id="trackCardFault" style="color: #1e293b;">-</strong>
                            </div>
                            <div>
                                <span style="color: #64748b; font-size: 0.7rem; display: block;">Technician Notes:</span>
                                <span id="trackCardNotes" style="color: #475569;">-</span>
                            </div>
                            <div>
                                <span style="color: #64748b; font-size: 0.7rem; display: block;">Estimated Cost:</span>
                                <strong id="trackCardCost" style="color: #0f172a; font-family: monospace;">LKR 0.00</strong>
                            </div>
                            <div>
                                <span style="color: #64748b; font-size: 0.7rem; display: block;">Balance Due:</span>
                                <strong id="trackCardBalance" style="color: #b91c1c; font-family: monospace;">LKR 0.00</strong>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 0.85rem; gap: 0.5rem; flex-wrap: wrap;">
                            <button type="button" onclick="hideQuickTrackCard()" class="btn btn-sm btn-secondary" style="font-size: 0.72rem; padding: 0.25rem 0.6rem; height: 28px;">&larr; Back to Results</button>
                            <div style="display: flex; gap: 0.4rem;">
                                <a id="trackCardShopLink" href="#" class="btn btn-sm btn-secondary" style="font-size: 0.72rem; padding: 0.25rem 0.65rem; height: 28px;">View in Pipeline</a>
                                <a id="trackCardPublicLink" href="#" target="_blank" class="btn btn-sm btn-primary" style="font-size: 0.72rem; padding: 0.25rem 0.65rem; height: 28px;">Customer Tracking Link &rarr;</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Loading Spinner -->
                <div id="quickSearchLoading" style="display: none; text-align: center; padding: 2rem 0; color: #64748b; font-size: 0.8125rem;">
                    <div style="display: inline-block; width: 22px; height: 22px; border: 2.5px solid #e2e8f0; border-top-color: #4f46e5; border-radius: 50%; animation: modalSpin 0.8s linear infinite;"></div>
                    <div style="margin-top: 0.5rem;">Searching shop records...</div>
                </div>

                <!-- Empty / Initial Helper View -->
                <div id="quickSearchEmptyState">
                    <!-- Dedicated Quick Repair Tracking Box -->
                    <div style="background: linear-gradient(135deg, #f8fafc 0%, #eef2ff 100%); border: 1px solid #c7d2fe; border-radius: 10px; padding: 0.85rem 1rem; margin-bottom: 0.85rem;">
                        <div style="display: flex; align-items: center; gap: 0.4rem; margin-bottom: 0.4rem;">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#4f46e5" stroke-width="2.5"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon></svg>
                            <strong style="color: #312e81; font-size: 0.8125rem;">Instant Customer Repair Tracking</strong>
                        </div>
                        <p style="margin: 0 0 0.6rem 0; font-size: 0.72rem; color: #475569;">
                            Enter a Job # (e.g. REP-...), customer phone, or device IMEI to track repair status live:
                        </p>
                        <div style="display: flex; gap: 0.4rem;">
                            <input type="text" id="quickDirectTrackInp" class="form-control" placeholder="Job #, IMEI, Phone, or NIC..." style="height: 32px; font-size: 0.78rem; border-radius: 6px;" onkeydown="if(event.key==='Enter') executeDirectTrack();">
                            <button type="button" onclick="executeDirectTrack()" class="btn btn-primary btn-sm" style="height: 32px; font-size: 0.75rem; font-weight: 650; padding: 0.25rem 0.85rem; border-radius: 6px; white-space: nowrap;">Track Status</button>
                        </div>
                        <div id="directTrackError" style="display: none; color: #dc2626; font-size: 0.72rem; margin-top: 0.35rem; font-weight: 600;"></div>
                    </div>

                    <!-- Fast Navigation Shortcuts -->
                    <div style="font-size: 0.7rem; font-weight: 750; text-transform: uppercase; color: #64748b; letter-spacing: 0.04em; margin-bottom: 0.5rem;">
                        Quick Navigation Shortcuts
                    </div>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(135px, 1fr)); gap: 0.45rem;">
                        <a href="{{ route('shop.pos') }}" class="btn btn-secondary btn-sm" style="justify-content: flex-start; font-size: 0.75rem; padding: 0.45rem 0.65rem; border-radius: 8px; display: inline-flex; align-items: center; gap: 0.4rem;">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
                            <span>Launch POS Counter</span>
                        </a>
                        <a href="{{ route('shop.repairs') }}" class="btn btn-secondary btn-sm" style="justify-content: flex-start; font-size: 0.75rem; padding: 0.45rem 0.65rem; border-radius: 8px; display: inline-flex; align-items: center; gap: 0.4rem;">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"></path></svg>
                            <span>Repair Pipeline</span>
                        </a>
                        <a href="{{ route('shop.phones') }}" class="btn btn-secondary btn-sm" style="justify-content: flex-start; font-size: 0.75rem; padding: 0.45rem 0.65rem; border-radius: 8px; display: inline-flex; align-items: center; gap: 0.4rem;">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="5" y="2" width="14" height="20" rx="2"></rect><line x1="12" y1="18" x2="12.01" y2="18"></line></svg>
                            <span>Phones Stock (IMEI)</span>
                        </a>
                        <a href="{{ route('shop.sales') }}" class="btn btn-secondary btn-sm" style="justify-content: flex-start; font-size: 0.75rem; padding: 0.45rem 0.65rem; border-radius: 8px; display: inline-flex; align-items: center; gap: 0.4rem;">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line></svg>
                            <span>Sales Invoices</span>
                        </a>
                        <a href="{{ route('shop.cashbook') }}" class="btn btn-secondary btn-sm" style="justify-content: flex-start; font-size: 0.75rem; padding: 0.45rem 0.65rem; border-radius: 8px; display: inline-flex; align-items: center; gap: 0.4rem;">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="2" y="6" width="20" height="12" rx="2"></rect><circle cx="12" cy="12" r="2"></circle><path d="M6 12h.01M18 12h.01"></path></svg>
                            <span>Daily Cashbook</span>
                        </a>
                    </div>
                </div>

                <!-- Dynamic Search Results -->
                <div id="quickSearchResultsList" style="display: none;">
                    <!-- Category: Repairs -->
                    <div id="secRepairs" style="display: none;">
                        <div class="search-category-header">
                            <span style="display: inline-flex; align-items: center; gap: 0.35rem;">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"></path></svg>
                                <span>Repair Tickets</span>
                            </span>
                            <a href="{{ route('shop.repairs') }}" style="font-size: 0.68rem; color: #4f46e5; text-decoration: none;">View All &rarr;</a>
                        </div>
                        <div id="listRepairs"></div>
                    </div>

                    <!-- Category: Phones -->
                    <div id="secPhones" style="display: none;">
                        <div class="search-category-header">
                            <span style="display: inline-flex; align-items: center; gap: 0.35rem;">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="5" y="2" width="14" height="20" rx="2"></rect><line x1="12" y1="18" x2="12.01" y2="18"></line></svg>
                                <span>Phone Devices &amp; IMEI</span>
                            </span>
                            <a href="{{ route('shop.phones') }}" style="font-size: 0.68rem; color: #4f46e5; text-decoration: none;">View All &rarr;</a>
                        </div>
                        <div id="listPhones"></div>
                    </div>

                    <!-- Category: Sales Invoices -->
                    <div id="secSales" style="display: none;">
                        <div class="search-category-header">
                            <span style="display: inline-flex; align-items: center; gap: 0.35rem;">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line></svg>
                                <span>Sales Invoices</span>
                            </span>
                            <a href="{{ route('shop.sales') }}" style="font-size: 0.68rem; color: #4f46e5; text-decoration: none;">View All &rarr;</a>
                        </div>
                        <div id="listSales"></div>
                    </div>

                    <!-- Category: Customers -->
                    <div id="secCustomers" style="display: none;">
                        <div class="search-category-header">
                            <span style="display: inline-flex; align-items: center; gap: 0.35rem;">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                                <span>Customers</span>
                            </span>
                            <a href="{{ route('shop.customers') }}" style="font-size: 0.68rem; color: #4f46e5; text-decoration: none;">View All &rarr;</a>
                        </div>
                        <div id="listCustomers"></div>
                    </div>

                    <!-- No Results State -->
                    <div id="searchNoResults" style="display: none; text-align: center; padding: 2rem 1rem; color: #94a3b8; font-size: 0.8125rem;">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="margin-bottom: 0.4rem; color: #cbd5e1;"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                        <div style="font-weight: 700; color: #64748b;">No matching results found</div>
                        <div style="font-size: 0.72rem; margin-top: 0.2rem;">Try searching by a different IMEI, customer phone number, or job number.</div>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <div class="modal-footer" style="padding: 0.6rem 1.15rem; background: #f8fafc; border-top: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center; font-size: 0.72rem; color: #64748b;">
                <div style="display: flex; align-items: center; gap: 0.35rem;">
                    <span class="badge" style="background: #e2e8f0; color: #475569; font-size: 0.65rem; padding: 0.1rem 0.35rem; font-family: monospace;">ESC</span>
                    <span>to close</span>
                </div>
                <a href="{{ route('public.repair-track') }}" target="_blank" style="color: #4f46e5; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 0.25rem;">
                    <span>Public Tracking Portal</span>
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path><polyline points="15 3 21 3 21 9"></polyline><line x1="10" y1="14" x2="21" y2="3"></line></svg>
                </a>
            </div>
        </div>
    </div>

    <!-- Modal helper & Mobile Navigation script -->
    <script>
        function openShopSidebar() {
            var sidebar = document.querySelector('.shop-sidebar');
            var overlay = document.getElementById('shopSidebarOverlay');
            if (sidebar) sidebar.classList.add('open');
            if (overlay) overlay.classList.add('active');
            document.body.style.overflow = 'hidden';
        }
        function closeShopSidebar() {
            var sidebar = document.querySelector('.shop-sidebar');
            var overlay = document.getElementById('shopSidebarOverlay');
            if (sidebar) sidebar.classList.remove('open');
            if (overlay) overlay.classList.remove('active');
            document.body.style.overflow = '';
        }
        function openModal(id) {
            const el = document.getElementById(id);
            if (el) el.classList.add('open');
        }
        function closeModal(id) {
            const el = document.getElementById(id);
            if (el) el.classList.remove('open');
        }
        window.addEventListener('click', function(e) {
            if (e.target.classList.contains('modal-backdrop')) {
                e.target.classList.remove('open');
            }
        });
        document.addEventListener('DOMContentLoaded', function() {
            var navLinks = document.querySelectorAll('.shop-nav-item');
            navLinks.forEach(function(link) {
                link.addEventListener('click', function() {
                    if (window.innerWidth <= 1080) {
                        closeShopSidebar();
                    }
                });
            });
        });

        // Global Quick Search & Live Tracking Engine
        let searchTimeout = null;
        let activeSearchFilter = 'all';

        function openGlobalSearchModal() {
            openModal('quickSearchModal');
            setTimeout(function() {
                const inp = document.getElementById('globalSearchInput');
                if (inp) {
                    inp.focus();
                    inp.select();
                }
            }, 120);
        }

        window.addEventListener('keydown', function(e) {
            // ESC key to close modal
            if (e.key === 'Escape') {
                closeModal('quickSearchModal');
            }
            // Ctrl + K or Cmd + K shortcut to open search
            if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
                e.preventDefault();
                openGlobalSearchModal();
            }
        });

        const globalSearchInp = document.getElementById('globalSearchInput');
        const clearBtn = document.getElementById('globalSearchClearBtn');

        if (globalSearchInp) {
            globalSearchInp.addEventListener('input', function() {
                const query = this.value.trim();
                
                if (clearBtn) clearBtn.style.display = query.length > 0 ? 'block' : 'none';

                if (query.length < 2) {
                    document.getElementById('quickSearchEmptyState').style.display = 'block';
                    document.getElementById('quickSearchResultsList').style.display = 'none';
                    document.getElementById('quickSearchLoading').style.display = 'none';
                    resetCounts();
                    return;
                }

                clearTimeout(searchTimeout);
                document.getElementById('quickSearchEmptyState').style.display = 'none';
                document.getElementById('quickTrackLiveCard').style.display = 'none';
                document.getElementById('quickSearchLoading').style.display = 'block';
                document.getElementById('quickSearchResultsList').style.display = 'none';

                searchTimeout = setTimeout(function() {
                    performGlobalSearch(query);
                }, 240);
            });
        }

        function clearGlobalSearch() {
            if (globalSearchInp) {
                globalSearchInp.value = '';
                globalSearchInp.focus();
            }
            if (clearBtn) clearBtn.style.display = 'none';
            document.getElementById('quickSearchEmptyState').style.display = 'block';
            document.getElementById('quickSearchResultsList').style.display = 'none';
            document.getElementById('quickTrackLiveCard').style.display = 'none';
            document.getElementById('quickSearchLoading').style.display = 'none';
            resetCounts();
        }

        function resetCounts() {
            document.getElementById('countRepairs').innerText = '0';
            document.getElementById('countPhones').innerText = '0';
            document.getElementById('countSales').innerText = '0';
            document.getElementById('countCustomers').innerText = '0';
        }

        function performGlobalSearch(query) {
            fetch("{{ route('shop.quick-search') }}?q=" + encodeURIComponent(query), {
                headers: { 'Accept': 'application/json' }
            })
            .then(res => res.json())
            .then(res => {
                document.getElementById('quickSearchLoading').style.display = 'none';
                document.getElementById('quickSearchResultsList').style.display = 'block';

                if (!res.success || res.total_count === 0) {
                    document.getElementById('searchNoResults').style.display = 'block';
                    document.getElementById('secRepairs').style.display = 'none';
                    document.getElementById('secPhones').style.display = 'none';
                    document.getElementById('secSales').style.display = 'none';
                    document.getElementById('secCustomers').style.display = 'none';
                    resetCounts();
                    return;
                }

                document.getElementById('searchNoResults').style.display = 'none';

                // Update Badges
                const repCount = res.data.repairs ? res.data.repairs.length : 0;
                const phoCount = res.data.phones ? res.data.phones.length : 0;
                const salCount = res.data.sales ? res.data.sales.length : 0;
                const cusCount = res.data.customers ? res.data.customers.length : 0;

                document.getElementById('countRepairs').innerText = repCount;
                document.getElementById('countPhones').innerText = phoCount;
                document.getElementById('countSales').innerText = salCount;
                document.getElementById('countCustomers').innerText = cusCount;

                // Render Repairs
                const listRepairs = document.getElementById('listRepairs');
                listRepairs.innerHTML = '';
                if (repCount > 0) {
                    res.data.repairs.forEach(job => {
                        listRepairs.innerHTML += `
                            <div class="quick-search-result-item">
                                <div style="display: flex; align-items: center; gap: 0.65rem;">
                                    <span class="badge" style="background: #4f46e5; color: #ffffff; font-weight: 700; font-size: 0.72rem; padding: 0.2rem 0.45rem;">${job.job_number}</span>
                                    <div>
                                        <div style="font-weight: 750; font-size: 0.825rem; color: #0f172a;">${job.device}</div>
                                        <div style="font-size: 0.7rem; color: #64748b;">Customer: <strong>${job.customer_name}</strong> &bull; ${job.customer_phone}</div>
                                    </div>
                                </div>
                                <div class="item-action" style="display: flex; align-items: center; gap: 0.35rem;">
                                    <span class="badge" style="background: #eef2ff; color: #4338ca; font-size: 0.68rem; font-weight: 650;">${job.status_label}</span>
                                    <button type="button" onclick="executeTrackJob('${job.job_number}')" class="btn btn-sm btn-primary" style="font-size: 0.68rem; padding: 0.2rem 0.5rem; height: 26px;">Track Status</button>
                                    <a href="${job.url}" class="btn btn-sm btn-secondary" style="font-size: 0.68rem; padding: 0.2rem 0.5rem; height: 26px;">Open &rarr;</a>
                                </div>
                            </div>
                        `;
                    });
                }

                // Render Phones
                const listPhones = document.getElementById('listPhones');
                listPhones.innerHTML = '';
                if (phoCount > 0) {
                    res.data.phones.forEach(phone => {
                        const statusBadge = phone.status === 'in_stock' 
                            ? `<span class="badge badge-success" style="font-size: 0.68rem;">In Stock</span>`
                            : `<span class="badge badge-secondary" style="font-size: 0.68rem;">${phone.status}</span>`;

                        listPhones.innerHTML += `
                            <a href="${phone.url}" class="quick-search-result-item">
                                <div style="display: flex; align-items: center; gap: 0.65rem;">
                                    <div style="background: #f1f5f9; color: #475569; width: 32px; height: 32px; border-radius: 6px; display: flex; align-items: center; justify-content: center;">
                                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="5" y="2" width="14" height="20" rx="2"></rect><line x1="12" y1="18" x2="12.01" y2="18"></line></svg>
                                    </div>
                                    <div>
                                        <div style="font-weight: 750; font-size: 0.825rem; color: #0f172a;">${phone.title} <span style="font-weight: 500; font-size: 0.72rem; color: #64748b;">${phone.specs}</span></div>
                                        <div style="font-size: 0.7rem; color: #64748b; font-family: monospace;">IMEI 1: <strong>${phone.imei_1 || 'N/A'}</strong> ${phone.imei_2 ? ' &bull; IMEI 2: ' + phone.imei_2 : ''}</div>
                                    </div>
                                </div>
                                <div class="item-action" style="display: flex; align-items: center; gap: 0.45rem;">
                                    <strong style="font-size: 0.825rem; color: #166534; font-family: monospace;">LKR ${phone.selling_price}</strong>
                                    ${statusBadge}
                                    <span style="font-size: 0.75rem; color: #64748b;">&rarr;</span>
                                </div>
                            </a>
                        `;
                    });
                }

                // Render Sales
                const listSales = document.getElementById('listSales');
                listSales.innerHTML = '';
                if (salCount > 0) {
                    res.data.sales.forEach(sale => {
                        listSales.innerHTML += `
                            <a href="${sale.url}" class="quick-search-result-item">
                                <div style="display: flex; align-items: center; gap: 0.65rem;">
                                    <span class="badge" style="background: #f8fafc; border: 1px solid #cbd5e1; color: #334155; font-weight: 700; font-size: 0.72rem; padding: 0.2rem 0.45rem; font-family: monospace;">${sale.invoice_number}</span>
                                    <div>
                                        <div style="font-weight: 750; font-size: 0.825rem; color: #0f172a;">${sale.customer_name}</div>
                                        <div style="font-size: 0.7rem; color: #64748b;">${sale.date} &bull; ${sale.payment_method}</div>
                                    </div>
                                </div>
                                <div class="item-action" style="display: flex; align-items: center; gap: 0.45rem;">
                                    <strong style="font-size: 0.825rem; color: #0f172a; font-family: monospace;">LKR ${sale.total_amount}</strong>
                                    <span style="font-size: 0.75rem; color: #64748b;">&rarr;</span>
                                </div>
                            </a>
                        `;
                    });
                }

                // Render Customers
                const listCustomers = document.getElementById('listCustomers');
                listCustomers.innerHTML = '';
                if (cusCount > 0) {
                    res.data.customers.forEach(cust => {
                        listCustomers.innerHTML += `
                            <a href="${cust.url}" class="quick-search-result-item">
                                <div style="display: flex; align-items: center; gap: 0.65rem;">
                                    <div style="background: #eef2ff; color: #4f46e5; width: 32px; height: 32px; border-radius: 6px; display: flex; align-items: center; justify-content: center;">
                                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                                    </div>
                                    <div>
                                        <div style="font-weight: 750; font-size: 0.825rem; color: #0f172a;">${cust.name}</div>
                                        <div style="font-size: 0.7rem; color: #64748b;">Phone: <strong>${cust.phone || 'N/A'}</strong> ${cust.nic ? '&bull; NIC: ' + cust.nic : ''}</div>
                                    </div>
                                </div>
                                <div class="item-action" style="display: flex; align-items: center; gap: 0.45rem;">
                                    <span style="font-size: 0.72rem; color: #64748b;">Credit: <strong>LKR ${cust.balance}</strong></span>
                                    <span style="font-size: 0.75rem; color: #64748b;">&rarr;</span>
                                </div>
                            </a>
                        `;
                    });
                }

                applyCurrentCategoryFilter();
            })
            .catch(err => {
                console.error(err);
                document.getElementById('quickSearchLoading').style.display = 'none';
            });
        }

        function setSearchFilter(filter, el) {
            activeSearchFilter = filter;
            document.querySelectorAll('.search-filter-pill').forEach(btn => btn.classList.remove('active'));
            if (el) el.classList.add('active');
            applyCurrentCategoryFilter();
        }

        function applyCurrentCategoryFilter() {
            const secRep = document.getElementById('secRepairs');
            const secPho = document.getElementById('secPhones');
            const secSal = document.getElementById('secSales');
            const secCus = document.getElementById('secCustomers');

            const hasRep = parseInt(document.getElementById('countRepairs').innerText || 0) > 0;
            const hasPho = parseInt(document.getElementById('countPhones').innerText || 0) > 0;
            const hasSal = parseInt(document.getElementById('countSales').innerText || 0) > 0;
            const hasCus = parseInt(document.getElementById('countCustomers').innerText || 0) > 0;

            secRep.style.display = (activeSearchFilter === 'all' || activeSearchFilter === 'repairs') && hasRep ? 'block' : 'none';
            secPho.style.display = (activeSearchFilter === 'all' || activeSearchFilter === 'phones') && hasPho ? 'block' : 'none';
            secSal.style.display = (activeSearchFilter === 'all' || activeSearchFilter === 'sales') && hasSal ? 'block' : 'none';
            secCus.style.display = (activeSearchFilter === 'all' || activeSearchFilter === 'customers') && hasCus ? 'block' : 'none';
        }

        function executeDirectTrack() {
            const inp = document.getElementById('quickDirectTrackInp');
            const val = inp ? inp.value.trim() : '';
            const errDiv = document.getElementById('directTrackError');
            if (errDiv) errDiv.style.display = 'none';

            if (!val) {
                if (errDiv) {
                    errDiv.innerText = 'Please enter a Job #, IMEI, phone or customer NIC.';
                    errDiv.style.display = 'block';
                }
                return;
            }
            executeTrackJob(val);
        }

        function executeTrackJob(trackingId) {
            const errDiv = document.getElementById('directTrackError');
            if (errDiv) errDiv.style.display = 'none';

            fetch("{{ route('shop.quick-search.track') }}?tracking_id=" + encodeURIComponent(trackingId), {
                headers: { 'Accept': 'application/json' }
            })
            .then(res => res.json())
            .then(res => {
                if (!res.found) {
                    if (errDiv) {
                        errDiv.innerText = res.message || 'No repair ticket found.';
                        errDiv.style.display = 'block';
                    } else {
                        alert(res.message);
                    }
                    return;
                }

                const job = res.job;
                document.getElementById('trackCardJobNo').innerText = job.job_number;
                document.getElementById('trackCardDevice').innerText = job.device;
                document.getElementById('trackCardCustomer').innerText = job.customer_name;
                document.getElementById('trackCardPhone').innerText = job.customer_phone;
                document.getElementById('trackCardImei').innerText = job.imei;
                
                const badge = document.getElementById('trackCardStatusBadge');
                badge.innerText = job.status_label;
                badge.style.background = job.status_color + '22';
                badge.style.color = job.status_color;

                document.getElementById('trackCardDate').innerText = 'Received: ' + job.received_date;
                document.getElementById('trackCardPercent').innerText = job.progress_percent + '% (' + job.status_label + ')';
                document.getElementById('trackCardProgressBar').style.width = job.progress_percent + '%';
                document.getElementById('trackCardProgressBar').style.background = job.status_color;

                document.getElementById('trackCardFault').innerText = job.fault_description;
                document.getElementById('trackCardNotes').innerText = job.technician_notes;
                document.getElementById('trackCardCost').innerText = 'LKR ' + job.estimated_cost;
                document.getElementById('trackCardBalance').innerText = 'LKR ' + job.balance_due;

                document.getElementById('trackCardShopLink').href = job.shop_url;
                document.getElementById('trackCardPublicLink').href = job.public_url;

                document.getElementById('quickTrackLiveCard').style.display = 'block';
                document.getElementById('quickSearchEmptyState').style.display = 'none';
                document.getElementById('quickSearchResultsList').style.display = 'none';
            })
            .catch(err => {
                console.error(err);
                if (errDiv) {
                    errDiv.innerText = 'Unable to track repair ticket. Please try again.';
                    errDiv.style.display = 'block';
                }
            });
        }

        function hideQuickTrackCard() {
            document.getElementById('quickTrackLiveCard').style.display = 'none';
            if (globalSearchInp && globalSearchInp.value.trim().length >= 2) {
                document.getElementById('quickSearchResultsList').style.display = 'block';
            } else {
                document.getElementById('quickSearchEmptyState').style.display = 'block';
            }
        }

        function openLowStockModal() {
            const modal = document.getElementById('lowStockReminderModal');
            if (modal) {
                modal.classList.add('open');
                modal.style.display = 'flex';
            }
        }

        function closeLowStockModal() {
            const modal = document.getElementById('lowStockReminderModal');
            if (modal) {
                modal.classList.remove('open');
                modal.style.display = 'none';
            }
        }

        function syncThemeToggleUi() {
            const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
            const sunSvg = '<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="5"></circle><line x1="12" y1="1" x2="12" y2="3"></line><line x1="12" y1="21" x2="12" y2="23"></line><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line><line x1="1" y1="12" x2="3" y2="12"></line><line x1="21" y1="12" x2="23" y2="12"></line><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line></svg>';
            const moonSvg = '<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path></svg>';
            document.querySelectorAll('.theme-icon-slot').forEach(el => { el.innerHTML = isDark ? sunSvg : moonSvg; });
            document.querySelectorAll('.theme-label-slot').forEach(el => { el.textContent = isDark ? 'Light' : 'Dark'; });
        }

        function toggleAppTheme() {
            const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
            if (isDark) {
                document.documentElement.removeAttribute('data-theme');
                localStorage.setItem('pos_theme', 'light');
            } else {
                document.documentElement.setAttribute('data-theme', 'dark');
                localStorage.setItem('pos_theme', 'dark');
            }
            syncThemeToggleUi();
        }

        document.addEventListener('DOMContentLoaded', syncThemeToggleUi);

        // =========================================================================
        // PWA Service Worker & Offline POS Sales Queue / Auto-Sync
        // =========================================================================
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', function() {
                navigator.serviceWorker.register('/sw.js').catch(function(err) {
                    console.warn('ServiceWorker registration skipped:', err);
                });
            });
        }

        window.posOfflineSync = (function() {
            const QUEUE_KEY = 'pos_offline_sales_queue';
            const CHECKOUT_URL = "{{ route('shop.pos.checkout') }}";
            let isSyncing = false;

            function getQueue() {
                try {
                    const raw = localStorage.getItem(QUEUE_KEY);
                    const parsed = raw ? JSON.parse(raw) : [];
                    return Array.isArray(parsed) ? parsed : [];
                } catch (e) {
                    return [];
                }
            }

            function saveQueue(queue) {
                localStorage.setItem(QUEUE_KEY, JSON.stringify(queue));
                updateStatusUi();
            }

            function enqueue(saleEntry) {
                const queue = getQueue();
                queue.push(saleEntry);
                saveQueue(queue);
                return queue.length;
            }

            function updateStatusUi() {
                const pill = document.getElementById('offlineStatusPill');
                const dot = document.getElementById('offlineStatusDot');
                const label = document.getElementById('offlineStatusLabel');
                if (!pill || !dot || !label) return;

                const queue = getQueue();
                const online = navigator.onLine;

                if (!online) {
                    pill.style.background = '#fef2f2';
                    pill.style.color = '#b91c1c';
                    pill.style.borderColor = '#fecaca';
                    dot.style.background = '#ef4444';
                    label.textContent = queue.length > 0 ? `Offline (${queue.length} queued)` : 'Offline Mode';
                } else if (queue.length > 0) {
                    pill.style.background = '#fffbeb';
                    pill.style.color = '#b45309';
                    pill.style.borderColor = '#fcd34d';
                    dot.style.background = '#f59e0b';
                    label.textContent = isSyncing ? `Syncing (${queue.length})...` : `Sync (${queue.length})`;
                } else {
                    pill.style.background = '';
                    pill.style.color = '';
                    pill.style.borderColor = '';
                    dot.style.background = '#10b981';
                    label.textContent = 'Online';
                }
            }

            async function sync() {
                if (isSyncing || !navigator.onLine) {
                    updateStatusUi();
                    return;
                }

                const queue = getQueue();
                if (queue.length === 0) {
                    updateStatusUi();
                    return;
                }

                isSyncing = true;
                updateStatusUi();

                const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                const remaining = [];
                const conflicts = [];
                let syncedCount = 0;

                for (let i = 0; i < queue.length; i++) {
                    const item = queue[i];
                    try {
                        const fd = new FormData();
                        Object.entries(item.fields || {}).forEach(([k, v]) => {
                            if (v !== null && v !== undefined) {
                                fd.append(k, v);
                            }
                        });

                        const res = await fetch(CHECKOUT_URL, {
                            method: 'POST',
                            headers: {
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': csrf
                            },
                            body: fd
                        });

                        if (res.ok) {
                            syncedCount++;
                        } else if (res.status >= 500) {
                            remaining.push(item);
                        } else {
                            let reason = 'Validation or stock conflict';
                            try {
                                const errData = await res.json();
                                if (errData && errData.message) reason = errData.message;
                            } catch (e) {}
                            conflicts.push({ invoice: item.offline_invoice || ('#' + (i + 1)), reason: reason });
                        }
                    } catch (err) {
                        remaining.push(item);
                    }
                }

                isSyncing = false;
                saveQueue(remaining);

                const main = document.querySelector('.shop-content');
                if (syncedCount > 0 && main) {
                    const notice = document.createElement('div');
                    notice.className = 'alert alert-success';
                    notice.innerHTML = `<span><strong>${syncedCount}</strong> offline sale(s) synced to the server!</span><button type="button" onclick="this.parentElement.remove()" style="background:none;border:none;cursor:pointer;">&times;</button>`;
                    main.prepend(notice);
                }

                if (conflicts.length > 0 && main) {
                    const warn = document.createElement('div');
                    warn.className = 'alert alert-danger';
                    const details = conflicts.map(c => `<li><strong>${c.invoice}</strong>: ${c.reason}</li>`).join('');
                    warn.innerHTML = `<div><strong>${conflicts.length} offline sale(s) could not be synced (conflict):</strong><ul style="margin:0.35rem 0 0 1.1rem;">${details}</ul></div><button type="button" onclick="this.parentElement.remove()" style="background:none;border:none;cursor:pointer;font-size:1.1rem;">&times;</button>`;
                    main.prepend(warn);
                }
            }

            window.addEventListener('online', function() {
                updateStatusUi();
                sync();
            });
            window.addEventListener('offline', updateStatusUi);
            document.addEventListener('DOMContentLoaded', function() {
                updateStatusUi();
                if (navigator.onLine && getQueue().length > 0) {
                    sync();
                }
            });

            return { enqueue, getQueue, sync, updateStatusUi };
        })();
    </script>

    <!-- Low Stock Reminder Modal -->
    @if(($lowStockReminder['enabled'] ?? false) && ($lowStockReminder['total_count'] ?? 0) > 0)
        <div id="lowStockReminderModal" class="modal-backdrop" style="z-index: 1210; display: none;" onclick="if(event.target === this) closeLowStockModal()">
            <div class="modal-box" style="max-width: 620px; width: 95%; max-height: 85vh; display: flex; flex-direction: column; border-radius: 14px; overflow: hidden; background: #ffffff; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);">
                <div class="modal-header" style="background: #fffbeb; border-bottom: 1px solid #fde68a; padding: 0.9rem 1.25rem; display: flex; align-items: center; justify-content: space-between;">
                    <div style="display: flex; align-items: center; gap: 0.6rem;">
                        <div style="background: #fef3c7; color: #d97706; width: 34px; height: 34px; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path><path d="M13.73 21a2 2 0 0 1-3.46 0"></path></svg>
                        </div>
                        <div>
                            <h3 style="margin: 0; font-size: 0.98rem; font-weight: 800; color: #92400e;">Low Stock Reminder ({{ $lowStockReminder['total_count'] }} Items)</h3>
                            <div style="font-size: 0.76rem; color: #b45309;">Items at or below your configured limit of <strong>&le; {{ $lowStockReminder['threshold'] }} units</strong></div>
                        </div>
                    </div>
                    <button type="button" onclick="closeLowStockModal()" style="background: none; border: none; font-size: 1.4rem; color: #92400e; cursor: pointer; line-height: 1;">&times;</button>
                </div>

                <div style="padding: 1rem 1.25rem; overflow-y: auto; flex: 1;">
                    @if($lowStockReminder['products']->isNotEmpty())
                        <div style="margin-bottom: 1rem;">
                            <div style="font-size: 0.75rem; font-weight: 700; text-transform: uppercase; color: #64748b; margin-bottom: 0.45rem;">Products &amp; Accessories ({{ $lowStockReminder['products']->count() }})</div>
                            <div style="display: flex; flex-direction: column; gap: 0.4rem;">
                                @foreach($lowStockReminder['products'] as $item)
                                    <div style="display: flex; align-items: center; justify-content: space-between; padding: 0.55rem 0.75rem; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px;">
                                        <div>
                                            <div style="font-size: 0.84rem; font-weight: 700; color: #0f172a;">{{ $item->name }}</div>
                                            <div style="font-size: 0.72rem; color: #64748b;">Code: {{ $item->code ?? $item->sku ?? 'N/A' }}</div>
                                        </div>
                                        <span class="badge badge-danger" style="font-weight: 700;">{{ $item->stock_quantity }} left</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if($lowStockReminder['spare_parts']->isNotEmpty())
                        <div>
                            <div style="font-size: 0.75rem; font-weight: 700; text-transform: uppercase; color: #64748b; margin-bottom: 0.45rem;">Repair Spare Parts ({{ $lowStockReminder['spare_parts']->count() }})</div>
                            <div style="display: flex; flex-direction: column; gap: 0.4rem;">
                                @foreach($lowStockReminder['spare_parts'] as $part)
                                    <div style="display: flex; align-items: center; justify-content: space-between; padding: 0.55rem 0.75rem; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px;">
                                        <div>
                                            <div style="font-size: 0.84rem; font-weight: 700; color: #0f172a;">{{ $part->name }}</div>
                                            <div style="font-size: 0.72rem; color: #64748b;">Part #: {{ $part->part_number }}</div>
                                        </div>
                                        <span class="badge badge-danger" style="font-weight: 700;">{{ $part->stock_quantity }} left</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                <div style="padding: 0.85rem 1.25rem; background: #f8fafc; border-top: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center; gap: 0.5rem; flex-wrap: wrap;">
                    @if(auth()->user()?->isOwnerOrAdmin())
                        <a href="{{ route('shop.settings') }}#low-stock-settings" class="btn btn-sm btn-secondary" style="font-size: 0.78rem;">Configure Alert Quantity</a>
                    @else
                        <span></span>
                    @endif
                    <div style="display: flex; gap: 0.5rem;">
                        <a href="{{ route('shop.purchases') }}" class="btn btn-sm btn-primary" style="font-size: 0.78rem;">Restock via Purchases</a>
                        <button type="button" onclick="closeLowStockModal()" class="btn btn-sm btn-secondary" style="font-size: 0.78rem;">Close</button>
                    </div>
                </div>
            </div>
        </div>
    @endif
    @stack('scripts')
</body>
</html>

