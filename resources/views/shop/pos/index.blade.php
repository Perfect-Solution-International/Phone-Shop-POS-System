@extends('layouts.shop')

@section('title', 'POS Counter')
@section('page-title', 'Point of Sale (POS) Counter')

@section('content')
<style>
    /* ==========================================================================
       MODERN POS COUNTER STYLES
       ========================================================================== */
    .pos-workspace-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.15rem;
        flex-wrap: wrap;
        gap: 0.85rem;
        background: #ffffff;
        border: 1px solid rgba(226, 232, 240, 0.9);
        border-radius: 14px;
        padding: 0.85rem 1.25rem;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.03);
    }

    .pos-layout {
        display: block;
        min-height: calc(100vh - 165px);
    }

    /* Latest Sale Announcement Banner */
    .latest-sale-banner {
        background: linear-gradient(135deg, #f0fdf4 0%, #ecfdf5 100%);
        border: 1.5px solid #86efac;
        border-radius: 14px;
        padding: 0.75rem 1.25rem;
        margin-bottom: 1.15rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 0.85rem;
        box-shadow: 0 2px 8px rgba(16, 185, 129, 0.06);
        transition: all 0.25s ease;
    }

    /* Left Catalog Container */
    .pos-catalog {
        display: flex;
        flex-direction: column;
        background: #ffffff;
        border: 1px solid rgba(226, 232, 240, 0.9);
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.03), 0 6px 16px -4px rgba(0, 0, 0, 0.04);
    }

    .pos-catalog-header {
        padding: 1rem 1.25rem;
        border-bottom: 1px solid #f1f5f9;
        display: flex;
        gap: 0.85rem;
        align-items: center;
        background: #ffffff;
    }

    .search-input-shell {
        position: relative;
        flex: 1;
        display: flex;
        align-items: center;
    }

    .search-input-shell svg {
        position: absolute;
        left: 1rem;
        color: #94a3b8;
        pointer-events: none;
    }

    .search-input-shell input {
        padding-left: 2.75rem;
        height: 44px;
        border-radius: 12px;
        font-size: 0.9rem;
        font-weight: 500;
        border: 1.5px solid #e2e8f0;
        background: #f8fafc;
        transition: all 0.2s ease;
        width: 100%;
    }

    .search-input-shell input:focus {
        background: #ffffff;
        border-color: #4f46e5;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.12);
        outline: none;
    }

    .pos-category-select {
        max-width: 200px;
        height: 44px;
        border-radius: 12px;
        font-size: 0.875rem;
        font-weight: 600;
        border: 1.5px solid #e2e8f0;
        background: #f8fafc;
        color: #334155;
        padding: 0 1rem;
        transition: all 0.2s ease;
        cursor: pointer;
    }

    .pos-category-select:focus {
        border-color: #4f46e5;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.12);
        outline: none;
    }

    /* Tabs */
    .pos-tabs {
        display: inline-flex;
        background: #f1f5f9;
        padding: 0.35rem;
        margin: 0.75rem 1rem 0.25rem;
        border-radius: 12px;
        gap: 0.35rem;
        width: fit-content;
        border: 1px solid #e2e8f0;
    }

    .pos-tab {
        padding: 0.55rem 1.15rem;
        font-size: 0.8125rem;
        font-weight: 700;
        cursor: pointer;
        border-radius: 9px;
        color: #64748b;
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        transition: all 0.18s ease;
        border: none;
        user-select: none;
    }

    .pos-tab:hover {
        color: #1e293b;
        background: rgba(255, 255, 255, 0.6);
    }

    .pos-tab.active {
        color: #4f46e5;
        background: #ffffff;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.06);
        font-weight: 800;
    }

    /* Quick Filter Sub-bar */
    .pos-filter-subbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0.55rem 1.15rem 0.65rem;
        background: #ffffff;
        border-bottom: 1px solid #f1f5f9;
        flex-wrap: wrap;
        gap: 0.5rem;
    }

    .filter-pills {
        display: flex;
        align-items: center;
        gap: 0.45rem;
        flex-wrap: wrap;
    }

    .filter-pill {
        padding: 0.35rem 0.85rem;
        font-size: 0.75rem;
        font-weight: 700;
        border-radius: 9999px;
        border: 1.5px solid #e2e8f0;
        background: #ffffff;
        color: #64748b;
        cursor: pointer;
        transition: all 0.18s ease;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
    }

    .filter-pill:hover {
        border-color: #cbd5e1;
        color: #0f172a;
        background: #f8fafc;
    }

    .filter-pill.active {
        background: #4f46e5 !important;
        color: #ffffff !important;
        border-color: #4f46e5 !important;
        box-shadow: 0 2px 8px rgba(79, 70, 229, 0.28) !important;
    }

    .filter-pill.active-instock {
        background: #059669 !important;
        color: #ffffff !important;
        border-color: #059669 !important;
        box-shadow: 0 2px 8px rgba(5, 150, 105, 0.28) !important;
    }

    .filter-pill.active-sold {
        background: #e11d48 !important;
        color: #ffffff !important;
        border-color: #e11d48 !important;
        box-shadow: 0 2px 8px rgba(225, 29, 72, 0.28) !important;
    }

    /* Items Grid */
    .pos-items-grid {
        padding: 1.25rem;
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(235px, 1fr));
        gap: 1.15rem;
        overflow-y: auto;
        flex: 1;
        background: #f8fafc;
        max-height: calc(100vh - 270px);
    }

    /* Clean, Elegant Outlined POS Item Card */
    .pos-item-card {
        border: 1.5px solid #e2e8f0;
        border-radius: 14px;
        padding: 1.05rem;
        background: #ffffff;
        transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        position: relative;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
    }

    .pos-item-card:hover {
        border-color: #818cf8;
        box-shadow: 0 10px 24px -4px rgba(99, 102, 241, 0.14);
        transform: translateY(-2px);
    }

    .pos-item-card.item-sold {
        background: #fbfcfd;
        border-color: #e2e8f0;
    }

    .pos-item-card.item-sold:hover {
        border-color: #cbd5e1;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.04);
        transform: none;
    }

    /* Outlined Brand Badge & Header */
    .pos-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 0.5rem;
        min-height: 24px;
    }

    .pos-item-brand {
        font-size: 0.68rem;
        font-weight: 750;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #1d4ed8;
        background: #eff6ff;
        border: 1px solid #bfdbfe;
        padding: 0.2rem 0.55rem;
        border-radius: 6px;
        line-height: 1.2;
        display: inline-flex;
        align-items: center;
    }

    /* Outlined Status Badges */
    .badge-status-instock {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        color: #15803d;
        background: #f0fdf4;
        border: 1px solid #86efac;
        padding: 0.2rem 0.6rem;
        border-radius: 20px;
        font-size: 0.72rem;
        font-weight: 700;
        line-height: 1.2;
        white-space: nowrap;
    }

    .status-dot-green {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #16a34a;
        box-shadow: 0 0 6px rgba(22, 163, 74, 0.5);
        display: inline-block;
        flex-shrink: 0;
    }

    .badge-status-sold {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        color: #b91c1c;
        background: #fef2f2;
        border: 1px solid #fecaca;
        padding: 0.2rem 0.6rem;
        border-radius: 20px;
        font-size: 0.72rem;
        font-weight: 700;
        line-height: 1.2;
        white-space: nowrap;
    }

    .status-dot-sold {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #ef4444;
        display: inline-block;
        flex-shrink: 0;
    }

    /* Model & Outlined Specs */
    .pos-card-model {
        font-weight: 800;
        font-size: 1.125rem;
        color: #0f172a;
        line-height: 1.25;
        margin-top: 0.45rem;
        margin-bottom: 0.4rem;
        letter-spacing: -0.01em;
    }

    .pos-card-specs {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.35rem;
        line-height: 1;
        margin-bottom: 0.45rem;
    }

    /* Micro Outline Spec Chips */
    .spec-outline-chip {
        font-size: 0.72rem;
        font-weight: 600;
        color: #475569;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        padding: 0.18rem 0.45rem;
        display: inline-flex;
        align-items: center;
        white-space: nowrap;
        line-height: 1.2;
    }

    .spec-chip-storage {
        font-weight: 750;
        color: #0f172a;
        background: #f1f5f9;
        border-color: #cbd5e1;
    }

    .spec-chip-new {
        color: #16a34a;
        background: #f0fdf4;
        border-color: #86efac;
        font-weight: 700;
    }

    .spec-chip-used {
        color: #c2410c;
        background: #fff7ed;
        border-color: #fed7aa;
        font-weight: 700;
    }

    .spec-chip-refurb {
        color: #6d28d9;
        background: #f5f3ff;
        border-color: #ddd6fe;
        font-weight: 700;
    }

    /* Outlined Monospace IMEI Container */
    .pos-imei-chip {
        font-size: 0.72rem;
        color: #64748b;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        cursor: pointer;
        transition: all 0.15s ease;
        width: fit-content;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 7px;
        padding: 0.28rem 0.55rem;
        line-height: 1;
    }

    .pos-imei-chip:hover {
        border-color: #38bdf8;
        background: #f0f9ff;
    }

    .pos-imei-chip:hover .pos-imei-icon {
        stroke: #0284c7;
        transform: scale(1.1);
    }

    .pos-imei-label {
        font-size: 0.64rem;
        font-weight: 800;
        color: #64748b;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        line-height: 1;
    }

    .pos-imei-val {
        font-family: 'JetBrains Mono', ui-monospace, SFMono-Regular, monospace;
        font-size: 0.75rem;
        font-weight: 650;
        color: #0284c7;
        letter-spacing: 0.02em;
        line-height: 1;
    }

    .pos-imei-icon {
        display: inline-block;
        flex-shrink: 0;
        transition: transform 0.15s ease, stroke 0.15s ease;
        vertical-align: middle;
    }

    /* Outlined Buyer Info Box (Shown on sold phones) */
    .phone-buyer-box {
        margin-top: 0.55rem;
        padding: 0.5rem 0.65rem;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 9px;
        display: flex;
        flex-direction: column;
        gap: 0.25rem;
    }

    .phone-buyer-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.35rem;
    }

    .phone-buyer-name-row {
        font-size: 0.78rem;
        font-weight: 750;
        color: #1e293b;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        display: flex;
        align-items: center;
        gap: 0.3rem;
    }

    .phone-buyer-inv {
        font-family: 'JetBrains Mono', monospace;
        font-size: 0.64rem;
        font-weight: 600;
        color: #64748b;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        padding: 0.1rem 0.35rem;
        border-radius: 5px;
        flex-shrink: 0;
    }

    .phone-buyer-contact {
        font-size: 0.72rem;
        color: #2563eb;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 0.3rem;
    }

    /* Card Footer Price & Outlined Actions */
    .pos-item-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-top: 0.85rem;
        padding-top: 0.7rem;
        border-top: 1px solid #e2e8f0;
        gap: 0.5rem;
    }

    .pos-item-price-val {
        font-weight: 850;
        color: #0f172a;
        font-size: 1.125rem;
        letter-spacing: -0.02em;
    }

    .btn-sell-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.35rem;
        height: 34px;
        padding: 0 1rem;
        border-radius: 9px;
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: #ffffff;
        font-weight: 750;
        font-size: 0.8rem;
        border: 1px solid #047857;
        box-shadow: 0 2px 8px rgba(16, 185, 129, 0.32);
        cursor: pointer;
        transition: all 0.18s ease;
        white-space: nowrap;
    }

    .btn-sell-action:hover {
        background: linear-gradient(135deg, #059669 0%, #047857 100%);
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.42);
        transform: translateY(-1px);
    }

    .btn-out-of-stock {
        height: 32px;
        padding: 0 0.75rem;
        color: #94a3b8;
        font-weight: 700;
        font-size: 0.74rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: default;
        white-space: nowrap;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
    }

    /* ==========================================================================
       PREMIUM QUICK SELL MODAL & CONTROLS
       ========================================================================== */
    .modal-box-modern {
        max-width: 500px;
        width: 100%;
        max-height: calc(100vh - 2rem);
        border-radius: 16px;
        background: #ffffff;
        box-shadow: 0 25px 60px -15px rgba(15, 23, 42, 0.25), 0 0 0 1px rgba(15, 23, 42, 0.05);
        border: 1px solid #e2e8f0;
        padding: 0.95rem 1.15rem;
        position: relative;
        overflow-y: auto;
        overflow-x: hidden;
        display: flex;
        flex-direction: column;
    }

    .modal-box-modern::-webkit-scrollbar {
        width: 6px;
    }
    .modal-box-modern::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 9999px;
    }

    .modal-box-modern::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #10b981 0%, #059669 50%, #047857 100%);
    }

    .qs-modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 0.55rem;
        padding-bottom: 0.5rem;
        border-bottom: 1px solid #f1f5f9;
    }

    .qs-header-icon {
        width: 32px;
        height: 32px;
        border-radius: 9px;
        background: linear-gradient(135deg, #dcfce7 0%, #bbf7d0 100%);
        border: 1px solid #86efac;
        color: #059669;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 1px 3px rgba(16, 185, 129, 0.2);
    }

    .qs-close-btn {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        color: #64748b;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.18s ease;
    }

    .qs-close-btn:hover {
        background: #f1f5f9;
        color: #0f172a;
        transform: rotate(90deg);
    }

    /* Wizard Steps Bar */
    .qs-wizard-steps {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 0.55rem;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 0.3rem 0.65rem;
    }

    /* ==========================================================================
       POS DARK MODE HARMONIZED THEME
       ========================================================================== */
    [data-theme="dark"] .pos-workspace-bar {
        background: #111827 !important;
        border-color: #1f2937 !important;
        color: #e2e8f0 !important;
    }
    [data-theme="dark"] .pos-workspace-bar strong {
        color: #f8fafc !important;
    }
    [data-theme="dark"] .latest-sale-banner {
        background: linear-gradient(135deg, rgba(16, 185, 129, 0.14) 0%, rgba(15, 23, 42, 0.96) 100%) !important;
        border-color: rgba(16, 185, 129, 0.35) !important;
        color: #d1fae5 !important;
    }
    [data-theme="dark"] .latest-sale-banner #latestSaleText {
        color: #e2e8f0 !important;
    }
    [data-theme="dark"] .latest-sale-banner #latestSaleText strong {
        color: #ffffff !important;
    }
    [data-theme="dark"] .latest-sale-banner .latest-sale-buyer {
        background: rgba(16, 185, 129, 0.22) !important;
        color: #ffffff !important;
        border: 1px solid rgba(52, 211, 153, 0.4) !important;
    }
    [data-theme="dark"] .latest-sale-banner .latest-sale-amount {
        color: #34d399 !important;
    }
    [data-theme="dark"] .latest-sale-banner .latest-sale-live-pill {
        background: rgba(16, 185, 129, 0.16) !important;
        color: #34d399 !important;
        border-color: rgba(52, 211, 153, 0.35) !important;
    }
    [data-theme="dark"] .latest-sale-banner .badge {
        background: #059669 !important;
        color: #ffffff !important;
        border-color: #10b981 !important;
    }
    [data-theme="dark"] .pos-live-terminal-badge {
        background: rgba(99, 102, 241, 0.18) !important;
        color: #a5b4fc !important;
        border: 1px solid rgba(99, 102, 241, 0.35) !important;
    }
    [data-theme="dark"] .pos-sell-hint-pill {
        background: rgba(16, 185, 129, 0.14) !important;
        border-color: rgba(16, 185, 129, 0.3) !important;
        color: #a7f3d0 !important;
    }
    [data-theme="dark"] .pos-sell-hint-pill strong {
        color: #34d399 !important;
    }
    [data-theme="dark"] .pos-catalog,
    [data-theme="dark"] .pos-catalog-header,
    [data-theme="dark"] .pos-filter-subbar {
        background: #111827 !important;
        border-color: #1f2937 !important;
    }
    [data-theme="dark"] .pos-category-select,
    [data-theme="dark"] .search-input-shell input {
        background: #0f172a !important;
        border-color: #334155 !important;
        color: #f8fafc !important;
    }
    [data-theme="dark"] .pos-tabs {
        background: #0f172a !important;
        border-color: #1f2937 !important;
    }
    [data-theme="dark"] .pos-tab {
        color: #94a3b8 !important;
    }
    [data-theme="dark"] .pos-tab:hover {
        color: #f8fafc !important;
        background: rgba(30, 41, 59, 0.7) !important;
    }
    [data-theme="dark"] .pos-tab.active {
        background: #1e293b !important;
        color: #818cf8 !important;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.35) !important;
    }
    [data-theme="dark"] .filter-pill {
        background: #0f172a !important;
        border-color: #334155 !important;
        color: #cbd5e1 !important;
    }
    [data-theme="dark"] .filter-pill:hover {
        background: #1e293b !important;
        color: #ffffff !important;
    }
    [data-theme="dark"] .pos-items-grid {
        background: #0b1120 !important;
    }
    [data-theme="dark"] .pos-item-card {
        background: #111827 !important;
        border-color: #1f2937 !important;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.25) !important;
    }
    [data-theme="dark"] .pos-item-card:hover {
        border-color: #6366f1 !important;
        box-shadow: 0 10px 24px -4px rgba(99, 102, 241, 0.22) !important;
    }
    [data-theme="dark"] .pos-item-card.item-sold {
        background: #0f172a !important;
        border-color: #1e293b !important;
    }
    [data-theme="dark"] .pos-item-brand {
        background: rgba(59, 130, 246, 0.14) !important;
        border-color: rgba(59, 130, 246, 0.3) !important;
        color: #60a5fa !important;
    }
    [data-theme="dark"] .badge-status-instock {
        background: rgba(16, 185, 129, 0.14) !important;
        border-color: rgba(16, 185, 129, 0.32) !important;
        color: #34d399 !important;
    }
    [data-theme="dark"] .badge-status-sold {
        background: rgba(239, 68, 68, 0.14) !important;
        border-color: rgba(239, 68, 68, 0.32) !important;
        color: #f87171 !important;
    }
    [data-theme="dark"] .pos-card-model,
    [data-theme="dark"] .pos-item-price-val {
        color: #f8fafc !important;
    }
    [data-theme="dark"] .spec-outline-chip {
        background: #1e293b !important;
        border-color: #334155 !important;
        color: #cbd5e1 !important;
    }
    [data-theme="dark"] .spec-chip-storage {
        background: #1e293b !important;
        border-color: #475569 !important;
        color: #f8fafc !important;
    }
    [data-theme="dark"] .spec-chip-new {
        background: rgba(16, 185, 129, 0.14) !important;
        border-color: rgba(16, 185, 129, 0.32) !important;
        color: #34d399 !important;
    }
    [data-theme="dark"] .spec-chip-used {
        background: rgba(245, 158, 11, 0.14) !important;
        border-color: rgba(245, 158, 11, 0.32) !important;
        color: #fbbf24 !important;
    }
    [data-theme="dark"] .spec-chip-refurb {
        background: rgba(139, 92, 246, 0.14) !important;
        border-color: rgba(139, 92, 246, 0.32) !important;
        color: #a78bfa !important;
    }
    [data-theme="dark"] .pos-imei-chip {
        background: #0f172a !important;
        border-color: #334155 !important;
    }
    [data-theme="dark"] .pos-imei-chip:hover {
        background: #1e293b !important;
        border-color: #38bdf8 !important;
    }
    [data-theme="dark"] .pos-imei-label {
        color: #94a3b8 !important;
    }
    [data-theme="dark"] .pos-imei-val {
        color: #38bdf8 !important;
    }
    [data-theme="dark"] .phone-buyer-box {
        background: #1e293b !important;
        border-color: #334155 !important;
    }
    [data-theme="dark"] .phone-buyer-name-row {
        color: #f8fafc !important;
    }
    [data-theme="dark"] .phone-buyer-inv {
        background: #0f172a !important;
        border-color: #334155 !important;
        color: #94a3b8 !important;
    }
    [data-theme="dark"] .phone-buyer-contact {
        color: #60a5fa !important;
    }
    [data-theme="dark"] .pos-item-footer {
        border-top-color: #1f2937 !important;
    }
    [data-theme="dark"] .btn-out-of-stock {
        background: #1e293b !important;
        border-color: #334155 !important;
        color: #94a3b8 !important;
    }
    [data-theme="dark"] .modal-box-modern {
        background: #111827 !important;
        border-color: #1f2937 !important;
        color: #e2e8f0 !important;
    }
    [data-theme="dark"] .qs-modal-header {
        border-bottom-color: #1f2937 !important;
    }
    [data-theme="dark"] .qs-close-btn,
    [data-theme="dark"] .qs-wizard-steps {
        background: #0f172a !important;
        border-color: #334155 !important;
        color: #cbd5e1 !important;
    }

    .qs-step-indicator {
        display: flex;
        align-items: center;
        gap: 0.35rem;
        font-size: 0.74rem;
        font-weight: 750;
        color: #64748b;
        cursor: pointer;
        transition: all 0.2s ease;
        user-select: none;
    }

    .qs-step-indicator.active {
        color: #059669;
    }

    .qs-step-indicator.completed {
        color: #047857;
    }

    .qs-step-num {
        width: 19px;
        height: 19px;
        border-radius: 50%;
        background: #e2e8f0;
        color: #64748b;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.68rem;
        font-weight: 850;
        transition: all 0.2s ease;
    }

    .qs-step-indicator.active .qs-step-num {
        background: #059669;
        color: #ffffff;
        box-shadow: 0 1px 4px rgba(16, 185, 129, 0.35);
    }

    .qs-step-indicator.completed .qs-step-num {
        background: #10b981;
        color: #ffffff;
    }

    .qs-step-divider {
        flex: 1;
        height: 2px;
        background: #e2e8f0;
        margin: 0 0.55rem;
        border-radius: 2px;
        transition: all 0.2s ease;
    }

    .qs-step-divider.active {
        background: linear-gradient(90deg, #10b981 0%, #059669 100%);
    }

    /* Hero Product Card in Modal */
    .qs-product-hero {
        background: var(--surface-bg, #f8fafc);
        border: 1.5px solid var(--surface-border, #e2e8f0);
        border-radius: 11px;
        padding: 0.55rem 0.85rem;
        margin-bottom: 0.55rem;
        position: relative;
    }

    .qs-product-badge {
        font-size: 0.65rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        background: #eef2ff;
        color: #4338ca;
        border: 1px solid #c7d2fe;
        padding: 2px 7px;
        border-radius: 5px;
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
    }

    .qs-price-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 0.45rem;
        padding-top: 0.45rem;
        border-top: 1px dashed var(--surface-border, #cbd5e1);
    }

    /* Customer Details Card */
    .qs-customer-card {
        background: var(--surface-card, #ffffff);
        border: 1.5px solid var(--surface-border, #e2e8f0);
        border-radius: 11px;
        padding: 0.6rem 0.85rem;
        margin-bottom: 0.55rem;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.02);
    }

    .qs-customer-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 0.45rem;
    }

    .qs-input-field {
        display: flex;
        flex-direction: column;
        gap: 0.18rem;
    }

    .qs-input-label {
        font-size: 0.7rem;
        font-weight: 750;
        color: var(--text-muted, #475569);
        display: flex;
        align-items: center;
        gap: 0.2rem;
    }

    .qs-input-wrapper {
        position: relative;
        display: flex;
        align-items: center;
    }

    .qs-input-wrapper svg {
        position: absolute;
        left: 0.65rem;
        width: 13px;
        height: 13px;
        color: #94a3b8;
        pointer-events: none;
        transition: color 0.18s ease;
    }

    .qs-input-wrapper input {
        width: 100%;
        height: 35px;
        padding-left: 2.05rem;
        padding-right: 0.65rem;
        border-radius: 8px;
        border: 1.5px solid #cbd5e1;
        background: #f8fafc;
        font-size: 0.8125rem;
        font-weight: 600;
        color: #0f172a;
        transition: all 0.2s ease;
    }

    .qs-input-wrapper input:focus {
        background: #ffffff;
        border-color: #10b981;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.14);
        outline: none;
    }

    .qs-input-wrapper input:focus + svg,
    .qs-input-wrapper:focus-within svg {
        color: #059669;
    }

    .qs-input-wrapper input.input-error {
        border-color: #ef4444 !important;
        background: #fef2f2 !important;
        box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.15) !important;
    }

    /* Summary Strip on Step 2 */
    .qs-summary-strip {
        background: linear-gradient(135deg, #f0fdf4 0%, #ecfdf5 100%);
        border: 1.5px solid #86efac;
        border-radius: 11px;
        padding: 0.55rem 0.8rem;
        margin-bottom: 0.65rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 0.65rem;
        box-shadow: 0 1px 2px rgba(16, 185, 129, 0.06);
    }

    .qs-summary-buyer {
        font-size: 0.875rem;
        font-weight: 850;
        color: #0f172a;
        line-height: 1.35;
    }

    .qs-summary-item {
        font-size: 0.75rem;
        color: #475569;
        margin-top: 3px;
        display: flex;
        align-items: center;
        gap: 0.35rem;
    }

    .qs-summary-edit-btn {
        background: #ffffff;
        border: 1px solid #86efac;
        color: #047857;
        font-size: 0.72rem;
        font-weight: 750;
        padding: 4px 9px;
        border-radius: 6px;
        cursor: pointer;
        transition: all 0.15s ease;
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
        white-space: nowrap;
    }

    .qs-summary-edit-btn:hover {
        background: #dcfce7;
    }

    /* Payment Methods Grid */
    .qs-pay-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 0.5rem;
    }

    .qs-pay-card {
        border: 1.5px solid #e2e8f0;
        border-radius: 10px;
        padding: 0.55rem 0.45rem;
        cursor: pointer;
        background: #ffffff;
        transition: all 0.2s ease;
        position: relative;
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        gap: 0.2rem;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.03);
    }

    .qs-pay-card:hover {
        border-color: #a7f3d0;
        background: #f0fdf4;
        transform: translateY(-1px);
    }

    .qs-pay-card.active,
    .qs-pay-card:has(input:checked) {
        border: 2px solid #059669;
        background: linear-gradient(135deg, #f0fdf4 0%, #ecfdf5 100%);
        box-shadow: 0 3px 10px rgba(16, 185, 129, 0.15);
    }

    .qs-pay-icon {
        width: 28px;
        height: 28px;
        border-radius: 7px;
        background: #f1f5f9;
        color: #64748b;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s ease;
    }

    .qs-pay-card.active .qs-pay-icon,
    .qs-pay-card:has(input:checked) .qs-pay-icon {
        background: #dcfce7;
        color: #059669;
    }

    .qs-pay-name {
        font-weight: 800;
        font-size: 0.78rem;
        color: #1e293b;
    }

    .qs-pay-card.active .qs-pay-name,
    .qs-pay-card:has(input:checked) .qs-pay-name {
        color: #065f46;
    }

    .qs-pay-sub {
        font-size: 0.65rem;
        color: #64748b;
        font-weight: 600;
    }

    .qs-pay-check {
        position: absolute;
        top: 5px;
        right: 5px;
        width: 15px;
        height: 15px;
        border-radius: 50%;
        background: #059669;
        color: #ffffff;
        display: none;
        align-items: center;
        justify-content: center;
    }

    .qs-pay-card.active .qs-pay-check,
    .qs-pay-card:has(input:checked) .qs-pay-check {
        display: flex;
    }

    /* Cash Tender Calculator */
    .qs-cash-calculator {
        background: #f8fafc;
        border: 1.5px solid #e2e8f0;
        border-radius: 11px;
        padding: 0.65rem 0.8rem;
        margin-top: 0.65rem;
    }

    .qs-quick-pills {
        display: flex;
        flex-wrap: wrap;
        gap: 0.35rem;
        margin-top: 0.4rem;
    }

    .qs-quick-pill {
        background: #ffffff;
        border: 1px solid #cbd5e1;
        color: #334155;
        font-size: 0.7rem;
        font-weight: 750;
        padding: 2px 7px;
        border-radius: 6px;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .qs-quick-pill:hover {
        background: #ecfdf5;
        border-color: #86efac;
        color: #047857;
    }

    /* Card Brand Selector Buttons */
    .qs-card-brand-btn {
        background: #ffffff;
        border: 1.5px solid #cbd5e1;
        color: #334155;
        font-size: 0.72rem;
        font-weight: 750;
        padding: 4px 10px;
        border-radius: 7px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        transition: all 0.18s ease;
    }

    .qs-card-brand-btn:hover {
        border-color: #94a3b8;
        background: #f8fafc;
    }

    .qs-card-brand-btn.active {
        background: #ecfdf5 !important;
        border-color: #10b981 !important;
        color: #065f46 !important;
        box-shadow: 0 1px 3px rgba(16, 185, 129, 0.22) !important;
    }

    /* Footer Buttons */
    .qs-modal-footer {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 0.5rem;
        border-top: 1px solid var(--surface-border, #f1f5f9);
        padding-top: 0.6rem;
        margin-top: 0.45rem;
        position: sticky;
        bottom: -0.95rem;
        background: var(--surface-card, #ffffff);
        padding-bottom: 0.25rem;
        z-index: 10;
    }

    .qs-btn-cancel {
        height: 36px;
        padding: 0 1rem;
        border-radius: 8px;
        font-weight: 700;
        font-size: 0.825rem;
        background: var(--surface-bg, #f8fafc);
        border: 1.5px solid var(--surface-border, #e2e8f0);
        color: var(--text-body, #475569);
        cursor: pointer;
        transition: all 0.18s ease;
    }

    .qs-btn-cancel:hover {
        background: var(--surface-border, #f1f5f9);
        color: var(--text-heading, #0f172a);
    }

    [data-theme="dark"] #quickSellModal .modal-box-modern {
        background: #111827 !important;
        border-color: #1f2937 !important;
        color: #f8fafc !important;
    }
    [data-theme="dark"] #quickSellModal .qs-product-hero,
    [data-theme="dark"] #quickSellModal .qs-customer-card,
    [data-theme="dark"] #quickSellModal #qsCustomItemBox,
    [data-theme="dark"] #quickSellModal #qsQtyRow {
        background: #0f172a !important;
        border-color: #1e293b !important;
        color: #f8fafc !important;
    }
    [data-theme="dark"] #quickSellModal .qs-modal-footer {
        background: #111827 !important;
        border-top-color: #1f2937 !important;
    }
    [data-theme="dark"] #quickSellModal .qs-btn-cancel {
        background: #1e293b !important;
        border-color: #334155 !important;
        color: #e2e8f0 !important;
    }
    [data-theme="dark"] #quickSellModal .qs-input-label,
    [data-theme="dark"] #quickSellModal label {
        color: #cbd5e1 !important;
    }
    [data-theme="dark"] #quickSellModal .qs-summary-strip {
        background: rgba(16, 185, 129, 0.14) !important;
        border-color: rgba(16, 185, 129, 0.38) !important;
    }
    [data-theme="dark"] #quickSellModal .qs-summary-buyer {
        color: #f8fafc !important;
    }
    [data-theme="dark"] #quickSellModal .qs-summary-item,
    [data-theme="dark"] #quickSellModal .qs-summary-item span {
        color: #cbd5e1 !important;
    }
    [data-theme="dark"] #quickSellModal .qs-summary-edit-btn {
        background: #0f172a !important;
        border-color: rgba(16, 185, 129, 0.45) !important;
        color: #34d399 !important;
    }
    [data-theme="dark"] #quickSellModal .qs-pay-card {
        background: #0f172a !important;
        border-color: #1e293b !important;
    }
    [data-theme="dark"] #quickSellModal .qs-pay-card:hover {
        background: #1e293b !important;
        border-color: rgba(16, 185, 129, 0.5) !important;
    }
    [data-theme="dark"] #quickSellModal .qs-pay-card.active,
    [data-theme="dark"] #quickSellModal .qs-pay-card:has(input:checked) {
        background: rgba(16, 185, 129, 0.16) !important;
        border-color: #10b981 !important;
    }
    [data-theme="dark"] #quickSellModal .qs-pay-icon {
        background: #1e293b !important;
        color: #94a3b8 !important;
    }
    [data-theme="dark"] #quickSellModal .qs-pay-card.active .qs-pay-icon,
    [data-theme="dark"] #quickSellModal .qs-pay-card:has(input:checked) .qs-pay-icon {
        background: rgba(16, 185, 129, 0.24) !important;
        color: #34d399 !important;
    }
    [data-theme="dark"] #quickSellModal .qs-pay-name {
        color: #f8fafc !important;
    }
    [data-theme="dark"] #quickSellModal .qs-pay-card.active .qs-pay-name,
    [data-theme="dark"] #quickSellModal .qs-pay-card:has(input:checked) .qs-pay-name {
        color: #34d399 !important;
    }
    [data-theme="dark"] #quickSellModal .qs-pay-sub {
        color: #94a3b8 !important;
    }
    [data-theme="dark"] #quickSellModal .qs-cash-calculator,
    [data-theme="dark"] #quickSellModal #qsCardFields,
    [data-theme="dark"] #quickSellModal #qsBankFields {
        background: #0f172a !important;
        border-color: #1e293b !important;
    }
    [data-theme="dark"] #quickSellModal .qs-quick-pill,
    [data-theme="dark"] #quickSellModal .qs-card-brand-btn {
        background: #1e293b !important;
        border-color: #334155 !important;
        color: #e2e8f0 !important;
    }
    [data-theme="dark"] #quickSellModal .qs-quick-pill:hover,
    [data-theme="dark"] #quickSellModal .qs-card-brand-btn:hover {
        background: #334155 !important;
        color: #ffffff !important;
        border-color: #10b981 !important;
    }

    .qs-btn-confirm {
        height: 36px;
        padding: 0 1.25rem;
        border-radius: 8px;
        font-weight: 850;
        font-size: 0.825rem;
        background: linear-gradient(135deg, #059669 0%, #10b981 100%);
        color: #ffffff;
        border: none;
        box-shadow: 0 2px 8px rgba(16, 185, 129, 0.3);
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.4rem;
        transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .qs-btn-confirm:hover {
        background: linear-gradient(135deg, #047857 0%, #059669 100%);
        box-shadow: 0 6px 18px rgba(16, 185, 129, 0.45);
        transform: translateY(-1px);
    }

    .qs-btn-confirm:active {
        transform: translateY(0);
    }

    /* Responsiveness */
    @media (max-width: 1024px) {
        .pos-layout {
            grid-template-columns: 1fr;
        }
        .pos-purchases-panel {
            position: static;
            max-height: none;
        }
    }

    @media (max-width: 640px) {
        .pos-workspace-bar {
            flex-direction: column;
            align-items: stretch;
            gap: 0.65rem;
            padding: 0.75rem;
        }
        #posTillSwitchForm,
        #posTillSwitchForm select {
            width: 100%;
            max-width: 100% !important;
        }
        .pos-items-grid {
            grid-template-columns: 1fr;
            padding: 0.85rem;
        }
        .pos-catalog-header {
            flex-direction: column;
            align-items: stretch;
        }
        .pos-category-select {
            max-width: 100%;
        }
        .modal-box-modern {
            width: 96vw !important;
            max-width: 96vw !important;
            max-height: 92dvh;
            overflow-y: auto;
        }
    }
</style>

<!-- Unified POS & Sales Sub-Navigation -->
@include('shop.partials.pos-subnav')

<!-- Modern Status Bar Above POS -->
<div class="pos-workspace-bar">
    <div style="display: flex; gap: 0.75rem; align-items: center; flex-wrap: wrap;">
        <div style="display: flex; align-items: center; gap: 0.5rem;">
            <span class="status-dot-green"></span>
            <span style="font-size: 0.85rem; color: #64748b;">
                Active Counter: <strong style="color: #0f172a;">{{ session('active_outlet_name', auth()->user()->shop->mainOutlet->name ?? 'Main Branch') }}</strong>
            </span>
        </div>
        <span class="badge pos-live-terminal-badge" style="background: #eef2ff; color: #4f46e5; font-weight: 700; border-radius: 9999px; padding: 3px 10px;">Live POS Terminal</span>
        <span class="badge badge-info" style="font-weight: 700; border-radius: 9999px; padding: 3px 10px;">
            Cashier: {{ auth()->user()->name }}
        </span>
    </div>

    <div style="display: flex; gap: 0.65rem; align-items: center; flex-wrap: wrap;">
        <button type="button" class="btn btn-success btn-sm" onclick="openQuickSellModal('custom', 0, 'Custom Sale / Quick Bill', 0, 9999)" style="border-radius: 8px; font-weight: 700; gap: 0.35rem;" title="Bill a customer directly without adding a product to inventory">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
            <span>Custom Sale</span>
        </button>
        <button type="button" class="btn btn-secondary btn-sm" onclick="openModal('recentSalesModal')" style="border-radius: 8px; font-weight: 650; gap: 0.45rem;">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
            <span>Recent Invoices ({{ count($recentSales) }})</span>
        </button>
    </div>
</div>

<!-- Sleek Live Stock & Buyer Notification Banner -->
<div id="latestSaleBanner" class="latest-sale-banner" style="{{ count($recentSales) > 0 ? '' : 'display: none;' }}">
    <div style="display: flex; align-items: center; gap: 0.75rem; flex-wrap: wrap;">
        <span class="badge" style="background: #16a34a; color: #ffffff; font-size: 0.72rem; font-weight: 800; padding: 0.25rem 0.65rem; border-radius: 6px; display: inline-flex; align-items: center; gap: 0.35rem;">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon></svg>
            <span>LATEST SALE</span>
        </span>
        @if(count($recentSales) > 0)
            @php $ls = $recentSales->first(); @endphp
            <span id="latestSaleText" style="color: #14532d; font-weight: 650; font-size: 0.85rem;">
                <strong>{{ $ls->items->first()?->item_name ?? 'Device' }}</strong> sold to 
                <strong class="latest-sale-buyer" style="background: #dcfce7; padding: 2px 7px; border-radius: 5px; color: #0f172a;">{{ $ls->customer->name ?? 'Walk-in Customer' }}</strong> 
                ({{ $ls->customer->phone ?? 'Counter' }}) &bull; Total: <span class="latest-sale-amount" style="font-weight: 850; color: #047857;">LKR {{ number_format($ls->total_amount, 2) }}</span>
            </span>
        @else
            <span id="latestSaleText" style="color: #14532d; font-weight: 650;">-</span>
        @endif
    </div>
    <span class="latest-sale-live-pill" style="font-size: 0.72rem; color: #047857; font-weight: 800; background: #ffffff; padding: 0.25rem 0.75rem; border-radius: 9999px; border: 1px solid #86efac; display: inline-flex; align-items: center; gap: 0.3rem;">
        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg>
        Stock Deducted Live
    </span>
</div>

<div class="pos-layout" id="posApp">
    <!-- Left: Catalog & Instant Sell Items -->
    <div class="pos-catalog">
        <!-- Top Search & Category Filter -->
        <div class="pos-catalog-header">
            <div class="search-input-shell" style="flex: 1;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                <input type="text" id="searchInput" class="form-control" placeholder="Scan Barcode or Search by Model, IMEI, Brand..." onkeyup="filterItems()" onkeydown="if(event.key==='Enter'){ event.preventDefault(); handleBarcodeLookup(this.value); }">
            </div>
            <button type="button" id="openBarcodeScannerBtn" class="btn btn-primary btn-sm" onclick="openBarcodeScannerModal()" style="height: 38px; padding: 0 0.9rem; border-radius: 10px; font-weight: 700; display: inline-flex; align-items: center; gap: 0.4rem; white-space: nowrap;" title="Scan Barcode / IMEI / QR with Camera">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M3 7V5a2 2 0 0 1 2-2h2"></path><path d="M17 3h2a2 2 0 0 1 2 2v2"></path><path d="M21 17v2a2 2 0 0 1-2 2h-2"></path><path d="M7 21H5a2 2 0 0 1-2-2v-2"></path><line x1="7" y1="12" x2="17" y2="12"></line></svg>
                <span>Scan</span>
            </button>
            <select id="categoryFilter" class="pos-category-select" onchange="filterItems()">
                <option value="">All Categories</option>
                <option value="Phones">Phones</option>
                @foreach($categories as $category)
                    @if(strtolower($category->name) !== 'phones')
                        <option value="{{ $category->name }}">{{ $category->name }}</option>
                    @endif
                @endforeach
            </select>
        </div>

        <!-- Main Product Tabs -->
        <div class="pos-tabs">
            <div class="pos-tab active" onclick="switchTab('all', this)">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="3" y="3" width="7" height="7" rx="1.5"></rect><rect x="14" y="3" width="7" height="7" rx="1.5"></rect><rect x="14" y="14" width="7" height="7" rx="1.5"></rect><rect x="3" y="14" width="7" height="7" rx="1.5"></rect></svg>
                <span>All</span>
            </div>
            <div class="pos-tab" onclick="switchTab('phones', this)">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="5" y="2" width="14" height="20" rx="2"></rect><line x1="12" y1="18" x2="12.01" y2="18"></line></svg>
                <span>Mobile Phones (IMEI)</span>
            </div>
            <div class="pos-tab" onclick="switchTab('products', this)">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path></svg>
                <span>Accessories &amp; Items</span>
            </div>
        </div>

        <!-- Quick Filter Sub-bar: In-Stock vs Sold -->
        <div class="pos-filter-subbar">
            <div class="filter-pills" id="phonesFilterPills">
                <button type="button" class="filter-pill active" onclick="filterByStockStatus('all', this)">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="3" y="3" width="7" height="7" rx="1"></rect><rect x="14" y="3" width="7" height="7" rx="1"></rect><rect x="14" y="14" width="7" height="7" rx="1"></rect><rect x="3" y="14" width="7" height="7" rx="1"></rect></svg>
                    <span>All (<span id="allPhonesCount">{{ $phones->count() + $products->count() }}</span>)</span>
                </button>
                <button type="button" class="filter-pill" onclick="filterByStockStatus('instock', this)">
                    <span class="status-dot-green"></span>
                    <span>In Stock (<span id="inStockPhonesCount">{{ $phones->where('status', '!=', 'sold')->count() + $products->where('stock_quantity', '>', 0)->count() }}</span>)</span>
                </button>
                <button type="button" class="filter-pill" onclick="filterByStockStatus('sold', this)">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                    <span id="pillSoldText">Sold / Out (<span id="soldPhonesCount">{{ $phones->where('status', 'sold')->count() + $products->where('stock_quantity', '<=', 0)->count() }}</span>)</span>
                </button>
            </div>
            <div class="pos-sell-hint-pill" style="font-size: 0.72rem; color: #166534; font-weight: 600; display: inline-flex; align-items: center; gap: 0.35rem; background: #f0fdf4; border: 1px solid #bbf7d0; padding: 0.25rem 0.65rem; border-radius: 8px;">
                <span>Click</span>
                <strong style="color: #047857; display: inline-flex; align-items: center; gap: 0.2rem;">
                    <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon></svg>
                    Sell Now
                </strong>
                <span>to deduct stock &amp; record buyer</span>
            </div>
        </div>

        <!-- Unified Items Grid (Phones & Accessories) -->
        <div id="posItemsGrid" class="pos-items-grid">
            @foreach($phones as $phone)
                @php $isSold = in_array(strtolower($phone->status), ['sold']); @endphp
                <div class="pos-item-card item-card {{ $isSold ? 'item-sold' : '' }}" 
                     id="phoneCard{{ $phone->id }}"
                     data-type="phone" 
                     data-id="{{ $phone->id }}" 
                     data-name="{{ $phone->brand }} {{ $phone->model }}" 
                     data-price="{{ $phone->selling_price }}" 
                     data-imei="{{ $phone->imei_1 }}"
                     data-category="Phones">
                    
                    @if($phone->image_url)
                        <img src="{{ $phone->image_url }}" alt="{{ $phone->brand }} {{ $phone->model }}" style="width: 100%; height: 90px; object-fit: cover; border-radius: 8px; margin-bottom: 0.5rem; border: 1px solid var(--surface-border);">
                    @endif

                    <div>
                        <!-- Header: Brand & Availability -->
                        <div class="pos-card-header">
                            <span class="pos-item-brand">{{ $phone->brand }}</span>
                            @if($isSold)
                                <span class="badge-status-sold" id="phoneBadge{{ $phone->id }}">
                                    <span class="status-dot-sold"></span> Sold
                                </span>
                            @else
                                <span class="badge-status-instock" id="phoneBadge{{ $phone->id }}">
                                    <span class="status-dot-green"></span> In Stock
                                </span>
                            @endif
                        </div>

                        <!-- Model Name -->
                        <div class="pos-card-model">{{ $phone->model }}</div>

                        <!-- Clean Outlined Specs Row -->
                        <div class="pos-card-specs">
                            @if($phone->storage)
                                <span class="spec-outline-chip spec-chip-storage">{{ $phone->storage }}</span>
                            @endif
                            @if($phone->color)
                                <span class="spec-outline-chip">{{ $phone->color }}</span>
                            @endif
                            @if($phone->condition)
                                @php
                                    $cond = strtolower(trim($phone->condition));
                                    $condClass = match($cond) {
                                        'new' => 'spec-chip-new',
                                        'refurbished' => 'spec-chip-refurb',
                                        default => 'spec-chip-used',
                                    };
                                @endphp
                                <span class="spec-outline-chip {{ $condClass }}">{{ ucfirst($phone->condition) }}</span>
                            @endif
                        </div>

                        <!-- Outlined Monospace IMEI Row with Click-to-Copy -->
                        <div class="pos-imei-chip" title="Click to copy IMEI" onclick="navigator.clipboard && navigator.clipboard.writeText('{{ $phone->imei_1 }}'); showCopiedToast('IMEI {{ $phone->imei_1 }}')">
                            <span class="pos-imei-label">IMEI</span>
                            <span class="pos-imei-val">{{ $phone->imei_1 }}</span>
                            <svg class="pos-imei-icon" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="2.5"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg>
                        </div>

                        <!-- Buyer Customer Info (Shown on sold phones - Clean outlined box) -->
                        <div id="phoneBuyerBox{{ $phone->id }}" class="phone-buyer-box" style="{{ $isSold && $phone->sale && $phone->sale->customer ? 'display: block;' : 'display: none;' }}">
                            <div class="phone-buyer-header">
                                <div class="phone-buyer-name-row">
                                    <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="#2563eb" stroke-width="2.5"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                                    <span id="phoneBuyerName{{ $phone->id }}">{{ $phone->sale->customer->name ?? '' }}</span>
                                </div>
                                @if($phone->sale)
                                    <span class="phone-buyer-inv">#{{ $phone->sale->invoice_number }}</span>
                                @endif
                            </div>
                            <div class="phone-buyer-contact">
                                <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                                <span id="phoneBuyerPhone{{ $phone->id }}">{{ $phone->sale->customer->phone ?? '' }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Footer: Price & Action -->
                    <div class="pos-item-footer">
                        <div>
                            <span style="font-size: 0.62rem; color: #94a3b8; font-weight: 700; display: block; text-transform: uppercase; letter-spacing: 0.04em;">Price</span>
                            <span class="pos-item-price-val">LKR {{ number_format($phone->selling_price, 2) }}</span>
                        </div>
                        @if($isSold)
                            <span class="btn-out-of-stock">
                                Sold Out
                            </span>
                        @else
                            <button type="button" 
                                    id="phoneSellBtn{{ $phone->id }}"
                                    class="btn-sell-action item-add-btn" 
                                    onclick="openQuickSellModal('phone', {{ $phone->id }}, '{{ addslashes($phone->brand.' '.$phone->model) }} (IMEI: {{ $phone->imei_1 }})', {{ $phone->selling_price }}, 1)">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon></svg>
                                <span>Sell Now</span>
                            </button>
                        @endif
                    </div>
                </div>
            @endforeach

            @foreach($products as $product)
                @php $isOut = $product->stock_quantity <= 0; @endphp
                <div class="pos-item-card item-card {{ $isOut ? 'item-sold' : '' }}" 
                     id="prodCard{{ $product->id }}"
                     data-type="product" 
                     data-id="{{ $product->id }}" 
                     data-name="{{ $product->name }}" 
                     data-price="{{ $product->selling_price }}" 
                     data-barcode="{{ $product->barcode }}"
                     data-category="{{ $product->category->name ?? 'General' }}">
                    
                    @if($product->image_url)
                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" style="width: 100%; height: 90px; object-fit: cover; border-radius: 8px; margin-bottom: 0.5rem; border: 1px solid var(--surface-border);">
                    @endif

                    <div>
                        <div class="pos-card-header">
                            <span class="pos-item-brand">{{ $product->category->name ?? 'Accessory' }}</span>
                            <span class="{{ $isOut ? 'badge-status-sold' : 'badge-status-instock' }}" id="prodStockBadge{{ $product->id }}">
                                @if($isOut)
                                    <span class="status-dot-sold"></span> Out of Stock
                                @else
                                    <span class="status-dot-green"></span> {{ $product->stock_quantity }} units
                                @endif
                            </span>
                        </div>

                        <div class="pos-card-model">{{ $product->name }}</div>

                        <div class="pos-card-specs">
                            <span class="spec-outline-chip">SKU: {{ $product->sku ?? 'N/A' }}</span>
                            @if($product->barcode)
                                <span class="spec-outline-chip">Barcode: {{ $product->barcode }}</span>
                            @endif
                        </div>
                    </div>

                    <div class="pos-item-footer">
                        <div>
                            <span style="font-size: 0.62rem; color: #94a3b8; font-weight: 700; display: block; text-transform: uppercase; letter-spacing: 0.04em;">Price</span>
                            <span class="pos-item-price-val">LKR {{ number_format($product->selling_price, 2) }}</span>
                        </div>
                        @if($isOut)
                            <span class="btn-out-of-stock">
                                Out of Stock
                            </span>
                        @else
                            <button type="button" 
                                    id="prodSellBtn{{ $product->id }}"
                                    class="btn-sell-action item-add-btn" 
                                    onclick="openQuickSellModal('product', {{ $product->id }}, '{{ addslashes($product->name) }}', {{ $product->selling_price }}, {{ $product->stock_quantity }})">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon></svg>
                                <span>Sell Now</span>
                            </button>
                        @endif
                    </div>
                </div>
            @endforeach

            <!-- Empty State Placeholder -->
            <div id="noItemsPlaceholder" style="{{ ($phones->isEmpty() && $products->isEmpty()) ? 'display: block;' : 'display: none;' }} grid-column: 1/-1; text-align: center; color: var(--text-muted); padding: 3.5rem 1rem;">
                <div style="width: 52px; height: 52px; border-radius: 50%; background: #f1f5f9; color: #94a3b8; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 0.75rem;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                </div>
                <div style="font-weight: 700; color: #1e293b; font-size: 0.95rem;">No items found.</div>
                <div style="font-size: 0.8rem; margin-top: 0.35rem; color: #64748b;">Try adjusting your search, tab, or category filter.</div>
            </div>
        </div>
    </div>
</div>

<!-- ==========================================================================
     MODALS
     ========================================================================== -->

<!-- Direct Customer Sale Modal (Quick 1-Click Sell Without Shopping Cart) -->
<div class="modal-backdrop" id="quickSellModal" onclick="if(event.target === this) closeQuickSellModal()">
    <div class="modal-box modal-box-modern">
        <!-- Modern Modal Header -->
        <div class="qs-modal-header">
            <div style="display: flex; align-items: center; gap: 0.65rem;">
                <div class="qs-header-icon">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon></svg>
                </div>
                <div>
                    <h3 style="font-size: 1.05rem; font-weight: 850; color: #0f172a; margin: 0; letter-spacing: -0.01em;">
                        Record Customer Sale
                    </h3>
                    <div style="font-size: 0.72rem; color: #64748b; margin-top: 1px;">Deducts stock immediately and saves buyer details</div>
                </div>
            </div>
            <button type="button" class="qs-close-btn" onclick="closeQuickSellModal()" aria-label="Close modal">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
            </button>
        </div>

        <!-- 2-Step Wizard Progress Indicator -->
        <div class="qs-wizard-steps" id="qsWizardSteps">
            <div class="qs-step-indicator active" id="qsStepIndicator1" onclick="setQsStep(1)" style="cursor: pointer;" title="Step 1: Customer Details">
                <span class="qs-step-num" id="qsStepNum1">1</span>
                <span class="qs-step-label">Customer Details</span>
            </div>
            <div class="qs-step-divider" id="qsStepDivider"></div>
            <div class="qs-step-indicator" id="qsStepIndicator2" onclick="goToQsStep2()" style="cursor: pointer;" title="Step 2: Proceed to Payment">
                <span class="qs-step-num" id="qsStepNum2">2</span>
                <span class="qs-step-label">Payment &amp; Finalize</span>
                <span style="font-size: 0.68rem; background: #ecfdf5; color: #047857; border: 1px solid #86efac; padding: 1px 6px; border-radius: 5px; font-weight: 800;">Pay &rarr;</span>
            </div>
        </div>

        <form id="quickSellForm" onsubmit="submitQuickSell(event)">
            <input type="hidden" id="qsItemType">
            <input type="hidden" id="qsItemId">

            <!-- ================= STEP 1: CUSTOMER & ITEM ================= -->
            <div id="qsStep1Container">
                <!-- Selected Product Hero Card -->
                <div class="qs-product-hero">
                    <div style="display: flex; justify-content: space-between; align-items: center; gap: 0.75rem;">
                        <div style="min-width: 0; flex: 1;">
                            <div style="display: flex; align-items: center; gap: 0.45rem; flex-wrap: wrap;">
                                <span id="qsItemTitle" style="font-weight: 850; color: #0f172a; font-size: 0.95rem; line-height: 1.3;"></span>
                                <span id="qsItemImeiChip" style="display: none;"></span>
                            </div>
                            <div style="font-size: 0.68rem; color: #64748b; margin-top: 2px;">POS Direct Checkout</div>
                        </div>
                        <div style="text-align: right; flex-shrink: 0;">
                            <div style="font-size: 0.62rem; color: #64748b; font-weight: 750; text-transform: uppercase; letter-spacing: 0.03em;">Selling Price</div>
                            <strong id="qsItemPrice" style="font-size: 1.18rem; color: #047857; font-weight: 900; letter-spacing: -0.01em;"></strong>
                        </div>
                    </div>
                </div>

                <!-- Custom Item / Price (when selling without inventory product) -->
                <div id="qsCustomItemBox" style="display: none; margin-bottom: 0.55rem; background: var(--surface-card, #ffffff); border: 1.5px solid var(--surface-border, #e2e8f0); border-radius: 10px; padding: 0.65rem 0.8rem;">
                    <div style="display: grid; grid-template-columns: 1.35fr 1fr; gap: 0.5rem;">
                        <div>
                            <label style="font-size: 0.72rem; font-weight: 800; color: var(--text-body, #334155); margin-bottom: 0.25rem; display: block; text-transform: uppercase; letter-spacing: 0.03em;">Item / Service Name *</label>
                            <input type="text" id="qsCustomName" class="form-control" placeholder="e.g. Tempered Glass / Service" style="height: 34px; border-radius: 8px; font-weight: 650; font-size: 0.85rem;" oninput="document.getElementById('qsItemTitle').innerText = this.value.trim() || 'Custom Sale / Quick Bill'">
                        </div>
                        <div>
                            <label style="font-size: 0.72rem; font-weight: 800; color: var(--text-body, #334155); margin-bottom: 0.25rem; display: block; text-transform: uppercase; letter-spacing: 0.03em;">Unit Price (LKR) *</label>
                            <input type="number" id="qsCustomPrice" class="form-control" min="0" step="0.01" placeholder="0.00" style="height: 34px; border-radius: 8px; font-weight: 750; font-size: 0.875rem;" oninput="currentQsUnitPrice = parseFloat(this.value) || 0; updateQsTotal();">
                        </div>
                    </div>
                </div>

                <!-- Quantity (for accessories / custom items) -->
                <div id="qsQtyRow" style="display: none; margin-bottom: 0.55rem; background: var(--surface-card, #ffffff); border: 1.5px solid var(--surface-border, #e2e8f0); border-radius: 10px; padding: 0.5rem 0.8rem;">
                    <label style="font-size: 0.72rem; font-weight: 800; color: var(--text-body, #334155); margin-bottom: 0.25rem; display: block; text-transform: uppercase; letter-spacing: 0.03em;">Quantity Sold</label>
                    <input type="number" id="qsQuantity" class="form-control" value="1" min="1" style="height: 34px; border-radius: 8px; font-weight: 750; font-size: 0.875rem;" oninput="updateQsTotal()">
                    <div id="qsStockHint" style="font-size: 0.7rem; color: #64748b; margin-top: 2px;"></div>
                </div>

                <!-- Customer Details Inputs Card -->
                <div class="qs-customer-card">
                    <div class="qs-customer-header">
                        <span style="font-size: 0.76rem; font-weight: 850; text-transform: uppercase; color: #1e293b; letter-spacing: 0.04em; display: inline-flex; align-items: center; gap: 0.35rem;">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#4f46e5" stroke-width="2.2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                            <span>Customer Details</span>
                        </span>
                    </div>

                    <div id="qsDirectFields" style="display: flex; flex-direction: column; gap: 0.45rem;">
                        <!-- Row 1: Name and Phone -->
                        <div style="display: grid; grid-template-columns: 1.15fr 1fr; gap: 0.5rem;">
                            <div class="qs-input-field">
                                <label class="qs-input-label" for="qsCustName">
                                    <span>Customer Name</span>
                                </label>
                                <div class="qs-input-wrapper">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                                    <input type="text" id="qsCustName" placeholder="Full Name or Walk-in" oninput="this.classList.remove('input-error')">
                                </div>
                            </div>
                            <div class="qs-input-field">
                                <label class="qs-input-label" for="qsCustPhone">
                                    <span>Contact Phone</span>
                                </label>
                                <div class="qs-input-wrapper">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                                    <input type="text" id="qsCustPhone" placeholder="07XXXXXXXX or Counter" oninput="this.classList.remove('input-error')">
                                </div>
                            </div>
                        </div>

                        <!-- Row 2: NIC and Address -->
                        <div style="display: grid; grid-template-columns: 1fr 1.25fr; gap: 0.5rem;">
                            <div class="qs-input-field">
                                <label class="qs-input-label" for="qsCustNic" style="color: #64748b;">
                                    <span>NIC / National ID</span>
                                </label>
                                <div class="qs-input-wrapper">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="3" y="4" width="18" height="16" rx="2"></rect><line x1="7" y1="8" x2="17" y2="8"></line><line x1="7" y1="12" x2="13" y2="12"></line></svg>
                                    <input type="text" id="qsCustNic" placeholder="NIC Number">
                                </div>
                            </div>
                            <div class="qs-input-field">
                                <label class="qs-input-label" for="qsCustAddress" style="color: #64748b;">
                                    <span>City / Address</span>
                                </label>
                                <div class="qs-input-wrapper">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                                    <input type="text" id="qsCustAddress" placeholder="Address or City">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Step 1 Footer -->
                <div class="qs-modal-footer">
                    <button type="button" class="qs-btn-cancel" onclick="closeQuickSellModal()">Cancel</button>
                    <button type="button" class="qs-btn-confirm" onclick="goToQsStep2()" id="btnGoToStep2" style="min-width: 90px;">
                        <span>Next</span>
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"></polyline></svg>
                    </button>
                </div>
            </div>

            <!-- ================= STEP 2: PAYMENT & CONFIRMATION ================= -->
            <div id="qsStep2Container" style="display: none;">
                <!-- Summary Strip of Selected Product & Customer -->
                <div class="qs-summary-strip">
                    <div style="flex: 1; min-width: 0;">
                        <div style="display: flex; align-items: center; gap: 0.45rem;">
                            <span style="font-size: 0.68rem; font-weight: 850; text-transform: uppercase; color: #047857; letter-spacing: 0.04em; background: #dcfce7; padding: 1px 6px; border-radius: 4px;">Customer</span>
                            <span class="qs-summary-buyer" id="qsSummaryBuyerName">Walk-in Customer</span>
                        </div>
                        <div class="qs-summary-item">
                            <span id="qsSummaryBuyerPhone" style="color: #2563eb; font-weight: 700;"></span>
                            <span style="color: #cbd5e1;">&bull;</span>
                            <span id="qsSummaryItemTitle" style="color: #334155; font-weight: 650; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 200px;"></span>
                        </div>
                    </div>
                    <div style="text-align: right; display: flex; flex-direction: column; align-items: flex-end; gap: 0.25rem;">
                        <div id="qsSummaryItemPrice" style="font-size: 1.15rem; font-weight: 900; color: #047857;"></div>
                        <button type="button" class="qs-summary-edit-btn" onclick="setQsStep(1)" title="Edit Customer Details">
                            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 20h9"></path><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path></svg>
                            <span>Edit Details</span>
                        </button>
                    </div>
                </div>

                <!-- Payment Method Received As -->
                <div style="margin-bottom: 0.65rem;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.35rem;">
                        <label style="font-size: 0.72rem; font-weight: 850; color: #334155; text-transform: uppercase; letter-spacing: 0.04em; margin: 0;">
                            Payment Received As
                        </label>
                        <span style="font-size: 0.68rem; color: #64748b; font-weight: 600;">Immediate Tender</span>
                    </div>
                    <div class="qs-pay-grid">
                        <label class="qs-pay-card active" id="qsPayCard_cash" onclick="selectQsPayment('cash')">
                            <input type="radio" name="qs_payment_method" value="cash" checked style="display: none;">
                            <div class="qs-pay-icon">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="6" width="20" height="12" rx="2"></rect><circle cx="12" cy="12" r="2"></circle><path d="M6 12h.01M18 12h.01"></path></svg>
                            </div>
                            <span class="qs-pay-name">Cash</span>
                            <span class="qs-pay-sub">Cash Register</span>
                            <div class="qs-pay-check">
                                <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            </div>
                        </label>

                        <label class="qs-pay-card" id="qsPayCard_card" onclick="selectQsPayment('card')">
                            <input type="radio" name="qs_payment_method" value="card" style="display: none;">
                            <div class="qs-pay-icon">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"></rect><line x1="1" y1="10" x2="23" y2="10"></line></svg>
                            </div>
                            <span class="qs-pay-name">Card</span>
                            <span class="qs-pay-sub">POS Terminal</span>
                            <div class="qs-pay-check">
                                <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            </div>
                        </label>

                        <label class="qs-pay-card" id="qsPayCard_bank" onclick="selectQsPayment('bank_transfer')">
                            <input type="radio" name="qs_payment_method" value="bank_transfer" style="display: none;">
                            <div class="qs-pay-icon">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="21" x2="21" y2="21"></line><line x1="3" y1="10" x2="21" y2="10"></line><polyline points="5 6 12 3 19 6"></polyline><line x1="4" y1="10" x2="4" y2="21"></line><line x1="20" y1="10" x2="20" y2="21"></line></svg>
                            </div>
                            <span class="qs-pay-name">Bank</span>
                            <span class="qs-pay-sub">Direct Transfer</span>
                            <div class="qs-pay-check">
                                <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Cash Tender & Change Calculator (Shown for Cash) -->
                <div class="qs-cash-calculator" id="qsCashCalculator">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.35rem;">
                        <label for="qsCashTendered" style="font-size: 0.72rem; font-weight: 800; color: #334155; text-transform: uppercase; letter-spacing: 0.03em; margin: 0; display: inline-flex; align-items: center; gap: 0.3rem;">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="2" y="6" width="20" height="12" rx="2"></rect><circle cx="12" cy="12" r="2"></circle></svg>
                            <span>Amount Tendered / Paid (LKR)</span>
                        </label>
                        <div id="qsCashChangeDisplay" style="font-size: 0.78rem; font-weight: 800;"></div>
                    </div>
                    <div class="qs-input-wrapper">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 1v22M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
                        <input type="number" id="qsCashTendered" step="0.01" min="0" placeholder="0.00" oninput="calculateQsChange()">
                    </div>
                    <div class="qs-quick-pills">
                        <button type="button" class="qs-quick-pill" onclick="setCashTenderQuick('exact')">Exact Amount</button>
                        <button type="button" class="qs-quick-pill" onclick="setCashTenderQuick(500)">Round 500</button>
                        <button type="button" class="qs-quick-pill" onclick="setCashTenderQuick(1000)">Round 1,000</button>
                        <button type="button" class="qs-quick-pill" onclick="setCashTenderQuick(5000)">Round 5,000</button>
                    </div>
                </div>

                <!-- Card Payment & POS Terminal Details (Shown for Card) -->
                <div id="qsCardPaymentSection" style="display: none; background: #ffffff; border: 1.5px solid #e2e8f0; border-radius: 12px; padding: 0.75rem 0.9rem; margin-top: 0.65rem; box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.6rem; padding-bottom: 0.45rem; border-bottom: 1px solid #f1f5f9;">
                        <div style="display: flex; align-items: center; gap: 0.45rem;">
                            <div style="width: 26px; height: 26px; border-radius: 7px; background: linear-gradient(135deg, #ecfdf5 0%, #d1fae5 100%); color: #059669; display: flex; align-items: center; justify-content: center; box-shadow: 0 1px 2px rgba(5, 150, 105, 0.15);">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"></rect><line x1="1" y1="10" x2="23" y2="10"></line></svg>
                            </div>
                            <div>
                                <div style="font-size: 0.78rem; font-weight: 800; color: #0f172a; line-height: 1.2;">Card POS Terminal</div>
                                <div style="font-size: 0.66rem; color: #64748b; font-weight: 500;">Swipe, Chip or Contactless Tap</div>
                            </div>
                        </div>
                        <span style="font-size: 0.67rem; font-weight: 700; color: #047857; background: #ecfdf5; padding: 3px 8px; border-radius: 9999px; border: 1px solid #a7f3d0; display: inline-flex; align-items: center; gap: 0.3rem;">
                            <span style="width: 6px; height: 6px; border-radius: 50%; background: #10b981; display: inline-block;"></span>
                            Terminal Ready
                        </span>
                    </div>

                    <!-- Card Brand Quick Selector -->
                    <div style="margin-bottom: 0.55rem;">
                        <label style="font-size: 0.7rem; font-weight: 750; color: #475569; display: flex; justify-content: space-between; margin-bottom: 0.25rem;">
                            <span>Card Network</span>
                            <span style="font-size: 0.63rem; color: #94a3b8; font-weight: 500;">Select network</span>
                        </label>
                        <div style="display: flex; gap: 0.35rem; flex-wrap: wrap;">
                            <button type="button" class="qs-card-brand-btn active" data-brand="Visa" onclick="selectQsCardBrand('Visa')">
                                <span style="font-weight: 900; color: #1e40af; letter-spacing: -0.02em;">VISA</span>
                            </button>
                            <button type="button" class="qs-card-brand-btn" data-brand="Mastercard" onclick="selectQsCardBrand('Mastercard')">
                                <span style="display: inline-flex; align-items: center; margin-right: 2px;"><span style="width: 8px; height: 8px; border-radius: 50%; background: #eb001b; display: inline-block;"></span><span style="width: 8px; height: 8px; border-radius: 50%; background: #f79e1b; display: inline-block; margin-left: -3px;"></span></span> Mastercard
                            </button>
                            <button type="button" class="qs-card-brand-btn" data-brand="LankaPay" onclick="selectQsCardBrand('LankaPay')">
                                <span style="font-weight: 800; color: #0d9488;">LankaPay</span>
                            </button>
                            <button type="button" class="qs-card-brand-btn" data-brand="Amex" onclick="selectQsCardBrand('Amex')">
                                <span style="font-weight: 800; color: #0284c7;">AMEX</span>
                            </button>
                        </div>
                        <input type="hidden" id="qsCardBrand" value="Visa">
                    </div>

                    <!-- Row with Approval Code & Card Last 4 Digits -->
                    <div style="display: grid; grid-template-columns: 1.25fr 1fr; gap: 0.55rem; margin-bottom: 0.55rem;">
                        <div class="qs-input-field">
                            <label class="qs-input-label" for="qsCardApprRef" style="color: #475569; font-size: 0.7rem; font-weight: 750; margin-bottom: 0.2rem; display: flex; justify-content: space-between;">
                                <span>Auth / Approval Code</span>
                                <span style="font-size: 0.63rem; color: #94a3b8; font-weight: 500;">Slip trace</span>
                            </label>
                            <div class="qs-input-wrapper">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
                                <input type="text" id="qsCardApprRef" placeholder="e.g. 648291 / Trace 102" style="font-family: 'JetBrains Mono', monospace; font-size: 0.8125rem;">
                            </div>
                        </div>
                        <div class="qs-input-field">
                            <label class="qs-input-label" for="qsCardLast4" style="color: #475569; font-size: 0.7rem; font-weight: 750; margin-bottom: 0.2rem; display: flex; justify-content: space-between;">
                                <span>Last 4 Digits</span>
                                <span style="font-size: 0.63rem; color: #94a3b8; font-weight: 500;">Card no.</span>
                            </label>
                            <div class="qs-input-wrapper">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"></rect><line x1="1" y1="10" x2="23" y2="10"></line></svg>
                                <input type="text" id="qsCardLast4" maxlength="4" placeholder="•••• 4321" style="font-family: 'JetBrains Mono', monospace; font-size: 0.8125rem; letter-spacing: 0.05em;" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 4)">
                            </div>
                        </div>
                    </div>

                    <!-- Direct Terminal Sale Reassurance Banner (Replacing slip upload) -->
                    <div style="display: flex; align-items: center; gap: 0.5rem; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 0.45rem 0.65rem;">
                        <div style="width: 20px; height: 20px; border-radius: 50%; background: #ecfdf5; color: #059669; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg>
                        </div>
                        <div style="font-size: 0.71rem; color: #475569; line-height: 1.35;">
                            <span style="font-weight: 750; color: #0f172a;">Counter Payment:</span> Swipe or tap card on the terminal to process payment. Slip upload is not required.
                        </div>
                    </div>
                </div>

                <!-- Bank Transfer Details & Deposit Slip Upload (Shown for Bank) -->
                <div id="qsBankTransferSection" style="display: none; background: #ffffff; border: 1.5px solid #e2e8f0; border-radius: 12px; padding: 0.75rem 0.9rem; margin-top: 0.65rem; box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.6rem; padding-bottom: 0.45rem; border-bottom: 1px solid #f1f5f9;">
                        <div style="display: flex; align-items: center; gap: 0.45rem;">
                            <div style="width: 26px; height: 26px; border-radius: 7px; background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%); color: #2563eb; display: flex; align-items: center; justify-content: center; box-shadow: 0 1px 2px rgba(37, 99, 235, 0.15);">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><line x1="3" y1="21" x2="21" y2="21"></line><line x1="3" y1="10" x2="21" y2="10"></line><polyline points="5 6 12 3 19 6"></polyline><line x1="4" y1="10" x2="4" y2="21"></line><line x1="20" y1="10" x2="20" y2="21"></line></svg>
                            </div>
                            <div>
                                <div style="font-size: 0.78rem; font-weight: 800; color: #0f172a; line-height: 1.2;">Bank Transfer &amp; Deposit</div>
                                <div style="font-size: 0.66rem; color: #64748b; font-weight: 500;">Direct Deposit / Online Transfer</div>
                            </div>
                        </div>
                        <span style="font-size: 0.67rem; font-weight: 700; color: #2563eb; background: #eff6ff; padding: 3px 8px; border-radius: 9999px; border: 1px solid #bfdbfe;">
                            Direct Bank Deposit
                        </span>
                    </div>

                    <!-- Reference Number -->
                    <div class="qs-input-field" style="margin-bottom: 0.55rem;">
                        <label class="qs-input-label" for="qsBankRef" style="color: #475569; font-size: 0.7rem; font-weight: 750; margin-bottom: 0.2rem; display: flex; justify-content: space-between;">
                            <span>Bank Reference / Transaction ID</span>
                            <span style="font-size: 0.63rem; color: #94a3b8; font-weight: 500;">Payer ref / Slip ID</span>
                        </label>
                        <div class="qs-input-wrapper">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
                            <input type="text" id="qsBankRef" placeholder="e.g. TXN-984726, Slip No, Payer Name" style="font-family: 'JetBrains Mono', monospace; font-size: 0.8125rem;">
                        </div>
                    </div>

                    <!-- Slip File Upload -->
                    <div>
                        <label style="font-size: 0.7rem; font-weight: 750; color: #475569; display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.2rem;">
                            <span>Upload Bank Transfer Slip (Photo / PDF)</span>
                            <span style="font-size: 0.65rem; color: #94a3b8; font-weight: 500;">JPG, PNG, PDF up to 5MB</span>
                        </label>

                        <!-- Upload Drop Box -->
                        <div id="qsBankSlipDropzone" style="background: #ffffff; border: 1.5px dashed #94a3b8; border-radius: 8px; padding: 0.6rem; text-align: center; cursor: pointer; transition: all 0.2s ease; position: relative;" onclick="document.getElementById('qsBankSlipInput').click()">
                            <input type="file" id="qsBankSlipInput" accept="image/png,image/jpeg,image/webp,application/pdf" style="display: none;" onchange="handleQsBankSlipSelected(this)">
                            
                            <div id="qsBankSlipPlaceholder" style="display: flex; flex-direction: column; align-items: center; gap: 0.2rem;">
                                <div style="width: 30px; height: 30px; border-radius: 50%; background: #eff6ff; color: #2563eb; display: flex; align-items: center; justify-content: center;">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="17 8 12 3 7 8"></polyline><line x1="12" y1="3" x2="12" y2="15"></line></svg>
                                </div>
                                <div style="font-size: 0.78rem; font-weight: 700; color: #1e293b;">Click to upload customer bank slip</div>
                                <div style="font-size: 0.68rem; color: #64748b;">Or drag &amp; drop bank deposit receipt / transfer screenshot</div>
                            </div>

                            <!-- Preview (shown once selected) -->
                            <div id="qsBankSlipPreview" style="display: none; align-items: center; justify-content: space-between; gap: 0.65rem; text-align: left;">
                                <div style="display: flex; align-items: center; gap: 0.55rem; min-width: 0;">
                                    <img id="qsBankSlipImg" src="" alt="Slip Preview" style="width: 42px; height: 42px; object-fit: cover; border-radius: 6px; border: 1px solid #cbd5e1; display: none;">
                                    <div id="qsBankSlipPdfIcon" style="width: 42px; height: 42px; border-radius: 6px; background: #fee2e2; color: #dc2626; display: none; align-items: center; justify-content: center; font-weight: 800; font-size: 0.72rem; flex-shrink: 0;">
                                        PDF
                                    </div>
                                    <div style="min-width: 0;">
                                        <div id="qsBankSlipFileName" style="font-size: 0.78rem; font-weight: 700; color: #0f172a; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;"></div>
                                        <div id="qsBankSlipFileSize" style="font-size: 0.68rem; color: #10b981; font-weight: 600;">✓ Ready to attach to sale</div>
                                    </div>
                                </div>
                                <button type="button" onclick="event.stopPropagation(); clearQsBankSlip();" class="btn btn-sm" style="background: #fee2e2; color: #dc2626; border: 1px solid #fecaca; border-radius: 5px; padding: 0.2rem 0.5rem; font-size: 0.7rem; font-weight: 700; cursor: pointer;">
                                    Remove
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Step 2 Footer Buttons -->
                <div class="qs-modal-footer">
                    <button type="button" class="qs-btn-cancel" onclick="setQsStep(1)">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="15 18 9 12 15 6"></polyline></svg>
                        <span>Back</span>
                    </button>
                    <button type="submit" id="btnConfirmQuickSell" class="qs-btn-confirm" style="flex: 1; height: 38px; font-size: 0.875rem;">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg>
                        <span>Complete</span>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Camera Barcode Scanner Modal -->
<div class="modal-backdrop" id="barcodeScannerModal">
    <div class="modal-box" style="max-width: 480px; border-radius: 18px; overflow: hidden;">
        <div class="modal-header">
            <h3 style="display: flex; align-items: center; gap: 0.5rem;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#6366f1" stroke-width="2.2"><path d="M3 7V5a2 2 0 0 1 2-2h2"></path><path d="M17 3h2a2 2 0 0 1 2 2v2"></path><path d="M21 17v2a2 2 0 0 1-2 2h-2"></path><path d="M7 21H5a2 2 0 0 1-2-2v-2"></path><line x1="7" y1="12" x2="17" y2="12"></line></svg>
                <span>Barcode / IMEI Camera Scanner</span>
            </h3>
            <button type="button" class="modal-close" onclick="closeBarcodeScannerModal()">&times;</button>
        </div>
        <div class="modal-body" style="padding: 1rem 1.25rem;">
            <div style="display: flex; align-items: center; justify-content: space-between; gap: 0.5rem; margin-bottom: 0.6rem;">
                <select id="scannerCameraSelect" class="form-control" style="display: none; height: 32px; font-size: 0.78rem; padding: 0.2rem 0.5rem;" onchange="switchScannerCamera(this.value)"></select>
                <label class="btn btn-secondary btn-sm" style="margin: 0; cursor: pointer; white-space: nowrap; font-size: 0.75rem;">
                    Scan Image
                    <input type="file" id="scannerFileInput" accept="image/*" style="display: none;" onchange="scanBarcodeFromFile(this)">
                </label>
            </div>
            <div id="qrScannerReader" style="width: 100%; border-radius: 12px; overflow: hidden; background: #050814; border: 1.5px solid var(--surface-border); min-height: 260px;"></div>
            <div id="scannerStatusMsg" style="margin-top: 0.75rem; font-size: 0.8rem; color: var(--text-muted); text-align: center;">
                Point your camera at a QR code, barcode, or IMEI sticker.
            </div>
            <div style="margin-top: 0.75rem; display: flex; gap: 0.5rem;">
                <input type="text" id="manualScanInput" class="form-control" placeholder="Or type / scan with USB scanner and press Enter..." onkeydown="if(event.key==='Enter'){ event.preventDefault(); applyScannedCode(this.value); }">
                <button type="button" class="btn btn-primary btn-sm" onclick="applyScannedCode(document.getElementById('manualScanInput').value)">Find</button>
            </div>
        </div>
        <div style="padding: 0.85rem 1.25rem; border-top: 1px solid var(--surface-border); display: flex; justify-content: flex-end;">
            <button type="button" class="btn btn-secondary" onclick="closeBarcodeScannerModal()">Close</button>
        </div>
    </div>
</div>

<!-- Receipt Modal -->
<div class="modal-backdrop" id="receiptModal">
    <div class="modal-box" style="max-width: 480px; font-family: 'JetBrains Mono', monospace; border-radius: 20px; overflow: hidden; box-shadow: 0 25px 60px -15px rgba(15, 23, 42, 0.25); border: 1px solid #e2e8f0;">
        <div style="display: flex; justify-content: space-between; align-items: center; padding: 1.15rem 1.4rem; border-bottom: 1px solid #f1f5f9; background: #ffffff;">
            <div style="display: flex; align-items: center; gap: 0.65rem;">
                <div style="width: 36px; height: 36px; border-radius: 10px; background: #ecfdf5; border: 1px solid #a7f3d0; color: #059669; display: flex; align-items: center; justify-content: center;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line></svg>
                </div>
                <div>
                    <h3 style="font-weight: 850; font-size: 1.05rem; color: #0f172a; margin: 0;">Official POS Receipt</h3>
                    <div style="font-size: 0.72rem; color: #64748b;">Instant printed customer receipt &amp; ledger proof</div>
                </div>
            </div>
            <button class="qs-close-btn" onclick="closeModal('receiptModal')" aria-label="Close modal">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
            </button>
        </div>
        <div class="modal-body" id="receiptContent" style="font-size: 0.8125rem; padding: 1.25rem 1.4rem; background: #ffffff;">
            <!-- Dynamic Receipt populated by JS -->
        </div>
        <div style="padding: 1rem 1.4rem; border-top: 1px solid #f1f5f9; display: flex; gap: 0.65rem; background: #f8fafc;">
            <a href="#" id="receiptFullViewBtn" target="_blank" class="qs-btn-cancel" style="font-size: 0.8rem; display: inline-flex; align-items: center; text-decoration: none; padding: 0 0.95rem;">
                View Full Invoice
            </a>
            <button class="qs-btn-confirm" style="flex: 1; height: 42px;" onclick="printPosReceipt()">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="6 9 6 2 18 2 18 9"></polyline><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path><rect x="6" y="14" width="12" height="8"></rect></svg>
                <span>Print Receipt</span>
            </button>
            <button class="qs-btn-cancel" onclick="closeModal('receiptModal')" style="padding: 0 1rem;">Done</button>
        </div>
    </div>
</div>

<!-- Recent Sales Modal -->
<div class="modal-backdrop" id="recentSalesModal">
    <div class="modal-box" style="max-width: 780px; border-radius: 16px;">
        <div class="modal-header">
            <h3 style="font-weight: 850; display: flex; align-items: center; gap: 0.5rem; font-size: 1.1rem;">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                <span>Recent Invoices &amp; Buyer Log</span>
            </h3>
            <button class="modal-close" onclick="closeModal('recentSalesModal')">&times;</button>
        </div>
        <div class="modal-body" style="padding: 0;">
            <div class="table-responsive" style="max-height: 460px; overflow-y: auto;">
                <table class="data-table" style="margin: 0;">
                    <thead>
                        <tr>
                            <th>Invoice #</th>
                            <th>Time</th>
                            <th>Buying Customer</th>
                            <th>Items &amp; IMEI</th>
                            <th>Total</th>
                            <th style="text-align: right;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentSales as $sale)
                        <tr>
                            <td>
                                <strong style="color: #4f46e5; font-family: 'JetBrains Mono', monospace; font-size: 0.8125rem; background: #eef2ff; padding: 3px 7px; border-radius: 6px; border: 1px solid #c7d2fe;">
                                    #{{ $sale->invoice_number }}
                                </strong>
                            </td>
                            <td style="font-size: 0.75rem; color: var(--text-muted); white-space: nowrap;">
                                {{ \Carbon\Carbon::parse($sale->created_at)->format('h:i A') }}
                            </td>
                            <td>
                                @if($sale->customer)
                                    <div style="font-size: 0.85rem; font-weight: 800; color: #0f172a;">{{ $sale->customer->name }}</div>
                                    <div style="font-size: 0.75rem; color: #2563eb; font-weight: 600; display: inline-flex; align-items: center; gap: 0.25rem;">
                                        <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                                        <span>{{ $sale->customer->phone }}</span>
                                    </div>
                                    @if($sale->customer->nic)
                                        <div style="font-size: 0.7rem; color: #64748b;">ID: {{ $sale->customer->nic }}</div>
                                    @endif
                                @else
                                    <span style="color: #64748b; font-size: 0.8rem;">Walk-in Customer</span>
                                @endif
                            </td>
                            <td>
                                <div style="font-size: 0.8125rem; max-width: 280px;">
                                    @foreach($sale->items as $it)
                                        <div style="margin-bottom: 2px;">
                                            <span style="font-weight: 650; color: #0f172a;">{{ $it->item_name }}</span>
                                            @if($it->phoneDevice)
                                                <span class="badge" style="background: #e0f2fe; color: #0284c7; font-size: 0.65rem; font-family: 'JetBrains Mono', monospace; padding: 1px 5px; border-radius: 4px;">
                                                    IMEI: {{ $it->phoneDevice->imei_1 }}
                                                </span>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            </td>
                            <td>
                                <strong style="color: #047857; font-size: 0.875rem;">LKR {{ number_format($sale->total_amount, 2) }}</strong>
                                <div style="font-size: 0.7rem; color: #64748b; text-transform: uppercase;">{{ $sale->payment_method }}</div>
                                @if($sale->bank_slip_url)
                                    <div style="margin-top: 2px;">
                                        <a href="{{ $sale->bank_slip_url }}" target="_blank" style="font-size: 0.68rem; color: #2563eb; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 0.2rem;">
                                            <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M21.44 11.05l-9.19 9.19a6 6 0 0 1-8.49-8.49l9.19-9.19a4 4 0 0 1 5.66 5.66l-9.2 9.19a2 2 0 0 1-2.83-2.83l8.49-8.48"></path></svg>
                                            <span>Slip</span>
                                        </a>
                                    </div>
                                @endif
                            </td>
                            <td style="text-align: right; white-space: nowrap;">
                                <button type="button" onclick="closeModal('recentSalesModal'); openSaleReceipt({{ $sale->id }});" class="btn btn-secondary btn-sm" style="padding: 0.3rem 0.65rem; font-size: 0.75rem; border-radius: 6px; font-weight: 650; cursor: pointer; display: inline-flex; align-items: center; gap: 0.35rem;">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line></svg>
                                    <span>View Receipt</span>
                                </button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" style="text-align: center; color: var(--text-muted); padding: 3rem;">
                                No recent sales transactions found today.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div style="padding: 1rem 1.5rem; border-top: 1px solid var(--surface-border); display: flex; justify-content: space-between; align-items: center; background: #fafbfc; border-radius: 0 0 16px 16px;">
            <a href="{{ route('shop.sales') }}" class="btn btn-secondary btn-sm" style="border-radius: 8px; font-weight: 650;">View Full Sales Directory</a>
            <button type="button" class="btn btn-primary btn-sm" onclick="closeModal('recentSalesModal')" style="border-radius: 8px; font-weight: 700;">Close</button>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // In-memory map of sales records for instant receipt popup
    const salesMap = {};
    @foreach($recentSales as $sale)
        salesMap[{{ $sale->id }}] = @json($sale);
    @endforeach

    async function openSaleReceipt(saleId) {
        if (salesMap[saleId]) {
            showReceipt(salesMap[saleId]);
            return;
        }
        try {
            const res = await fetch(`/shop/sales/${saleId}`, {
                headers: { 
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
            if (res.ok) {
                const sale = await res.json();
                salesMap[sale.id] = sale;
                showReceipt(sale);
            } else {
                window.open(`/shop/sales/${saleId}`, '_blank');
            }
        } catch (err) {
            window.open(`/shop/sales/${saleId}`, '_blank');
        }
    }

    let currentTab = 'all'; // 'all' | 'phones' | 'products'
    let currentStockFilter = 'all'; // 'all' | 'instock' | 'sold'

    function switchTab(tab, el) {
        currentTab = tab;
        document.querySelectorAll('.pos-tabs .pos-tab').forEach(t => t.classList.remove('active'));
        if (el) el.classList.add('active');

        const pillSoldText = document.getElementById('pillSoldText');
        if (pillSoldText) {
            if (tab === 'phones') {
                pillSoldText.innerHTML = 'Sold Archive (<span id="soldPhonesCount">0</span>)';
            } else if (tab === 'products') {
                pillSoldText.innerHTML = 'Out of Stock (<span id="soldPhonesCount">0</span>)';
            } else {
                pillSoldText.innerHTML = 'Sold / Out (<span id="soldPhonesCount">0</span>)';
            }
        }

        updateStockCounts();
        filterItems();
    }

    function filterByStockStatus(status, btn) {
        currentStockFilter = status;
        document.querySelectorAll('#phonesFilterPills .filter-pill').forEach(p => {
            p.classList.remove('active', 'active-instock', 'active-sold');
        });
        if (status === 'all') {
            btn.classList.add('active');
        } else if (status === 'instock') {
            btn.classList.add('active-instock');
        } else if (status === 'sold') {
            btn.classList.add('active-sold');
        }
        filterItems();
    }

    function filterItems() {
        const query = (document.getElementById('searchInput').value || '').toLowerCase().trim();
        const cat = (document.getElementById('categoryFilter').value || '').toLowerCase().trim();

        let visibleCount = 0;

        document.querySelectorAll('.item-card').forEach(card => {
            const type = card.dataset.type || '';
            const name = (card.dataset.name || '').toLowerCase();
            const imei = (card.dataset.imei || '').toLowerCase();
            const barcode = (card.dataset.barcode || '').toLowerCase();
            const category = (card.dataset.category || '').toLowerCase();
            const isSold = card.classList.contains('item-sold');

            const matchesTab = (currentTab === 'all') || 
                               (currentTab === 'phones' && type === 'phone') || 
                               (currentTab === 'products' && type === 'product');

            const matchesQuery = !query || name.includes(query) || imei.includes(query) || barcode.includes(query);
            const matchesCat = !cat || category.includes(cat);

            let matchesStatus = true;
            if (currentStockFilter === 'instock') {
                matchesStatus = !isSold;
            } else if (currentStockFilter === 'sold') {
                matchesStatus = isSold;
            }

            const isVisible = matchesTab && matchesQuery && matchesCat && matchesStatus;
            card.style.display = isVisible ? 'flex' : 'none';

            if (isVisible) visibleCount++;
        });

        const noItems = document.getElementById('noItemsPlaceholder');
        if (noItems) {
            noItems.style.display = (visibleCount === 0) ? 'block' : 'none';
        }
    }

    function updateStockCounts() {
        let targetCards;
        if (currentTab === 'phones') {
            targetCards = document.querySelectorAll('.item-card[data-type="phone"]');
        } else if (currentTab === 'products') {
            targetCards = document.querySelectorAll('.item-card[data-type="product"]');
        } else {
            targetCards = document.querySelectorAll('.item-card');
        }

        let total = targetCards.length;
        let sold = 0;
        targetCards.forEach(c => {
            if (c.classList.contains('item-sold')) sold++;
        });
        let inStock = total - sold;

        const elTotal = document.getElementById('allPhonesCount');
        const elInStock = document.getElementById('inStockPhonesCount');
        const elSold = document.getElementById('soldPhonesCount');

        if (elTotal) elTotal.innerText = total;
        if (elInStock) elInStock.innerText = inStock;
        if (elSold) elSold.innerText = sold;
    }

    function showCopiedToast(text) {
        let toast = document.getElementById('posCopiedToast');
        if (!toast) {
            toast = document.createElement('div');
            toast.id = 'posCopiedToast';
            toast.style.cssText = 'position: fixed; bottom: 30px; right: 30px; z-index: 9999; background: #0f172a; color: #ffffff; padding: 0.65rem 1rem; border-radius: 10px; font-size: 0.8rem; font-weight: 700; box-shadow: 0 10px 25px rgba(0,0,0,0.25); display: flex; align-items: center; gap: 0.5rem; transition: all 0.25s ease; opacity: 0; transform: translateY(10px); pointer-events: none;';
            document.body.appendChild(toast);
        }
        toast.innerHTML = `<span style="color: #38bdf8;">✓ Copied:</span> <span>${text}</span>`;
        toast.style.opacity = '1';
        toast.style.transform = 'translateY(0)';
        setTimeout(() => {
            toast.style.opacity = '0';
            toast.style.transform = 'translateY(10px)';
        }, 1800);
    }

    let currentQsUnitPrice = 0;
    let currentQsMaxStock = 1;
    let currentQsStep = 1;

    function setQsStep(step) {
        currentQsStep = step;
        const step1Container = document.getElementById('qsStep1Container');
        const step2Container = document.getElementById('qsStep2Container');
        const ind1 = document.getElementById('qsStepIndicator1');
        const ind2 = document.getElementById('qsStepIndicator2');
        const num1 = document.getElementById('qsStepNum1');
        const divider = document.getElementById('qsStepDivider');

        if (step === 2) {
            if (step1Container) step1Container.style.display = 'none';
            if (step2Container) step2Container.style.display = 'block';

            if (ind1) {
                ind1.classList.remove('active');
                ind1.classList.add('completed');
            }
            if (num1) {
                num1.innerHTML = '<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg>';
            }
            if (divider) divider.classList.add('active');
            if (ind2) {
                ind2.classList.add('active');
            }

            // Sync Summary
            const custName = (document.getElementById('qsCustName')?.value || '').trim() || 'Walk-in Customer';
            const custPhone = (document.getElementById('qsCustPhone')?.value || '').trim() || 'Counter';
            const title = document.getElementById('qsItemTitle')?.innerText || '';
            const price = document.getElementById('qsItemPrice')?.innerText || '';

            const sumBuyer = document.getElementById('qsSummaryBuyerName');
            const sumPhone = document.getElementById('qsSummaryBuyerPhone');
            const sumTitle = document.getElementById('qsSummaryItemTitle');
            const sumPrice = document.getElementById('qsSummaryItemPrice');

            if (sumBuyer) sumBuyer.innerText = custName;
            if (sumPhone) sumPhone.innerText = custPhone;
            if (sumTitle) sumTitle.innerText = title;
            if (sumPrice) sumPrice.innerText = price;

            // Initialize cash tender calculator with total
            const qty = parseInt(document.getElementById('qsQuantity')?.value) || 1;
            const total = currentQsUnitPrice * qty;
            const cashTenderInp = document.getElementById('qsCashTendered');
            if (cashTenderInp && (!cashTenderInp.value || parseFloat(cashTenderInp.value) <= 0)) {
                cashTenderInp.value = total.toFixed(2);
            }
            calculateQsChange();
        } else {
            if (step1Container) step1Container.style.display = 'block';
            if (step2Container) step2Container.style.display = 'none';

            if (ind1) {
                ind1.classList.add('active');
                ind1.classList.remove('completed');
            }
            if (num1) {
                num1.innerHTML = '1';
            }
            if (divider) divider.classList.remove('active');
            if (ind2) {
                ind2.classList.remove('active', 'completed');
            }

            setTimeout(() => document.getElementById('qsCustName')?.focus(), 100);
        }
    }


    function goToQsStep2() {
        const nameInp = document.getElementById('qsCustName');
        const phoneInp = document.getElementById('qsCustPhone');

        // Automatically default to Walk-in Customer if left blank so payment is never blocked
        if (nameInp && !nameInp.value.trim()) {
            nameInp.value = 'Walk-in Customer';
        }
        if (phoneInp && !phoneInp.value.trim()) {
            phoneInp.value = 'Counter';
        }

        if (nameInp) nameInp.classList.remove('input-error');
        if (phoneInp) phoneInp.classList.remove('input-error');

        setQsStep(2);
    }

    function selectQsPayment(method) {
        document.querySelectorAll('.qs-pay-card').forEach(card => card.classList.remove('active'));
        const activeCard = document.getElementById('qsPayCard_' + (method === 'bank_transfer' ? 'bank' : method));
        if (activeCard) {
            activeCard.classList.add('active');
            const radio = activeCard.querySelector('input[type="radio"]');
            if (radio) radio.checked = true;
        }

        const cashCalc = document.getElementById('qsCashCalculator');
        if (cashCalc) {
            cashCalc.style.display = (method === 'cash') ? 'block' : 'none';
        }

        const cardSec = document.getElementById('qsCardPaymentSection');
        if (cardSec) {
            cardSec.style.display = (method === 'card') ? 'block' : 'none';
        }

        const bankSec = document.getElementById('qsBankTransferSection');
        if (bankSec) {
            bankSec.style.display = (method === 'bank_transfer') ? 'block' : 'none';
        }
    }

    function selectQsCardBrand(brand) {
        const brandInp = document.getElementById('qsCardBrand');
        if (brandInp) brandInp.value = brand;
        document.querySelectorAll('.qs-card-brand-btn').forEach(btn => {
            if (btn.getAttribute('data-brand') === brand) {
                btn.classList.add('active');
            } else {
                btn.classList.remove('active');
            }
        });
    }

    function clearQsCardSlip() {
        const input = document.getElementById('qsCardSlipInput');
        if (input) input.value = '';
    }

    function calculateQsChange() {
        const qty = parseInt(document.getElementById('qsQuantity')?.value) || 1;
        const total = currentQsUnitPrice * qty;
        const tenderInp = document.getElementById('qsCashTendered');
        const tenderVal = parseFloat(tenderInp?.value) || 0;
        const change = tenderVal - total;
        const display = document.getElementById('qsCashChangeDisplay');
        if (!display) return;

        if (tenderVal <= 0) {
            display.innerHTML = '';
        } else if (change >= 0) {
            display.innerHTML = `<span style="color: #047857; font-weight: 800;">Change: LKR ${change.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2})}</span>`;
        } else {
            display.innerHTML = `<span style="color: #dc2626; font-weight: 800;">Short: LKR ${Math.abs(change).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2})}</span>`;
        }
    }

    function setCashTenderQuick(type) {
        const qty = parseInt(document.getElementById('qsQuantity')?.value) || 1;
        const total = currentQsUnitPrice * qty;
        let tendered = total;
        if (type === 'exact') tendered = total;
        else if (type === 500) tendered = Math.ceil(total / 500) * 500;
        else if (type === 1000) tendered = Math.ceil(total / 1000) * 1000;
        else if (type === 5000) tendered = Math.ceil(total / 5000) * 5000;
        if (tendered < total) tendered = total;

        const tenderInp = document.getElementById('qsCashTendered');
        if (tenderInp) {
            tenderInp.value = tendered.toFixed(2);
            calculateQsChange();
        }
    }

    function openQuickSellModal(type, id, title, price, maxQty) {
        document.getElementById('qsItemType').value = type;
        document.getElementById('qsItemId').value = id;
        
        // Format title and IMEI pill cleanly
        const titleEl = document.getElementById('qsItemTitle');
        const imeiChip = document.getElementById('qsItemImeiChip');
        const imeiMatch = title.match(/\(IMEI:\s*([^)]+)\)/i);
        if (imeiMatch) {
            const cleanTitle = title.replace(/\(IMEI:[^)]+\)/i, '').trim();
            titleEl.innerText = cleanTitle;
            imeiChip.style.display = 'inline-flex';
            imeiChip.innerHTML = `
                <span style="font-family: 'JetBrains Mono', monospace; font-size: 0.7rem; background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; padding: 1px 6px; border-radius: 5px; font-weight: 750; display: inline-flex; align-items: center; gap: 0.25rem;">
                    <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="5" y="2" width="14" height="20" rx="2"></rect><line x1="12" y1="18" x2="12.01" y2="18"></line></svg>
                    <span>IMEI: ${imeiMatch[1]}</span>
                </span>
            `;
        } else {
            titleEl.innerText = title;
            imeiChip.style.display = 'none';
            imeiChip.innerHTML = '';
        }

        currentQsUnitPrice = parseFloat(price);
        currentQsMaxStock = maxQty;

        const customBox = document.getElementById('qsCustomItemBox');
        const customNameInp = document.getElementById('qsCustomName');
        const customPriceInp = document.getElementById('qsCustomPrice');
        if (customBox) {
            customBox.style.display = type === 'custom' ? 'block' : 'none';
        }
        if (customNameInp) customNameInp.value = '';
        if (customPriceInp) customPriceInp.value = '';

        const qtyRow = document.getElementById('qsQtyRow');
        const qtyInp = document.getElementById('qsQuantity');
        if (type === 'custom') {
            qtyRow.style.display = 'block';
            qtyInp.removeAttribute('max');
            qtyInp.value = 1;
            document.getElementById('qsStockHint').innerText = 'Custom item / service — no inventory product required.';
        } else if (type === 'product' && maxQty > 1) {
            qtyRow.style.display = 'block';
            qtyInp.max = maxQty;
            qtyInp.value = 1;
            document.getElementById('qsStockHint').innerText = 'Maximum ' + maxQty + ' units available in stock.';
        } else {
            qtyRow.style.display = 'none';
            qtyInp.value = 1;
        }

        // Reset inputs, error classes, & cash tendered
        const custNameInp = document.getElementById('qsCustName');
        if (custNameInp) { custNameInp.value = ''; custNameInp.classList.remove('input-error'); }
        const custPhoneInp = document.getElementById('qsCustPhone');
        if (custPhoneInp) { custPhoneInp.value = ''; custPhoneInp.classList.remove('input-error'); }
        const custNicInp = document.getElementById('qsCustNic');
        if (custNicInp) custNicInp.value = '';
        const custAddrInp = document.getElementById('qsCustAddress');
        if (custAddrInp) custAddrInp.value = '';

        const cashTenderInp = document.getElementById('qsCashTendered');
        if (cashTenderInp) cashTenderInp.value = '';

        // Reset card inputs & terminal slip
        const cardApprRef = document.getElementById('qsCardApprRef');
        if (cardApprRef) cardApprRef.value = '';
        const cardLast4 = document.getElementById('qsCardLast4');
        if (cardLast4) cardLast4.value = '';
        selectQsCardBrand('Visa');
        clearQsCardSlip();

        // Reset bank transfer inputs & slip upload
        const bankRefInp = document.getElementById('qsBankRef');
        if (bankRefInp) bankRefInp.value = '';
        clearQsBankSlip();

        selectQsPayment('cash');
        updateQsTotal();
        setQsStep(1);

        const confirmBtn = document.getElementById('btnConfirmQuickSell');
        if (confirmBtn) {
            confirmBtn.disabled = false;
            confirmBtn.innerHTML = '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg> <span>Complete</span>';
        }

        document.getElementById('quickSellModal').classList.add('open');
        setTimeout(() => {
            if (type === 'custom') {
                document.getElementById('qsCustomName')?.focus();
            } else {
                document.getElementById('qsCustName')?.focus();
            }
        }, 150);
    }

    function handleQsBankSlipSelected(input) {
        if (!input.files || !input.files[0]) return;
        const file = input.files[0];

        // 5MB limit
        if (file.size > 5 * 1024 * 1024) {
            alert('File size exceeds 5MB limit. Please choose a smaller image or PDF.');
            input.value = '';
            return;
        }

        const placeholder = document.getElementById('qsBankSlipPlaceholder');
        const preview = document.getElementById('qsBankSlipPreview');
        const img = document.getElementById('qsBankSlipImg');
        const pdfIcon = document.getElementById('qsBankSlipPdfIcon');
        const fileName = document.getElementById('qsBankSlipFileName');
        const dropzone = document.getElementById('qsBankSlipDropzone');

        if (fileName) fileName.textContent = file.name;
        if (dropzone) dropzone.style.borderColor = '#10b981';

        if (file.type === 'application/pdf') {
            if (img) img.style.display = 'none';
            if (pdfIcon) pdfIcon.style.display = 'flex';
        } else {
            if (pdfIcon) pdfIcon.style.display = 'none';
            if (img) {
                const reader = new FileReader();
                reader.onload = e => {
                    img.src = e.target.result;
                    img.style.display = 'block';
                };
                reader.readAsDataURL(file);
            }
        }

        if (placeholder) placeholder.style.display = 'none';
        if (preview) preview.style.display = 'flex';
    }

    function clearQsBankSlip() {
        const input = document.getElementById('qsBankSlipInput');
        if (input) input.value = '';
        const placeholder = document.getElementById('qsBankSlipPlaceholder');
        const preview = document.getElementById('qsBankSlipPreview');
        const img = document.getElementById('qsBankSlipImg');
        const pdfIcon = document.getElementById('qsBankSlipPdfIcon');
        const dropzone = document.getElementById('qsBankSlipDropzone');

        if (placeholder) placeholder.style.display = 'flex';
        if (preview) preview.style.display = 'none';
        if (img) {
            img.src = '';
            img.style.display = 'none';
        }
        if (pdfIcon) pdfIcon.style.display = 'none';
        if (dropzone) dropzone.style.borderColor = '#94a3b8';
    }

    function updateQsTotal() {
        const qty = parseInt(document.getElementById('qsQuantity').value) || 1;
        const total = (currentQsUnitPrice * qty).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        document.getElementById('qsItemPrice').innerText = 'LKR ' + total;
        const sumPrice = document.getElementById('qsSummaryItemPrice');
        if (sumPrice) sumPrice.innerText = 'LKR ' + total;
        calculateQsChange();
    }

    function closeQuickSellModal() {
        document.getElementById('quickSellModal').classList.remove('open');
    }

    let isQuickSellSubmitting = false;

    async function submitQuickSell(e) {
        e.preventDefault();

        if (isQuickSellSubmitting) {
            return;
        }

        // If currently in step 1, advance to step 2 first
        if (currentQsStep === 1) {
            goToQsStep2();
            return;
        }

        isQuickSellSubmitting = true;

        const type = document.getElementById('qsItemType').value;
        const id = parseInt(document.getElementById('qsItemId').value);
        const qty = parseInt(document.getElementById('qsQuantity').value) || 1;
        let custName = (document.getElementById('qsCustName')?.value || '').trim();
        let custPhone = (document.getElementById('qsCustPhone')?.value || '').trim();
        const custNic = (document.getElementById('qsCustNic')?.value || '').trim();
        const custAddress = (document.getElementById('qsCustAddress')?.value || '').trim();
        const customerId = document.getElementById('qsExistingSelect') ? document.getElementById('qsExistingSelect').value : null;
        const paymentMethod = document.querySelector('input[name="qs_payment_method"]:checked')?.value || 'cash';

        if (!custName) custName = 'Walk-in Customer';
        if (!custPhone) custPhone = 'Counter';

        const totalAmount = currentQsUnitPrice * qty;
        const tenderInp = document.getElementById('qsCashTendered');
        const cashTendered = parseFloat(tenderInp?.value) || totalAmount;
        const changeAmount = Math.max(0, cashTendered - totalAmount);

        const btn = document.getElementById('btnConfirmQuickSell');
        btn.disabled = true;
        btn.innerText = 'Completing...';

        const formData = new FormData();
        if (customerId) formData.append('customer_id', customerId);
        formData.append('customer_name', custName);
        formData.append('customer_phone', custPhone);
        if (custNic) formData.append('customer_nic', custNic);
        if (custAddress) formData.append('customer_address', custAddress);
        formData.append('discount_amount', '0');

        if (type === 'custom') {
            const customName = (document.getElementById('qsCustomName')?.value || '').trim() || 'Custom Item';
            const customPrice = parseFloat(document.getElementById('qsCustomPrice')?.value || '0');
            if (isNaN(customPrice) || customPrice < 0) {
                alert('Please enter a valid unit price.');
                btn.disabled = false;
                btn.innerText = 'Complete';
                return;
            }
            currentQsUnitPrice = customPrice;
            formData.append('items[0][item_name]', customName);
        } else if (type === 'product') {
            formData.append('items[0][product_id]', id);
        } else {
            formData.append('items[0][phone_device_id]', id);
        }
        formData.append('items[0][quantity]', qty);
        formData.append('items[0][unit_price]', currentQsUnitPrice);

        formData.append('payments[0][payment_method]', paymentMethod);
        formData.append('payments[0][amount]', totalAmount);

        if (paymentMethod === 'card') {
            const brand = (document.getElementById('qsCardBrand')?.value || '').trim();
            const apprRef = (document.getElementById('qsCardApprRef')?.value || '').trim();
            const last4 = (document.getElementById('qsCardLast4')?.value || '').trim();

            let refParts = [];
            if (brand) refParts.push(brand);
            if (apprRef) refParts.push('Auth: ' + apprRef);
            if (last4) refParts.push('Card: •••• ' + last4);

            const cardRef = refParts.join(' • ');
            if (cardRef) {
                formData.append('payments[0][reference]', cardRef);
            }

            const cardSlipInput = document.getElementById('qsCardSlipInput');
            if (cardSlipInput && cardSlipInput.files && cardSlipInput.files[0]) {
                formData.append('card_slip', cardSlipInput.files[0]);
            }
        } else if (paymentMethod === 'bank_transfer') {
            const bankRef = (document.getElementById('qsBankRef')?.value || '').trim();
            if (bankRef) {
                formData.append('payments[0][reference]', bankRef);
            }
            const slipInput = document.getElementById('qsBankSlipInput');
            if (slipInput && slipInput.files && slipInput.files[0]) {
                formData.append('bank_slip', slipInput.files[0]);
            }
        }

        function buildOfflineReceiptSale(offlineInvoice, custName, custPhone, totalAmount, qty, paymentMethod) {
            return {
                id: offlineInvoice,
                invoice_number: offlineInvoice,
                sale_date: new Date().toISOString(),
                total_amount: totalAmount,
                discount_amount: 0,
                payment_status: 'paid',
                offline_pending: true,
                customer: { name: custName, phone: custPhone },
                items: [{
                    item_name: document.getElementById('qsItemTitle')?.innerText || 'POS Item',
                    quantity: qty,
                    unit_price: currentQsUnitPrice,
                    total_price: totalAmount
                }],
                payments: [{ payment_method: paymentMethod, amount: totalAmount }]
            };
        }

        function applySaleSuccessToPosUi(sale, type, id, qty, custName, custPhone, totalAmount) {
            if (type === 'phone') {
                const card = document.getElementById('phoneCard' + id);
                const badge = document.getElementById('phoneBadge' + id);
                const sellBtn = document.getElementById('phoneSellBtn' + id);
                const buyerBox = document.getElementById('phoneBuyerBox' + id);
                const buyerName = document.getElementById('phoneBuyerName' + id);
                const buyerPhone = document.getElementById('phoneBuyerPhone' + id);

                if (card) card.classList.add('item-sold');
                if (badge) {
                    badge.className = 'badge-status-sold';
                    badge.innerHTML = '<span class="status-dot-sold"></span> Sold';
                }
                if (sellBtn) sellBtn.outerHTML = '<span class="btn-out-of-stock">Sold Out</span>';
                if (buyerBox) {
                    buyerBox.style.display = 'block';
                    if (buyerName) buyerName.innerText = custName;
                    if (buyerPhone) buyerPhone.innerText = custPhone;
                }
            } else if (type === 'product') {
                const stockBadge = document.getElementById('prodStockBadge' + id);
                const sellBtn = document.getElementById('prodSellBtn' + id);
                const card = document.getElementById('prodCard' + id);
                const remaining = currentQsMaxStock - qty;
                if (stockBadge) {
                    if (remaining <= 0) {
                        stockBadge.className = 'badge-status-sold';
                        stockBadge.innerHTML = '<span class="status-dot-sold"></span> Out of Stock';
                        if (sellBtn) sellBtn.outerHTML = '<span class="btn-out-of-stock">Out of Stock</span>';
                        if (card) card.classList.add('item-sold');
                    } else {
                        stockBadge.className = 'badge-status-instock';
                        stockBadge.innerHTML = '<span class="status-dot-green"></span> ' + remaining + ' units';
                    }
                }
            }

            updateStockCounts();
            salesMap[sale.id] = sale;

            const banner = document.getElementById('latestSaleBanner');
            const bannerText = document.getElementById('latestSaleText');
            if (banner && bannerText) {
                banner.style.display = 'flex';
                const offlineTag = sale.offline_pending ? ' <span class="badge" style="background:#f59e0b;color:#fff;margin-left:4px;">OFFLINE QUEUED</span>' : '';
                bannerText.innerHTML = `<strong>${sale.items && sale.items[0] ? sale.items[0].item_name : 'Item'}</strong> sold to <strong class="latest-sale-buyer" style="background: #dcfce7; padding: 2px 7px; border-radius: 5px; color: #0f172a;">${custName}</strong> (${custPhone}) &bull; Total: <span class="latest-sale-amount" style="font-weight: 850; color: #047857;">LKR ${totalAmount.toLocaleString('en-US', {minimumFractionDigits: 2})}</span>${offlineTag}`;
            }

            closeQuickSellModal();
            showReceipt(sale, cashTendered, changeAmount);
        }

        try {
            if (!navigator.onLine) {
                throw new TypeError('Offline');
            }

            const res = await fetch("{{ route('shop.pos.checkout') }}", {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: formData
            });

            const data = await res.json();
            if (!res.ok) {
                throw new Error(data.message || 'Error processing sale.');
            }

            applySaleSuccessToPosUi(data.sale, type, id, qty, custName, custPhone, totalAmount);
        } catch (err) {
            if (!navigator.onLine || err.name === 'TypeError' || err.message === 'Offline') {
                const fields = {};
                formData.forEach((val, key) => {
                    if (typeof val === 'string') {
                        fields[key] = val;
                    }
                });
                const offlineInv = 'OFFLINE-' + Date.now().toString().slice(-6);
                if (window.posOfflineSync) {
                    window.posOfflineSync.enqueue({
                        offline_invoice: offlineInv,
                        created_at: new Date().toISOString(),
                        fields: fields
                    });
                }
                const offlineSale = buildOfflineReceiptSale(offlineInv, custName, custPhone, totalAmount, qty, paymentMethod);
                applySaleSuccessToPosUi(offlineSale, type, id, qty, custName, custPhone, totalAmount);
            } else {
                alert(err.message || 'Transaction could not be processed.');
            }
        } finally {
            isQuickSellSubmitting = false;
            btn.disabled = false;
            btn.innerHTML = '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg> <span>Complete</span>';
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        updateStockCounts();

        const searchInp = document.getElementById('searchInput');
        if (searchInp) {
            searchInp.addEventListener('keydown', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    const val = this.value.trim().toLowerCase();
                    if (!val) return;

                    const visibleCards = Array.from(document.querySelectorAll('.item-card')).filter(c => c.style.display !== 'none');
                    if (visibleCards.length === 1) {
                        const btn = visibleCards[0].querySelector('.btn-sell-action');
                        if (btn) btn.click();
                    } else if (visibleCards.length > 1) {
                        const exact = visibleCards.find(c => (c.dataset.imei && c.dataset.imei.toLowerCase() === val) || (c.dataset.barcode && c.dataset.barcode.toLowerCase() === val));
                        if (exact) {
                            const btn = exact.querySelector('.btn-sell-action');
                            if (btn) btn.click();
                        }
                    }
                }
            });
        }

        // Drag & drop bank slip upload support
        const dropzone = document.getElementById('qsBankSlipDropzone');
        if (dropzone) {
            ['dragenter', 'dragover'].forEach(eventName => {
                dropzone.addEventListener(eventName, e => {
                    e.preventDefault();
                    e.stopPropagation();
                    dropzone.style.borderColor = '#2563eb';
                    dropzone.style.background = '#eff6ff';
                }, false);
            });
            ['dragleave', 'drop'].forEach(eventName => {
                dropzone.addEventListener(eventName, e => {
                    e.preventDefault();
                    e.stopPropagation();
                    dropzone.style.borderColor = '#94a3b8';
                    dropzone.style.background = '#ffffff';
                }, false);
            });
            dropzone.addEventListener('drop', e => {
                const dt = e.dataTransfer;
                const files = dt.files;
                if (files && files.length > 0) {
                    const input = document.getElementById('qsBankSlipInput');
                    input.files = files;
                    handleQsBankSlipSelected(input);
                }
            }, false);
        }
    });

    function showReceipt(sale, cashTendered = 0, changeAmount = 0) {
        const rc = document.getElementById('receiptContent');
        const items = sale.items || [];
        const payments = sale.payments || [];

        const itemsHtml = items.map(item => `
            <div style="display:flex; justify-content:space-between; margin-bottom: 0.35rem; font-size: 0.8125rem;">
                <div style="padding-right: 0.5rem;">
                    <strong>${item.item_name || (item.product ? item.product.name : 'Item')}</strong> x${item.quantity}
                    ${item.phone_device && item.phone_device.imei_1 ? `<div style="font-size: 0.7rem; color: #0284c7; font-family: 'JetBrains Mono', monospace;">IMEI: ${item.phone_device.imei_1}</div>` : ''}
                    ${item.phoneDevice && item.phoneDevice.imei_1 ? `<div style="font-size: 0.7rem; color: #0284c7; font-family: 'JetBrains Mono', monospace;">IMEI: ${item.phoneDevice.imei_1}</div>` : ''}
                </div>
                <div style="font-weight: 700;">LKR ${parseFloat(item.subtotal || (item.quantity * item.unit_price)).toFixed(2)}</div>
            </div>
        `).join('');

        const paymentsHtml = payments.map(p => `
            <div style="display:flex; justify-content:space-between; align-items:center; font-size: 0.75rem; color: #475569; margin-bottom: 0.2rem;">
                <span style="display:inline-flex; align-items:center; gap:0.35rem;">
                    <span>${p.payment_method.toUpperCase().replace('_', ' ')}:</span>
                    ${p.reference ? `<span style="font-size:0.68rem; background:#f1f5f9; padding:1px 5px; border-radius:4px; font-family:'JetBrains Mono',monospace;">Ref: ${p.reference}</span>` : ''}
                </span>
                <span>LKR ${parseFloat(p.amount).toFixed(2)}</span>
            </div>
            ${p.slip_url || sale.bank_slip_url ? `
                <div style="margin: 0.25rem 0 0.45rem; text-align: left;">
                    <a href="${p.slip_url || sale.bank_slip_url}" target="_blank" style="font-size: 0.7rem; color: #2563eb; background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 6px; padding: 2px 7px; text-decoration: none; font-weight: 700; display: inline-flex; align-items: center; gap: 0.25rem;">
                        <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M21.44 11.05l-9.19 9.19a6 6 0 0 1-8.49-8.49l9.19-9.19a4 4 0 0 1 5.66 5.66l-9.2 9.19a2 2 0 0 1-2.83-2.83l8.49-8.48"></path></svg>
                        <span>View Attached ${p.payment_method === 'card' ? 'Card Slip' : 'Bank Slip'}</span>
                    </a>
                </div>
            ` : ''}
        `).join('');

        rc.innerHTML = `
            <div id="posReceiptPrintArea">
                <div style="text-align: center; margin-bottom: 0.75rem; border-bottom: 1px dashed #cbd5e1; padding-bottom: 0.75rem;">
                    <h4 style="margin: 0; font-size: 1.15rem; font-weight: 800;">{{ auth()->user()->shop->name ?? 'Phone Shop' }}</h4>
                    <div style="font-size: 0.75rem; color: #64748b;">Official POS Tax Invoice &amp; Receipt</div>
                    <div style="font-size: 0.8125rem; font-weight: 700; color: #4f46e5; margin-top: 0.35rem; font-family: 'JetBrains Mono', monospace;">Invoice: #${sale.invoice_number}</div>
                    <div style="font-size: 0.75rem; color: #64748b;">Date: ${sale.sale_date || 'Today'} | Cashier: ${sale.cashier ? sale.cashier.name : '{{ auth()->user()->name }}'}</div>
                    <div style="background: #f1f5f9; border-radius: 6px; padding: 0.45rem 0.65rem; margin-top: 0.45rem; font-size: 0.775rem; text-align: left; display: flex; flex-direction: column; gap: 0.2rem;">
                        <div style="font-weight: 750; color: #0f172a; display: inline-flex; align-items: center; gap: 0.35rem;">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                            <span>Customer: ${sale.customer ? sale.customer.name : 'Walk-in Customer'}</span>
                        </div>
                        ${sale.customer && sale.customer.phone ? `
                            <div style="font-size: 0.72rem; color: #475569; display: inline-flex; align-items: center; gap: 0.35rem;">
                                <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                                <span>Phone: ${sale.customer.phone}</span>
                            </div>` : ''}
                        ${sale.customer && sale.customer.nic ? `
                            <div style="font-size: 0.7rem; color: #64748b; display: inline-flex; align-items: center; gap: 0.35rem;">
                                <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="3" y="4" width="18" height="16" rx="2"></rect><line x1="7" y1="8" x2="17" y2="8"></line><line x1="7" y1="12" x2="13" y2="12"></line></svg>
                                <span>NIC / ID: ${sale.customer.nic}</span>
                            </div>` : ''}
                        ${sale.customer && sale.customer.address ? `
                            <div style="font-size: 0.7rem; color: #64748b; display: inline-flex; align-items: center; gap: 0.35rem;">
                                <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                                <span>Address: ${sale.customer.address}</span>
                            </div>` : ''}
                    </div>
                </div>
                <div style="margin-bottom: 0.75rem;">
                    ${itemsHtml}
                </div>
                <div style="border-top: 1px dashed #cbd5e1; padding-top: 0.5rem; margin-bottom: 0.75rem;">
                    <div style="display:flex; justify-content:space-between; font-size: 0.8125rem;">
                        <span style="color: #64748b;">Subtotal:</span>
                        <span>LKR ${parseFloat(sale.subtotal || sale.total_amount).toFixed(2)}</span>
                    </div>
                    ${sale.discount_amount > 0 ? `
                        <div style="display:flex; justify-content:space-between; font-size: 0.8125rem; color: #b91c1c;">
                            <span>Discount:</span>
                            <span>-LKR ${parseFloat(sale.discount_amount).toFixed(2)}</span>
                        </div>
                    ` : ''}
                    <div style="display:flex; justify-content:space-between; font-weight:800; font-size: 1.1rem; color: #0f172a; border-top: 1px solid #e2e8f0; padding-top: 0.35rem; margin-top: 0.35rem;">
                        <span>Grand Total:</span>
                        <span style="color: #047857;">LKR ${parseFloat(sale.total_amount).toFixed(2)}</span>
                    </div>
                </div>
                <div style="background: #f8fafc; border-radius: 6px; padding: 0.5rem 0.75rem; margin-bottom: 0.75rem;">
                    ${paymentsHtml}
                    ${changeAmount > 0 ? `
                        <div style="display:flex; justify-content:space-between; font-size: 0.8125rem; font-weight: 800; color: #047857; border-top: 1px dashed #cbd5e1; padding-top: 0.35rem; margin-top: 0.35rem;">
                            <span>Change Returned:</span>
                            <span>LKR ${parseFloat(changeAmount).toFixed(2)}</span>
                        </div>
                    ` : ''}
                </div>
                <div style="font-size: 0.72rem; color: #64748b; text-align: center; margin-top: 0.75rem;">
                    Thank you for your purchase!<br>
                    Official Warranty applies per serial/IMEI record.
                </div>
            </div>
        `;
        document.getElementById('receiptFullViewBtn').href = `/shop/sales/${sale.id}`;
        openModal('receiptModal');
    }

    function printPosReceipt() {
        const printContent = document.getElementById('posReceiptPrintArea');
        if (!printContent) return;

        const printWindow = window.open('', '', 'width=480,height=680');
        printWindow.document.write(`
            <html>
                <head>
                    <title>POS Receipt</title>
                    <style>
                        * { box-sizing: border-box; }
                        body {
                            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
                            margin: 0;
                            padding: 24px 16px;
                            background: #f8fafc;
                            color: #0f172a;
                            font-size: 13px;
                            display: flex;
                            justify-content: center;
                            align-items: flex-start;
                        }
                        .receipt-print-sheet {
                            width: 100%;
                            max-width: 380px;
                            margin: 0 auto;
                            background: #ffffff;
                            border: 1px solid #e2e8f0;
                            border-radius: 10px;
                            padding: 20px 18px;
                            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.06);
                        }
                        @media print {
                            @page { margin: 10mm; }
                            body {
                                background: #ffffff;
                                padding: 0;
                                display: block;
                            }
                            .receipt-print-sheet {
                                max-width: 360px;
                                margin: 0 auto;
                                border: 1px solid #cbd5e1;
                                border-radius: 6px;
                                box-shadow: none;
                                padding: 16px 14px;
                            }
                        }
                    </style>
                </head>
                <body>
                    <div class="receipt-print-sheet">
                        ${printContent.innerHTML}
                    </div>
                </body>
            </html>
        `);
        printWindow.document.close();
        printWindow.focus();
        setTimeout(() => {
            printWindow.print();
            printWindow.close();
        }, 300);
    }

    document.addEventListener('DOMContentLoaded', function () {
        const params = new URLSearchParams(window.location.search);
        if (params.get('custom_sale') === '1' && typeof openQuickSellModal === 'function') {
            openQuickSellModal('custom', 0, 'Custom Sale / Quick Bill', 0, 9999);
        }
    });

    let html5QrInstance = null;

    function playScanBeep() {
        try {
            const ctx = new (window.AudioContext || window.webkitAudioContext)();
            const osc = ctx.createOscillator();
            const gain = ctx.createGain();
            osc.type = 'sine';
            osc.frequency.value = 1040;
            gain.gain.value = 0.08;
            osc.connect(gain);
            gain.connect(ctx.destination);
            osc.start();
            setTimeout(() => { osc.stop(); ctx.close(); }, 110);
        } catch (e) {}
    }

    function handleBarcodeLookup(rawCode) {
        const code = (rawCode || '').trim();
        if (!code) return;
        const searchEl = document.getElementById('searchInput');
        if (searchEl) {
            searchEl.value = code;
            filterItems();
        }
        const visibleAvailable = Array.from(document.querySelectorAll('.item-card')).filter(card =>
            card.style.display !== 'none' && !card.classList.contains('item-sold')
        );
        if (visibleAvailable.length === 1) {
            const sellBtn = visibleAvailable[0].querySelector('button[onclick*="openQuickSellModal"]');
            if (sellBtn) sellBtn.click();
        }
    }

    function applyScannedCode(rawCode) {
        const code = (rawCode || '').trim();
        if (!code) return;
        playScanBeep();
        closeBarcodeScannerModal();
        handleBarcodeLookup(code);
    }

    async function startScannerWithTarget(cameraTarget, cameraLabel) {
        const statusEl = document.getElementById('scannerStatusMsg');
        if (html5QrInstance) {
            try { await html5QrInstance.stop(); html5QrInstance.clear(); } catch (e) {}
            html5QrInstance = null;
        }
        html5QrInstance = new Html5Qrcode('qrScannerReader', {
            verbose: false,
            experimentalFeatures: { useBarCodeDetectorIfSupported: true }
        });
        const config = {
            fps: 15,
            disableFlip: false,
            videoConstraints: typeof cameraTarget === 'string'
                ? { deviceId: { exact: cameraTarget }, width: { ideal: 1280 }, height: { ideal: 720 } }
                : { facingMode: 'environment', width: { ideal: 1280 }, height: { ideal: 720 } }
        };
        if (statusEl) statusEl.textContent = 'Starting camera' + (cameraLabel ? ' (' + cameraLabel + ')' : '') + '...';
        await html5QrInstance.start(
            cameraTarget,
            config,
            (decodedText) => {
                if (decodedText) {
                    applyScannedCode(decodedText);
                }
            },
            () => {}
        );
        if (statusEl) statusEl.textContent = 'Camera active' + (cameraLabel ? ' (' + cameraLabel + ')' : '') + ' — hold QR code or barcode steady.';
    }

    async function switchScannerCamera(cameraId) {
        if (!cameraId) return;
        const selectEl = document.getElementById('scannerCameraSelect');
        const label = selectEl?.options[selectEl.selectedIndex]?.text || '';
        try {
            await startScannerWithTarget(cameraId, label);
        } catch (err) {
            const statusEl = document.getElementById('scannerStatusMsg');
            if (statusEl) statusEl.textContent = 'Could not switch camera: ' + (err?.message || 'error');
        }
    }

    async function scanBarcodeFromFile(input) {
        const file = input?.files?.[0];
        if (!file || typeof Html5Qrcode === 'undefined') return;
        const statusEl = document.getElementById('scannerStatusMsg');
        try {
            if (html5QrInstance) {
                try { await html5QrInstance.stop(); html5QrInstance.clear(); } catch (e) {}
                html5QrInstance = null;
            }
            const fileScanner = new Html5Qrcode('qrScannerReader', {
                verbose: false,
                experimentalFeatures: { useBarCodeDetectorIfSupported: true }
            });
            const decoded = await fileScanner.scanFile(file, false);
            if (decoded) {
                applyScannedCode(decoded);
            }
        } catch (err) {
            if (statusEl) statusEl.textContent = 'No QR code or barcode detected in that image. Try a clearer photo or type the code below.';
        } finally {
            input.value = '';
        }
    }

    async function openBarcodeScannerModal() {
        const statusEl = document.getElementById('scannerStatusMsg');
        const manualEl = document.getElementById('manualScanInput');
        const camSelect = document.getElementById('scannerCameraSelect');
        if (manualEl) manualEl.value = '';
        if (camSelect) camSelect.style.display = 'none';
        openModal('barcodeScannerModal');

        if (typeof Html5Qrcode === 'undefined') {
            if (statusEl) statusEl.textContent = 'Scanner library unavailable. Type or use USB scanner below.';
            return;
        }

        try {
            const cameras = await Html5Qrcode.getCameras();
            if (cameras && cameras.length > 0) {
                const preferred = cameras.find(c => /back|rear|environment/i.test(c.label || '')) || cameras[0];
                if (camSelect && cameras.length > 1) {
                    camSelect.innerHTML = cameras.map(c =>
                        `<option value="${c.id}" ${c.id === preferred.id ? 'selected' : ''}>${c.label || 'Camera'}</option>`
                    ).join('');
                    camSelect.style.display = 'block';
                }
                await startScannerWithTarget(preferred.id, preferred.label || 'Camera');
            } else {
                await startScannerWithTarget({ facingMode: 'environment' }, 'Default');
            }
        } catch (err) {
            if (statusEl) statusEl.textContent = 'Camera unavailable (' + (err?.message || 'permission denied') + '). Type, scan image, or use USB scanner below.';
        }
    }

    async function closeBarcodeScannerModal() {
        if (html5QrInstance) {
            try {
                await html5QrInstance.stop();
                html5QrInstance.clear();
            } catch (e) {}
            html5QrInstance = null;
        }
        closeModal('barcodeScannerModal');
    }
</script>
<script src="{{ asset('js/html5-qrcode.min.js') }}"></script>
@endpush
@endsection
