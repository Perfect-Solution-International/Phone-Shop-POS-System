@extends('layouts.super-admin')

@section('title', 'Shop Owners & Stores')
@section('page_title', 'Shop Owners & Stores Directory')

@section('content')
    <!-- Status Notices -->
    @if (session('status'))
        <div style="background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; padding: 0.85rem 1.25rem; border-radius: 10px; margin-bottom: 1.5rem; display: flex; align-items: center; justify-content: space-between;">
            <div style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.875rem; font-weight: 600;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                <span>{{ session('status') }}</span>
            </div>
            <button type="button" onclick="this.parentElement.style.display='none'" style="background:none; border:none; color: #065f46; font-size: 1.2rem; cursor: pointer;">&times;</button>
        </div>
    @endif

    @if (session('error'))
        <div style="background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; padding: 0.85rem 1.25rem; border-radius: 10px; margin-bottom: 1.5rem; display: flex; align-items: center; justify-content: space-between;">
            <div style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.875rem; font-weight: 600;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                <span>{{ session('error') }}</span>
            </div>
            <button type="button" onclick="this.parentElement.style.display='none'" style="background:none; border:none; color: #991b1b; font-size: 1.2rem; cursor: pointer;">&times;</button>
        </div>
    @endif

    @if (isset($errors) && $errors->any())
        <div style="background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; padding: 0.85rem 1.25rem; border-radius: 10px; margin-bottom: 1.5rem;">
            <strong style="display: block; margin-bottom: 0.35rem; font-size: 0.875rem;">Please review the following input errors:</strong>
            <ul style="margin: 0; padding-left: 1.2rem; font-size: 0.8125rem;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Metric Summary Grid -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1rem; margin-bottom: 1.5rem;">
        <div class="metric-card" style="position: relative; overflow: hidden; border-left: 4px solid #4f46e5;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                <span class="metric-label" style="font-size: 0.8rem; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.04em;">Registered Shop Owners</span>
                <div style="width: 32px; height: 32px; border-radius: 8px; background: #eef2ff; color: #4f46e5; display: flex; align-items: center; justify-content: center;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                </div>
            </div>
            <span class="metric-value" style="font-size: 1.75rem; font-weight: 800; color: #0f172a; margin: 0.25rem 0;">{{ $totalOwners }}</span>
            <span class="metric-sub" style="color: #4f46e5; font-size: 0.76rem; font-weight: 600;">Verified Accounts: {{ $verifiedOwners }}</span>
        </div>

        <div class="metric-card" style="position: relative; overflow: hidden; border-left: 4px solid #10b981;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                <span class="metric-label" style="font-size: 0.8rem; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.04em;">Email Verified</span>
                <div style="width: 32px; height: 32px; border-radius: 8px; background: #ecfdf5; color: #10b981; display: flex; align-items: center; justify-content: center;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path><polyline points="9 12 11 14 15 10"></polyline></svg>
                </div>
            </div>
            <span class="metric-value" style="font-size: 1.75rem; font-weight: 800; color: #10b981; margin: 0.25rem 0;">{{ $verifiedOwners }}</span>
            <span class="metric-sub" style="color: #059669; font-size: 0.76rem; font-weight: 600;">Ready for Live Operations</span>
        </div>

        <div class="metric-card" style="position: relative; overflow: hidden; border-left: 4px solid #f59e0b;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                <span class="metric-label" style="font-size: 0.8rem; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.04em;">Unverified Owners</span>
                <div style="width: 32px; height: 32px; border-radius: 8px; background: #fffbeb; color: #f59e0b; display: flex; align-items: center; justify-content: center;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                </div>
            </div>
            <span class="metric-value" style="font-size: 1.75rem; font-weight: 800; color: #f59e0b; margin: 0.25rem 0;">{{ $unverifiedOwners }}</span>
            <span class="metric-sub" style="color: #d97706; font-size: 0.76rem; font-weight: 600;">Pending Email Verification</span>
        </div>

        <div class="metric-card" style="position: relative; overflow: hidden; border-left: 4px solid #0284c7;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                <span class="metric-label" style="font-size: 0.8rem; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.04em;">Store Workspaces</span>
                <div style="width: 32px; height: 32px; border-radius: 8px; background: #f0f9ff; color: #0284c7; display: flex; align-items: center; justify-content: center;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
                </div>
            </div>
            <span class="metric-value" style="font-size: 1.75rem; font-weight: 800; color: #0f172a; margin: 0.25rem 0;">{{ $totalShops }}</span>
            <span class="metric-sub" style="color: #0369a1; font-size: 0.76rem; font-weight: 600;">Active Platform Workspaces</span>
        </div>
    </div>

    <!-- Main Owners Data Card -->
    <div class="owner-directory-card">
        <div class="owner-card-header">
            <div>
                <h2 style="margin: 0; font-size: 1.15rem; font-weight: 800; color: #0f172a; display: flex; align-items: center; gap: 0.55rem; letter-spacing: -0.01em;">
                    <div style="width: 30px; height: 30px; border-radius: 8px; background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%); display: flex; align-items: center; justify-content: center; color: #fff;">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                    </div>
                    <span>Shop Owners Directory &amp; Stores</span>
                    <span style="font-size: 0.75rem; font-weight: 700; background: #e0e7ff; color: #4338ca; padding: 0.15rem 0.55rem; border-radius: 9999px;">{{ $owners->total() }}</span>
                </h2>
                <p style="margin: 0.25rem 0 0; font-size: 0.8125rem; color: #64748b;">
                    Manage tenant shop accounts, credentials, registered store workspaces, and active subscription plans.
                </p>
            </div>

            <div style="display: flex; align-items: center; gap: 0.75rem; flex-wrap: wrap;">
                <!-- Filter Form -->
                <form method="GET" action="{{ route('superadmin.owners.index') }}" class="owner-filter-form">
                    <div class="owner-search-wrap">
                        <svg class="owner-search-icon" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                        <input
                            type="text"
                            name="search"
                            placeholder="Search name, email, phone, shop..."
                            value="{{ request('search') }}"
                            class="owner-search-input"
                        >
                    </div>

                    <select name="shop_id" class="owner-select-control">
                        <option value="">All Stores</option>
                        @foreach($shops as $sh)
                            <option value="{{ $sh->id }}" {{ request('shop_id') == $sh->id ? 'selected' : '' }}>{{ $sh->name }}</option>
                        @endforeach
                    </select>

                    <select name="verification" class="owner-select-control">
                        <option value="">All Verification</option>
                        <option value="verified" {{ request('verification') === 'verified' ? 'selected' : '' }}>Verified</option>
                        <option value="unverified" {{ request('verification') === 'unverified' ? 'selected' : '' }}>Unverified</option>
                    </select>

                    <button type="submit" class="owner-btn-filter">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"></polygon></svg>
                        <span>Filter</span>
                    </button>

                    @if (request()->hasAny(['search', 'shop_id', 'verification']))
                        <a href="{{ route('superadmin.owners.index') }}" class="owner-btn-clear" title="Reset all filters">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                            <span>Clear</span>
                        </a>
                    @endif
                </form>

                <!-- Add Owner & Store Button -->
                <button type="button" class="owner-btn-register" onclick="openOwnerModal('addOwnerModal')">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                    <span>Register New Owner &amp; Store</span>
                </button>
            </div>
        </div>

        <div class="owner-table-wrapper">
            <table class="owner-table">
                <thead>
                    <tr>
                        <th style="min-width: 220px;">Shop Owner</th>
                        <th style="min-width: 140px;">Contact Phone</th>
                        <th style="min-width: 220px;">Registered Store Workspace</th>
                        <th style="min-width: 165px;">Subscription Plan</th>
                        <th style="min-width: 130px;">Status</th>
                        <th style="min-width: 125px;">Joined</th>
                        <th style="text-align: right; min-width: 215px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $avatarGradients = [
                            'linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%)',
                            'linear-gradient(135deg, #0284c7 0%, #2563eb 100%)',
                            'linear-gradient(135deg, #059669 0%, #0d9488 100%)',
                            'linear-gradient(135deg, #d97706 0%, #ea580c 100%)',
                            'linear-gradient(135deg, #7c3aed 0%, #c026d3 100%)',
                            'linear-gradient(135deg, #db2777 0%, #e11d48 100%)',
                        ];
                    @endphp
                    @forelse ($owners as $owner)
                        @php
                            $gradIdx = abs(crc32($owner->email ?? (string)$owner->id)) % count($avatarGradients);
                            $gradStyle = $avatarGradients[$gradIdx];
                        @endphp
                        <tr>
                            <td>
                                <div style="display: flex; align-items: center; gap: 0.75rem;">
                                    <div class="owner-avatar" style="background: {{ $gradStyle }};">
                                        {{ strtoupper(substr($owner->name, 0, 1)) }}
                                    </div>
                                    <div style="min-width: 0;">
                                        <div class="owner-name-title">
                                            <span>{{ $owner->name }}</span>
                                            <span class="owner-role-badge">Owner</span>
                                        </div>
                                        <div class="owner-email-sub" title="{{ $owner->email }}">
                                            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                                            <span>{{ $owner->email }}</span>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                @if ($owner->phone)
                                    <div class="owner-phone-chip">
                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                                        <span>{{ $owner->phone }}</span>
                                    </div>
                                @else
                                    <span class="owner-phone-empty">No phone</span>
                                @endif
                            </td>
                            <td>
                                @if ($owner->shop)
                                    <div>
                                        <a href="{{ route('superadmin.shops.show', $owner->shop->id) }}" class="owner-store-link" title="Open Store Workspace & Analytics">
                                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#4f46e5" stroke-width="2.2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
                                            <span>{{ $owner->shop->name }}</span>
                                            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path><polyline points="15 3 21 3 21 9"></polyline><line x1="10" y1="14" x2="21" y2="3"></line></svg>
                                        </a>
                                        <div class="owner-store-sub">
                                            <span class="owner-store-id">ID #{{ $owner->shop->id }}</span>
                                            @if($owner->shop->address)
                                                <span class="owner-store-address" title="{{ $owner->shop->address }}">
                                                    <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                                                    <span>{{ \Illuminate\Support\Str::limit($owner->shop->address, 24) }}</span>
                                                </span>
                                            @endif
                                        </div>
                                        <div style="margin-top: 0.35rem;">
                                            <span class="owner-branch-chip">
                                                <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path></svg>
                                                <span>{{ $owner->shop->outlets ? $owner->shop->outlets->count() : 1 }} Branch Outlet(s)</span>
                                            </span>
                                        </div>
                                    </div>
                                @else
                                    <span style="display: inline-flex; align-items: center; gap: 0.3rem; color: #ef4444; font-size: 0.78rem; font-weight: 650; background: #fef2f2; border: 1px solid #fecaca; padding: 0.15rem 0.5rem; border-radius: 6px;">
                                        <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                                        <span>No Store Assigned</span>
                                    </span>
                                @endif
                            </td>
                            <td>
                                @if ($owner->shop?->subscription)
                                    @php
                                        $planName = $owner->shop->subscription->plan->name ?? 'Starter Plan';
                                        $pLower = strtolower($planName);
                                        $planClass = 'plan-badge-starter';
                                        $planEmoji = '⚡';
                                        if (str_contains($pLower, 'growth') || str_contains($pLower, 'pro')) {
                                            $planClass = 'plan-badge-growth';
                                            $planEmoji = '🚀';
                                        } elseif (str_contains($pLower, 'enterprise') || str_contains($pLower, 'vip') || str_contains($pLower, 'max')) {
                                            $planClass = 'plan-badge-enterprise';
                                            $planEmoji = '👑';
                                        }
                                        $priceVal = $owner->shop->subscription->recurring_amount ?? $owner->shop->subscription->plan->monthly_price ?? 0;
                                    @endphp
                                    <div>
                                        <span class="plan-badge {{ $planClass }}">
                                            <span>{{ $planEmoji }}</span>
                                            <span>{{ $planName }}</span>
                                        </span>
                                        <div class="plan-price-tag">
                                            LKR {{ number_format($priceVal, 0) }} <span style="color: #94a3b8; font-size: 0.68rem; font-weight: 500;">/ mo</span>
                                        </div>
                                    </div>
                                @else
                                    <span style="color: #94a3b8; font-size: 0.78rem; font-style: italic;">No Plan</span>
                                @endif
                            </td>
                            <td>
                                <div style="display: flex; flex-direction: column; gap: 0.35rem; align-items: flex-start;">
                                    @if ($owner->shop?->subscription)
                                        @php
                                            $subStatus = strtolower($owner->shop->subscription->status ?? 'trial');
                                        @endphp
                                        @if ($subStatus === 'active')
                                            <span class="owner-status-badge status-active">
                                                <span class="pulse-dot-green"></span>
                                                <span>Active</span>
                                            </span>
                                        @elseif ($subStatus === 'trial')
                                            <span class="owner-status-badge status-trial">
                                                <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                                                <span>Trial</span>
                                            </span>
                                        @elseif ($subStatus === 'suspended')
                                            <span class="owner-status-badge status-suspended">
                                                <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="6" y="4" width="4" height="16"></rect><rect x="14" y="4" width="4" height="16"></rect></svg>
                                                <span>Suspended</span>
                                            </span>
                                        @else
                                            <span class="owner-status-badge status-trial">
                                                <span>{{ ucfirst($subStatus) }}</span>
                                            </span>
                                        @endif
                                    @endif

                                    @if ($owner->email_verified_at)
                                        <span class="owner-verif-badge verif-active" title="Verified on {{ $owner->email_verified_at->format('Y-m-d H:i') }}">
                                            <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                            <span>Verified</span>
                                        </span>
                                    @else
                                        <span class="owner-verif-badge verif-unverified" title="Pending email verification">
                                            <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                                            <span>Unverified</span>
                                        </span>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <div style="font-size: 0.8125rem; font-weight: 650; color: #1e293b; display: flex; align-items: center; gap: 0.35rem;">
                                    <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="#64748b" stroke-width="2.2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                                    <span>{{ $owner->created_at->format('Y-m-d') }}</span>
                                </div>
                                <div style="display: flex; align-items: center; gap: 0.35rem; margin-top: 0.2rem;">
                                    <span style="font-size: 0.72rem; color: #64748b;">{{ $owner->created_at->diffForHumans() }}</span>
                                    @if ($owner->created_at->isToday())
                                        <span class="owner-new-badge">NEW</span>
                                    @endif
                                </div>
                            </td>
                            <td style="text-align: right; white-space: nowrap;">
                                <div class="owner-action-toolbar">
                                    @if($owner->shop_id)
                                        <!-- Enter / Access Store -->
                                        <form method="POST" action="{{ route('superadmin.owners.access', $owner) }}" style="display: inline; margin: 0;">
                                            @csrf
                                            <button type="submit" class="owner-btn-action owner-btn-access" title="Access Store Workspace as Super Admin">
                                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"></path><polyline points="10 17 15 12 10 7"></polyline><line x1="15" y1="12" x2="3" y2="12"></line></svg>
                                                <span>Access</span>
                                            </button>
                                        </form>

                                        <!-- Store Details Overview -->
                                        <a href="{{ route('superadmin.shops.show', $owner->shop_id) }}" class="owner-btn-action owner-btn-store" title="View Store Analytics & Branches">
                                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                            <span>Store</span>
                                        </a>

                                        <!-- Toggle Store Suspension -->
                                        <form method="POST" action="{{ route('superadmin.shops.toggle-suspension', $owner->shop_id) }}" style="display: inline; margin: 0;">
                                            @csrf
                                            @if($owner->shop?->subscription?->status === 'suspended')
                                                <button type="submit" class="owner-btn-action owner-btn-activate" title="Activate Store" onclick="return confirm('Activate store {{ addslashes($owner->shop->name) }}?');">
                                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polygon points="5 3 19 12 5 21 5 3"></polygon></svg>
                                                    <span>Activate</span>
                                                </button>
                                            @else
                                                <button type="submit" class="owner-btn-action owner-btn-suspend" title="Suspend Store" onclick="return confirm('Suspend store {{ addslashes($owner->shop->name) }}?');">
                                                    <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="6" y="4" width="4" height="16"></rect><rect x="14" y="4" width="4" height="16"></rect></svg>
                                                    <span>Suspend</span>
                                                </button>
                                            @endif
                                        </form>
                                    @endif

                                    <!-- Edit Modal Button -->
                                    <button
                                        type="button"
                                        class="owner-btn-action owner-btn-edit"
                                        onclick='openEditOwnerModal(@json($owner), @json($owner->shop))'
                                        title="Edit owner credentials and store details"
                                    >
                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
                                        <span>Edit</span>
                                    </button>

                                    <!-- Delete Button -->
                                    <form method="POST" action="{{ route('superadmin.owners.destroy', $owner) }}" onsubmit="return confirm('Are you sure you want to delete owner \'{{ addslashes($owner->name) }}\' ({{ $owner->email }})?');" style="display: inline; margin: 0;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="owner-btn-action owner-btn-delete" title="Delete owner account">
                                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align: center; color: #94a3b8; padding: 3.5rem 1rem;">
                                <div style="display: inline-flex; width: 56px; height: 56px; border-radius: 50%; background: #f1f5f9; color: #94a3b8; align-items: center; justify-content: center; margin-bottom: 0.85rem;">
                                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                                </div>
                                <h4 style="margin: 0 0 0.35rem; color: #334155; font-size: 1rem; font-weight: 700;">No Shop Owners Found</h4>
                                <p style="margin: 0; font-size: 0.8125rem; color: #64748b;">No accounts match your current filter query.</p>
                                @if (request()->hasAny(['search', 'shop_id', 'verification']))
                                    <a href="{{ route('superadmin.owners.index') }}" class="owner-btn-clear" style="margin-top: 1rem; display: inline-flex;">
                                        Reset All Filters
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($owners->hasPages())
            <div style="padding: 1.15rem 1.5rem; border-top: 1px solid #e2e8f0; background: #f8fafc;">
                {{ $owners->links() }}
            </div>
        @endif
    </div>

    <!-- Modal: Register Shop Owner & Store Workspace -->
    <div class="owner-modal-backdrop" id="addOwnerModal">
        <div class="owner-modal-box" style="max-width: 620px;">
            <div class="owner-modal-header">
                <h3>Register Shop Owner &amp; Store Workspace</h3>
                <button type="button" class="owner-modal-close" onclick="closeOwnerModal('addOwnerModal')">&times;</button>
            </div>

            <!-- Inline Alert / Error Notice -->
            <div id="addOwnerAlert" style="display: none; margin: 1rem 1.5rem 0; padding: 0.75rem 1rem; border-radius: 8px; font-size: 0.84rem; font-weight: 600;"></div>

            <!-- 2-Step Wizard Stepper Bar -->
            <div style="display: flex; border-bottom: 1px solid #e2e8f0; background: #f8fafc; padding: 0.65rem 1.5rem; gap: 1rem; align-items: center; margin-top: 0.5rem;">
                <div id="stepPill1" style="display: flex; align-items: center; gap: 0.45rem; font-size: 0.8125rem; font-weight: 700; color: #4338ca; cursor: pointer;" onclick="goToOwnerStep(1)">
                    <span id="stepBadge1" style="display: inline-flex; width: 22px; height: 22px; border-radius: 50%; background: #4f46e5; color: #fff; align-items: center; justify-content: center; font-size: 0.75rem; font-weight: 700;">1</span>
                    <span>1. Owner &amp; Store Details</span>
                </div>
                <div style="flex: 1; height: 2px; background: #e2e8f0;" id="stepLine"></div>
                <div id="stepPill2" style="display: flex; align-items: center; gap: 0.45rem; font-size: 0.8125rem; font-weight: 600; color: #94a3b8; cursor: pointer;" onclick="goToOwnerStep(2)">
                    <span id="stepBadge2" style="display: inline-flex; width: 22px; height: 22px; border-radius: 50%; background: #e2e8f0; color: #64748b; align-items: center; justify-content: center; font-size: 0.75rem; font-weight: 700;">2</span>
                    <span>2. Subscription Payment</span>
                </div>
            </div>

            <form id="addOwnerForm" method="POST" action="{{ route('superadmin.owners.store') }}" enctype="multipart/form-data" novalidate>
                @csrf
                <div class="owner-modal-body" id="ownerModalBody" style="max-height: 70vh; overflow-y: auto;">
                    <!-- STEP 1: Details Container -->
                    <div id="ownerStep1">
                        <!-- Section 1: Owner Details -->
                        <div style="margin-bottom: 1.25rem;">
                            <div style="font-weight: 750; font-size: 0.875rem; color: #1e293b; display: flex; align-items: center; gap: 0.4rem; margin-bottom: 0.65rem; padding-bottom: 0.4rem; border-bottom: 1.5px solid #e2e8f0;">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#4f46e5" stroke-width="2.2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                                <span>Owner Account Details</span>
                            </div>

                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 0.75rem;">
                                <div class="owner-form-group">
                                    <label>Owner Full Name *</label>
                                    <input type="text" name="name" id="add_owner_name" class="owner-form-control" placeholder="e.g. Kasun Jayawardena" value="{{ old('name') }}" required>
                                </div>
                                <div class="owner-form-group">
                                    <label>Email Address (Login) *</label>
                                    <input type="email" name="email" id="add_owner_email" class="owner-form-control" placeholder="e.g. kasun@apexcare.com" value="{{ old('email') }}" required>
                                </div>
                            </div>

                            <div class="owner-form-group" style="margin-bottom: 0.75rem;">
                                <label>Contact Phone</label>
                                <input type="text" name="phone" id="add_owner_phone" class="owner-form-control" placeholder="e.g. 077 123 4567" value="{{ old('phone') }}">
                            </div>

                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 0.75rem;">
                                <div class="owner-form-group">
                                    <label>Password *</label>
                                    <input type="password" name="password" id="add_owner_password" class="owner-form-control" placeholder="Minimum 8 characters" required>
                                </div>
                                <div class="owner-form-group">
                                    <label>Confirm Password *</label>
                                    <input type="password" name="password_confirmation" id="add_owner_password_confirmation" class="owner-form-control" placeholder="Repeat password" required>
                                </div>
                            </div>

                            <div style="display: flex; align-items: center; gap: 0.5rem; margin-top: 0.5rem;">
                                <input type="checkbox" name="is_verified" id="add_is_verified" value="1" {{ old('is_verified', '1') ? 'checked' : '' }} style="width: 16px; height: 16px; cursor: pointer;">
                                <label for="add_is_verified" style="margin: 0; font-size: 0.8125rem; font-weight: 600; cursor: pointer; color: #334155;">
                                    Pre-verify owner email (Allows immediate live login without email verification)
                                </label>
                            </div>
                        </div>

                        <!-- Section 2: Store Workspace Under Owner -->
                        <div style="background: #f8fafc; border: 1.5px solid #e2e8f0; border-radius: 10px; padding: 1rem; margin-bottom: 0.5rem;">
                            <div style="font-weight: 750; font-size: 0.875rem; color: #1e293b; display: flex; align-items: center; justify-content: space-between; margin-bottom: 0.75rem;">
                                <div style="display: flex; align-items: center; gap: 0.4rem;">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#4f46e5" stroke-width="2.2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
                                    <span>Registered Store Workspace</span>
                                </div>
                                <button type="button" onclick="toggleExistingOption()" style="background: none; border: none; font-size: 0.75rem; color: #4f46e5; font-weight: 600; cursor: pointer; text-decoration: underline;">
                                    <span id="toggleText">Assign to existing shop instead?</span>
                                </button>
                            </div>

                            <!-- New Shop Inputs (Default) -->
                            <div id="newShopContainer" style="display: flex; flex-direction: column; gap: 0.75rem;">
                                <input type="hidden" name="shop_assignment_type" id="shop_assignment_type" value="{{ old('shop_assignment_type', 'new') }}">

                                <div class="owner-form-group">
                                    <label>Shop / Business Name *</label>
                                    <input type="text" name="shop_name" id="add_new_shop_name" class="owner-form-control" placeholder="e.g. Apex Cellular Care" value="{{ old('shop_name') }}" required>
                                </div>

                                <div class="owner-form-group">
                                    <label>Business Address</label>
                                    <input type="text" name="business_address" id="add_business_address" class="owner-form-control" placeholder="e.g. 150 Main Street, Colombo 03" value="{{ old('business_address') }}">
                                </div>

                                <div class="owner-form-group">
                                    <label>Choose Subscription Plan *</label>
                                    <select name="plan_id" id="add_plan_id" class="owner-form-control" style="font-weight: 600;">
                                        @foreach($plans as $plan)
                                            <option value="{{ $plan->id }}" {{ old('plan_id') == $plan->id ? 'selected' : '' }}>
                                                {{ $plan->name }} — LKR {{ number_format($plan->monthly_price, 0) }}/mo ({{ $plan->max_branches }} branch(es), {{ $plan->max_users }} staff)
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <!-- Existing Shop Dropdown (Hidden by default) -->
                            <div id="existingShopContainer" class="owner-form-group" style="display: none; margin-top: 0.5rem;">
                                <label>Select Existing Store Workspace *</label>
                                <select name="shop_id" id="add_shop_id" class="owner-form-control">
                                    <option value="">-- Choose Existing Shop --</option>
                                    @foreach($shops as $sh)
                                        <option value="{{ $sh->id }}" {{ old('shop_id') == $sh->id ? 'selected' : '' }}>{{ $sh->name }} (ID #{{ $sh->id }})</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- STEP 2: Subscription Payment & Verification Container -->
                    <div id="ownerStep2" style="display: none;">
                        <!-- Registration Summary Banner -->
                        <div style="background: #eef2ff; border: 1.5px solid #c7d2fe; border-radius: 10px; padding: 0.85rem 1rem; margin-bottom: 1.15rem; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.75rem;">
                            <div>
                                <div style="font-size: 0.72rem; color: #6366f1; text-transform: uppercase; font-weight: 700;">Store &amp; Primary Owner</div>
                                <div style="font-size: 0.95rem; font-weight: 800; color: #1e1b4b;" id="summaryShopName">Apex Cellular Care</div>
                                <div style="font-size: 0.78rem; color: #4338ca;" id="summaryOwnerText">Kasun Jayawardena • kasun@apexcare.com</div>
                            </div>
                            <div style="text-align: right;">
                                <div style="font-size: 0.72rem; color: #6366f1; text-transform: uppercase; font-weight: 700;">Selected Plan</div>
                                <div style="font-size: 0.95rem; font-weight: 800; color: #4338ca;" id="summaryPlanName">Starter Plan</div>
                            </div>
                        </div>

                        <!-- Section 3: Plan Payment & Verification -->
                        <div style="background: #f8fafc; border: 1.5px solid #e2e8f0; border-radius: 10px; padding: 1rem; margin-bottom: 0.5rem;">
                            <div style="font-weight: 750; font-size: 0.875rem; color: #1e293b; display: flex; align-items: center; gap: 0.4rem; margin-bottom: 0.75rem;">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#4f46e5" stroke-width="2.2"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"></rect><line x1="1" y1="10" x2="23" y2="10"></line></svg>
                                <span>Subscription Payment &amp; Activation Mode</span>
                            </div>

                            <!-- Payment Method Toggle Options -->
                            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 0.65rem; margin-bottom: 1rem;">
                                <!-- Option 1: Free Trial / Admin Active (Default) -->
                                <label id="optMethodTrial" style="border: 2px solid #4f46e5; background: #eef2ff; border-radius: 8px; padding: 0.75rem 0.65rem; cursor: pointer; display: flex; align-items: flex-start; gap: 0.45rem; transition: all 0.15s ease;">
                                    <input type="radio" name="payment_method" value="trial" checked onchange="switchOwnerPaymentMethod('trial')" style="margin-top: 0.2rem; cursor: pointer;">
                                    <div>
                                        <div style="font-weight: 750; font-size: 0.82rem; color: #3730a3; display: inline-flex; align-items: center; gap: 0.3rem;">
                                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                                            <span>Free Trial</span>
                                        </div>
                                        <div style="font-size: 0.71rem; color: #6366f1; margin-top: 0.15rem;">Instant activation (No card required)</div>
                                    </div>
                                </label>

                                <!-- Option 2: Card Payment -->
                                <label id="optMethodCard" style="border: 1.5px solid #cbd5e1; background: #ffffff; border-radius: 8px; padding: 0.75rem 0.65rem; cursor: pointer; display: flex; align-items: flex-start; gap: 0.45rem; transition: all 0.15s ease;">
                                    <input type="radio" name="payment_method" value="card" onchange="switchOwnerPaymentMethod('card')" style="margin-top: 0.2rem; cursor: pointer;">
                                    <div>
                                        <div style="font-weight: 750; font-size: 0.82rem; color: #1e293b; display: inline-flex; align-items: center; gap: 0.3rem;">
                                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"></rect><line x1="1" y1="10" x2="23" y2="10"></line></svg>
                                            <span>Debit / Card</span>
                                        </div>
                                        <div style="font-size: 0.71rem; color: #64748b; margin-top: 0.15rem;">Direct paid active status</div>
                                    </div>
                                </label>

                                <!-- Option 3: Bank Slip Upload -->
                                <label id="optMethodBank" style="border: 1.5px solid #cbd5e1; background: #ffffff; border-radius: 8px; padding: 0.75rem 0.65rem; cursor: pointer; display: flex; align-items: flex-start; gap: 0.45rem; transition: all 0.15s ease;">
                                    <input type="radio" name="payment_method" value="bank_transfer" onchange="switchOwnerPaymentMethod('bank_transfer')" style="margin-top: 0.2rem; cursor: pointer;">
                                    <div>
                                        <div style="font-weight: 750; font-size: 0.82rem; color: #1e293b; display: inline-flex; align-items: center; gap: 0.3rem;">
                                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M3 21h18"></path><path d="M5 21V10l7-5 7 5v11"></path><line x1="9" y1="14" x2="9" y2="17"></line><line x1="15" y1="14" x2="15" y2="17"></line></svg>
                                            <span>Bank Slip</span>
                                        </div>
                                        <div style="font-size: 0.71rem; color: #64748b; margin-top: 0.15rem;">Bank Approvals review</div>
                                    </div>
                                </label>
                            </div>

                            <!-- Trial Info Box -->
                            <div id="ownerTrialFields" style="background: #ffffff; border: 1px solid #bae6fd; border-radius: 8px; padding: 0.85rem 1rem; font-size: 0.8125rem; color: #0369a1; line-height: 1.45;">
                                <div style="display: flex; align-items: center; gap: 0.4rem; font-weight: 700; color: #0284c7; margin-bottom: 0.25rem;">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                    <span>Immediate Free Trial Activation</span>
                                </div>
                                Store workspace will be activated immediately with full features on trial. No credit card number or bank slip is required.
                            </div>

                            <!-- Card Payment Fields Container -->
                            <div id="ownerCardFields" style="display: none; flex-direction: column; gap: 0.75rem;">
                                <div class="owner-form-group" style="margin-bottom: 0;">
                                    <label style="font-size: 0.8125rem;">Cardholder Name</label>
                                    <input type="text" name="cardholder_name" class="owner-form-control" placeholder="Name as printed on card">
                                </div>
                                <div class="owner-form-group" style="margin-bottom: 0;">
                                    <label style="font-size: 0.8125rem;">Card Number</label>
                                    <input type="text" name="card_number" class="owner-form-control" placeholder="4242 •••• •••• 4242" maxlength="19">
                                </div>
                                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem;">
                                    <div class="owner-form-group" style="margin-bottom: 0;">
                                        <label style="font-size: 0.8125rem;">Expiry Date</label>
                                        <input type="text" name="card_expiry" class="owner-form-control" placeholder="MM/YY" maxlength="5">
                                    </div>
                                    <div class="owner-form-group" style="margin-bottom: 0;">
                                        <label style="font-size: 0.8125rem;">CVV / CVC</label>
                                        <input type="password" name="card_cvv" class="owner-form-control" placeholder="123" maxlength="4">
                                    </div>
                                </div>
                            </div>

                            <!-- Bank Transfer Fields Container -->
                            <div id="ownerBankFields" style="display: none; flex-direction: column; gap: 0.75rem;">
                                <!-- Bank Account Instructions -->
                                <div style="background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; padding: 0.75rem 0.85rem; font-size: 0.78rem; color: #334155; line-height: 1.45;">
                                    <strong>Platform Bank Account:</strong><br>
                                    <strong>Bank:</strong> Bank of Ceylon (BOC) • <strong>Account No:</strong> 0089271638<br>
                                    <strong>Branch:</strong> Corporate Branch Colombo • <strong>Name:</strong> SaaS POS Lanka (Pvt) Ltd
                                </div>

                                <div class="owner-form-group" style="margin-bottom: 0;">
                                    <label style="font-size: 0.8125rem;">Bank Deposit / Transfer Reference No. *</label>
                                    <input type="text" name="reference_number" id="owner_bank_reference" class="owner-form-control" placeholder="e.g. BOC-TXN-98421">
                                </div>

                                <div class="owner-form-group" style="margin-bottom: 0;">
                                    <label style="font-size: 0.8125rem;">Upload Payment Receipt / Bank Slip</label>
                                    <input type="file" name="receipt" class="owner-form-control" accept="image/*,.pdf" style="padding: 0.35rem 0.5rem; background: #ffffff;">
                                    <span style="font-size: 0.72rem; color: #64748b; margin-top: 0.2rem; display: block;">Supports JPG, PNG, PDF up to 5MB. Will appear in <strong>Bank Approvals</strong> for verification.</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Wizard Modal Footer Buttons -->
                <div class="owner-modal-footer">
                    <div id="footerStep1" style="display: flex; justify-content: space-between; width: 100%; gap: 0.75rem; align-items: center;">
                        <button type="button" class="btn-action btn-outline" onclick="closeOwnerModal('addOwnerModal')">Cancel</button>
                        <div style="display: flex; gap: 0.65rem;">
                            <button type="button" class="btn-action" onclick="quickRegisterOwner()" id="btnQuickRegister" style="padding: 0.5rem 1rem; font-weight: 700; background: #059669; color: #fff; border: 1px solid #059669; border-radius: 7px; display: inline-flex; align-items: center; gap: 0.35rem; cursor: pointer;">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                <span>Register Now (Free Trial)</span>
                            </button>
                            <button type="button" class="btn-action btn-primary" onclick="goToOwnerStep(2)" style="padding: 0.5rem 1.15rem; font-weight: 700; background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);">
                                Next: Payment Setup &rarr;
                            </button>
                        </div>
                    </div>
                    <div id="footerStep2" style="display: none; justify-content: space-between; width: 100%; gap: 0.75rem;">
                        <button type="button" class="btn-action btn-outline" onclick="goToOwnerStep(1)">&larr; Back to Details</button>
                        <button type="submit" class="btn-action btn-primary" id="btnSubmitOwnerRegistration" style="padding: 0.5rem 1.35rem; font-weight: 700; background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);">
                            Complete Registration &amp; Activate Store
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal: Edit Shop Owner & Store Details -->
    <div class="owner-modal-backdrop" id="editOwnerModal">
        <div class="owner-modal-box" style="max-width: 600px;">
            <div class="owner-modal-header">
                <h3>Edit Shop Owner &amp; Store</h3>
                <button type="button" class="owner-modal-close" onclick="closeOwnerModal('editOwnerModal')">&times;</button>
            </div>
            <form id="editOwnerForm" method="POST" action="">
                @csrf
                @method('PUT')
                <div class="owner-modal-body" style="max-height: 75vh; overflow-y: auto;">
                    <!-- Owner info -->
                    <div style="font-weight: 750; font-size: 0.85rem; color: #1e293b; margin-bottom: 0.65rem; padding-bottom: 0.35rem; border-bottom: 1.5px solid #e2e8f0;">
                        Owner Profile &amp; Contact
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 0.85rem;">
                        <div class="owner-form-group">
                            <label>Owner Full Name *</label>
                            <input type="text" name="name" id="edit_owner_name" class="owner-form-control" required>
                        </div>
                        <div class="owner-form-group">
                            <label>Email Address *</label>
                            <input type="email" name="email" id="edit_owner_email" class="owner-form-control" required>
                        </div>
                    </div>

                    <div class="owner-form-group" style="margin-bottom: 0.85rem;">
                        <label>Phone Number</label>
                        <input type="text" name="phone" id="edit_owner_phone" class="owner-form-control">
                    </div>

                    <!-- Store info -->
                    <div style="background: #f8fafc; border: 1.5px solid #e2e8f0; border-radius: 10px; padding: 1rem; margin-bottom: 0.85rem;">
                        <div style="font-weight: 750; font-size: 0.85rem; color: #1e293b; margin-bottom: 0.65rem;">
                            Registered Store Workspace
                        </div>
                        <div class="owner-form-group" style="margin-bottom: 0.75rem;">
                            <label>Store / Shop Name</label>
                            <input type="text" name="shop_name" id="edit_owner_shop_name" class="owner-form-control" placeholder="Store Name">
                        </div>
                        <div class="owner-form-group" style="margin-bottom: 0.75rem;">
                            <label>Business Address</label>
                            <input type="text" name="business_address" id="edit_owner_business_address" class="owner-form-control" placeholder="Address">
                        </div>
                        <div class="owner-form-group" style="margin-bottom: 0;">
                            <label>Reassign to Different Store Workspace</label>
                            <select name="shop_id" id="edit_owner_shop_id" class="owner-form-control">
                                @foreach($shops as $sh)
                                    <option value="{{ $sh->id }}">{{ $sh->name }} (ID #{{ $sh->id }})</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Password Change -->
                    <div style="background: #f8fafc; border: 1.5px solid #e2e8f0; border-radius: 10px; padding: 1rem; margin-bottom: 0.85rem;">
                        <label style="font-weight: 700; color: #1e293b; display: block; margin-bottom: 0.25rem;">Change Password (Optional)</label>
                        <p style="font-size: 0.75rem; color: #64748b; margin-bottom: 0.75rem;">Leave password fields blank to retain current password.</p>
                        
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                            <div class="owner-form-group">
                                <label style="font-size: 0.8125rem;">New Password</label>
                                <input type="password" name="password" class="owner-form-control" placeholder="Min 8 characters">
                            </div>
                            <div class="owner-form-group">
                                <label style="font-size: 0.8125rem;">Confirm New Password</label>
                                <input type="password" name="password_confirmation" class="owner-form-control" placeholder="Repeat password">
                            </div>
                        </div>
                    </div>

                    <div style="display: flex; align-items: center; gap: 0.5rem;">
                        <input type="checkbox" name="is_verified" id="edit_is_verified" value="1" style="width: 16px; height: 16px; cursor: pointer;">
                        <label for="edit_is_verified" style="margin: 0; font-size: 0.875rem; font-weight: 600; cursor: pointer; color: #1e293b;">
                            Email verified status
                        </label>
                    </div>
                </div>
                <div class="owner-modal-footer">
                    <button type="button" class="btn-action btn-outline" onclick="closeOwnerModal('editOwnerModal')">Cancel</button>
                    <button type="submit" class="btn-action btn-primary" style="padding: 0.5rem 1.25rem;">Save Changes</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Styles and Scripts -->
    <style>
        .owner-modal-backdrop {
            display: none;
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(15, 23, 42, 0.65);
            backdrop-filter: blur(4px);
            z-index: 1050;
            align-items: center;
            justify-content: center;
        }
        .owner-modal-backdrop.open {
            display: flex;
        }
        .owner-modal-box {
            background: #ffffff;
            border-radius: 12px;
            width: 100%;
            max-width: 580px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            border: 1px solid #e2e8f0;
            overflow: hidden;
            animation: modalFadeIn 0.2s ease-out;
            margin: 1rem;
        }
        .owner-modal-header {
            padding: 1.15rem 1.5rem;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #f8fafc;
        }
        .owner-modal-header h3 {
            margin: 0;
            font-size: 1.1rem;
            font-weight: 700;
            color: #0f172a;
        }
        .owner-modal-close {
            background: none;
            border: none;
            font-size: 1.5rem;
            color: #64748b;
            cursor: pointer;
            line-height: 1;
            padding: 0;
        }
        .owner-modal-close:hover {
            color: #0f172a;
        }
        .owner-modal-body {
            padding: 1.5rem;
        }
        .owner-modal-footer {
            padding: 1rem 1.5rem;
            border-top: 1px solid #e2e8f0;
            background: #f8fafc;
            display: flex;
            justify-content: flex-end;
            gap: 0.75rem;
        }
        .owner-form-group label {
            display: block;
            margin-bottom: 0.35rem;
            font-size: 0.8125rem;
            font-weight: 650;
            color: #334155;
        }
        .owner-form-control {
            width: 100%;
            padding: 0.5rem 0.85rem;
            border: 1.5px solid #cbd5e1;
            border-radius: 8px;
            font-size: 0.875rem;
            color: #1e293b;
            transition: all 0.15s ease;
        }
        .owner-form-control:focus {
            outline: none;
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15);
        }
        @keyframes modalFadeIn {
            from { opacity: 0; transform: scale(0.97); }
            to { opacity: 1; transform: scale(1); }
        }

        /* Owner Directory Card & Modern Container */
        .owner-directory-card {
            background: #ffffff;
            border-radius: 14px;
            border: 1px solid #e2e8f0;
            border-top: 3.5px solid #4f46e5;
            box-shadow: 0 4px 20px -2px rgba(15, 23, 42, 0.05), 0 2px 6px -1px rgba(15, 23, 42, 0.03);
            margin-bottom: 1.5rem;
            overflow: hidden;
        }

        .owner-card-header {
            padding: 1.15rem 1.5rem;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 1rem;
            background: #ffffff;
        }

        .owner-filter-form {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .owner-search-wrap {
            position: relative;
            display: inline-flex;
            align-items: center;
        }

        .owner-search-icon {
            position: absolute;
            left: 0.75rem;
            pointer-events: none;
            color: #94a3b8;
        }

        .owner-search-input {
            padding: 0.45rem 0.85rem 0.45rem 2.2rem;
            border: 1.5px solid #e2e8f0;
            border-radius: 8px;
            font-size: 0.84rem;
            color: #1e293b;
            min-width: 220px;
            background: #f8fafc;
            transition: all 0.15s ease;
        }

        .owner-search-input:focus {
            outline: none;
            border-color: #4f46e5;
            background: #ffffff;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.12);
        }

        .owner-select-control {
            padding: 0.45rem 0.85rem;
            border: 1.5px solid #e2e8f0;
            border-radius: 8px;
            font-size: 0.84rem;
            color: #334155;
            background: #f8fafc;
            font-weight: 550;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .owner-select-control:focus {
            outline: none;
            border-color: #4f46e5;
            background: #ffffff;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.12);
        }

        .owner-btn-filter {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.45rem 0.85rem;
            border-radius: 8px;
            font-size: 0.84rem;
            font-weight: 700;
            color: #ffffff;
            background: #4f46e5;
            border: 1px solid #4f46e5;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .owner-btn-filter:hover {
            background: #4338ca;
            border-color: #4338ca;
            transform: translateY(-1px);
        }

        .owner-btn-clear {
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
            padding: 0.45rem 0.75rem;
            border-radius: 8px;
            font-size: 0.8125rem;
            font-weight: 600;
            color: #64748b;
            background: #ffffff;
            border: 1.5px solid #e2e8f0;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .owner-btn-clear:hover {
            background: #f1f5f9;
            color: #0f172a;
        }

        .owner-btn-register {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.48rem 1.05rem;
            border-radius: 8px;
            font-size: 0.84rem;
            font-weight: 750;
            color: #ffffff;
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            border: none;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25);
            transition: all 0.18s ease;
            white-space: nowrap;
        }

        .owner-btn-register:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(79, 70, 229, 0.35);
        }

        /* Modern Table & Horizontal Scroll Container */
        .owner-table-wrapper {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: thin;
            scrollbar-color: #cbd5e1 #f8fafc;
        }

        .owner-table-wrapper::-webkit-scrollbar {
            height: 6px;
        }
        .owner-table-wrapper::-webkit-scrollbar-track {
            background: #f8fafc;
        }
        .owner-table-wrapper::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }

        .owner-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            font-size: 0.875rem;
            text-align: left;
        }

        .owner-table th {
            background: #f8fafc;
            padding: 0.85rem 1.25rem;
            font-weight: 700;
            color: #475569;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            border-bottom: 1.5px solid #e2e8f0;
            white-space: nowrap;
        }

        .owner-table td {
            padding: 0.95rem 1.25rem;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
            color: #334155;
            background: #ffffff;
            transition: all 0.15s ease;
        }

        .owner-table tbody tr:hover td {
            background: #fbfcfe;
        }

        .owner-table tbody tr:last-child td {
            border-bottom: none;
        }

        /* Shop Owner Info */
        .owner-avatar {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            font-weight: 800;
            font-size: 0.92rem;
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.12);
            flex-shrink: 0;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.2);
        }

        .owner-name-title {
            font-size: 0.9125rem;
            font-weight: 750;
            color: #0f172a;
            display: flex;
            align-items: center;
            gap: 0.4rem;
            line-height: 1.3;
        }

        .owner-role-badge {
            font-size: 0.65rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #4f46e5;
            background: #eef2ff;
            border: 1px solid #c7d2fe;
            padding: 0.05rem 0.35rem;
            border-radius: 4px;
        }

        .owner-email-sub {
            font-size: 0.775rem;
            color: #64748b;
            display: flex;
            align-items: center;
            gap: 0.3rem;
            margin-top: 0.15rem;
        }

        /* Contact Phone Chip */
        .owner-phone-chip {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.22rem 0.58rem;
            border-radius: 6px;
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            color: #166534;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 0.8rem;
            font-weight: 600;
            white-space: nowrap;
        }

        .owner-phone-empty {
            font-size: 0.75rem;
            color: #94a3b8;
            font-style: italic;
        }

        /* Registered Store Workspace */
        .owner-store-link {
            font-size: 0.9125rem;
            font-weight: 750;
            color: #3730a3;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            transition: color 0.15s ease;
        }

        .owner-store-link:hover {
            color: #4f46e5;
            text-decoration: underline;
        }

        .owner-store-sub {
            font-size: 0.75rem;
            color: #64748b;
            margin-top: 0.2rem;
            display: flex;
            align-items: center;
            gap: 0.35rem;
            flex-wrap: wrap;
        }

        .owner-store-id {
            background: #f1f5f9;
            color: #475569;
            padding: 0.08rem 0.35rem;
            border-radius: 4px;
            font-weight: 600;
            font-size: 0.72rem;
        }

        .owner-store-address {
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
            color: #64748b;
            font-size: 0.75rem;
        }

        .owner-branch-chip {
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
            font-size: 0.725rem;
            font-weight: 650;
            color: #0369a1;
            background: #f0f9ff;
            border: 1px solid #bae6fd;
            padding: 0.12rem 0.45rem;
            border-radius: 6px;
        }

        /* Subscription Plan Badges */
        .plan-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.22rem 0.65rem;
            border-radius: 6px;
            font-size: 0.775rem;
            font-weight: 700;
            letter-spacing: 0.01em;
            white-space: nowrap;
        }

        .plan-badge-starter {
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #1d4ed8;
        }

        .plan-badge-growth {
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #047857;
        }

        .plan-badge-enterprise {
            background: #faf5ff;
            border: 1px solid #ddd6fe;
            color: #6d28d9;
        }

        .plan-price-tag {
            font-size: 0.75rem;
            font-weight: 650;
            color: #475569;
            margin-top: 0.25rem;
        }

        /* Status & Verification Badges */
        .owner-status-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.2rem 0.6rem;
            border-radius: 9999px;
            font-size: 0.725rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.03em;
        }

        .owner-status-badge.status-trial {
            background: #eef2ff;
            border: 1px solid #c7d2fe;
            color: #4338ca;
        }

        .owner-status-badge.status-active {
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #065f46;
        }

        .owner-status-badge.status-suspended {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
        }

        .pulse-dot-green {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #10b981;
            box-shadow: 0 0 0 2px rgba(16, 185, 129, 0.3);
        }

        .owner-verif-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
            font-size: 0.72rem;
            font-weight: 650;
            padding: 0.12rem 0.45rem;
            border-radius: 4px;
        }

        .owner-verif-badge.verif-active {
            background: #f0fdf4;
            color: #15803d;
            border: 1px solid #bbf7d0;
        }

        .owner-verif-badge.verif-unverified {
            background: #fffbeb;
            color: #b45309;
            border: 1px solid #fde68a;
        }

        /* Joined Column & NEW Pill */
        .owner-new-badge {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: #ffffff;
            font-size: 0.65rem;
            font-weight: 800;
            padding: 0.05rem 0.35rem;
            border-radius: 4px;
            letter-spacing: 0.04em;
            box-shadow: 0 1px 4px rgba(16, 185, 129, 0.4);
            animation: pulseNew 2s infinite;
        }

        @keyframes pulseNew {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.75; }
        }

        /* Action Toolbar Buttons */
        .owner-action-toolbar {
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
            justify-content: flex-end;
            white-space: nowrap;
        }

        .owner-btn-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.3rem;
            height: 29px;
            padding: 0 0.55rem;
            border-radius: 6px;
            font-size: 0.76rem;
            font-weight: 650;
            border: 1px solid transparent;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.15s ease;
            box-sizing: border-box;
            line-height: 1;
        }

        .owner-btn-access {
            background: linear-gradient(135deg, #4f46e5 0%, #6366f1 100%);
            color: #ffffff;
            box-shadow: 0 2px 4px rgba(79, 70, 229, 0.2);
        }
        .owner-btn-access:hover {
            background: linear-gradient(135deg, #4338ca 0%, #4f46e5 100%);
            color: #ffffff;
            transform: translateY(-1px);
            box-shadow: 0 3px 8px rgba(79, 70, 229, 0.35);
        }

        .owner-btn-store {
            background: #ffffff;
            border-color: #cbd5e1;
            color: #334155;
        }
        .owner-btn-store:hover {
            background: #f8fafc;
            border-color: #94a3b8;
            color: #0f172a;
            transform: translateY(-1px);
        }

        .owner-btn-activate {
            background: #f0fdf4;
            border-color: #86efac;
            color: #166534;
        }
        .owner-btn-activate:hover {
            background: #dcfce7;
            border-color: #4ade80;
            transform: translateY(-1px);
        }

        .owner-btn-suspend {
            background: #fffbeb;
            border-color: #fde68a;
            color: #b45309;
        }
        .owner-btn-suspend:hover {
            background: #fef3c7;
            border-color: #fcd34d;
            transform: translateY(-1px);
        }

        .owner-btn-edit {
            background: #ffffff;
            border-color: #cbd5e1;
            color: #334155;
        }
        .owner-btn-edit:hover {
            background: #f8fafc;
            border-color: #94a3b8;
            color: #0f172a;
            transform: translateY(-1px);
        }

        .owner-btn-delete {
            width: 29px;
            padding: 0;
            background: #ffffff;
            border-color: #fecaca;
            color: #dc2626;
        }
        .owner-btn-delete:hover {
            background: #ef4444;
            border-color: #ef4444;
            color: #ffffff;
            transform: translateY(-1px);
            box-shadow: 0 2px 6px rgba(239, 68, 68, 0.3);
        }

        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
    </style>

    <script>
        function showAddOwnerAlert(message, type = 'error') {
            const alertEl = document.getElementById('addOwnerAlert');
            if (!alertEl) return;
            alertEl.style.display = 'block';
            if (type === 'error') {
                alertEl.style.background = '#fef2f2';
                alertEl.style.border = '1px solid #fecaca';
                alertEl.style.color = '#991b1b';
            } else {
                alertEl.style.background = '#ecfdf5';
                alertEl.style.border = '1px solid #a7f3d0';
                alertEl.style.color = '#065f46';
            }
            alertEl.innerHTML = message;
            const modalBox = document.getElementById('addOwnerModal')?.querySelector('.owner-modal-box');
            if (modalBox) modalBox.scrollTop = 0;
            const body = document.getElementById('ownerModalBody');
            if (body) body.scrollTop = 0;
        }

        function clearAddOwnerAlert() {
            const alertEl = document.getElementById('addOwnerAlert');
            if (alertEl) {
                alertEl.style.display = 'none';
                alertEl.innerHTML = '';
            }
        }

        function openOwnerModal(id) {
            const el = document.getElementById(id);
            if (el) {
                if (id === 'addOwnerModal') {
                    clearAddOwnerAlert();
                    goToOwnerStep(1);
                }
                el.classList.add('open');
            }
        }

        function closeOwnerModal(id) {
            const el = document.getElementById(id);
            if (el) {
                if (id === 'addOwnerModal') {
                    clearAddOwnerAlert();
                    goToOwnerStep(1);
                }
                el.classList.remove('open');
            }
        }

        window.addEventListener('click', function(e) {
            if (e.target.classList.contains('owner-modal-backdrop')) {
                e.target.classList.remove('open');
            }
        });

        function validateOwnerStep1() {
            clearAddOwnerAlert();
            const nameInput = document.getElementById('add_owner_name');
            const emailInput = document.getElementById('add_owner_email');
            const passInput = document.getElementById('add_owner_password');
            const passConfirm = document.getElementById('add_owner_password_confirmation');
            const shopNameInput = document.getElementById('add_new_shop_name');
            const existingShopSelect = document.getElementById('add_shop_id');
            const assignmentType = document.getElementById('shop_assignment_type')?.value || 'new';

            if (!nameInput || !nameInput.value.trim()) {
                showAddOwnerAlert('Please enter the owner full name.');
                if (nameInput) nameInput.focus();
                return false;
            }

            if (!emailInput || !emailInput.value.trim()) {
                showAddOwnerAlert('Please enter the owner login email address.');
                if (emailInput) emailInput.focus();
                return false;
            }

            const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailPattern.test(emailInput.value.trim())) {
                showAddOwnerAlert('Please enter a valid email address (e.g. owner@example.com).');
                emailInput.focus();
                return false;
            }

            if (!passInput || !passInput.value) {
                showAddOwnerAlert('Please provide an account password.');
                if (passInput) passInput.focus();
                return false;
            }

            if (passInput.value.length < 8) {
                showAddOwnerAlert('Password must be at least 8 characters long.');
                passInput.focus();
                return false;
            }

            if (passConfirm && passConfirm.value !== passInput.value) {
                showAddOwnerAlert('Password confirmation does not match the password.');
                passConfirm.focus();
                return false;
            }

            if (assignmentType === 'new') {
                if (!shopNameInput || !shopNameInput.value.trim()) {
                    showAddOwnerAlert('Please enter a shop / business name for the new store workspace.');
                    if (shopNameInput) shopNameInput.focus();
                    return false;
                }
            } else {
                if (!existingShopSelect || !existingShopSelect.value) {
                    showAddOwnerAlert('Please choose an existing store workspace to assign.');
                    if (existingShopSelect) existingShopSelect.focus();
                    return false;
                }
            }

            return true;
        }

        function goToOwnerStep(step) {
            clearAddOwnerAlert();
            const step1 = document.getElementById('ownerStep1');
            const step2 = document.getElementById('ownerStep2');
            const footer1 = document.getElementById('footerStep1');
            const footer2 = document.getElementById('footerStep2');
            const pill1 = document.getElementById('stepPill1');
            const pill2 = document.getElementById('stepPill2');
            const badge1 = document.getElementById('stepBadge1');
            const badge2 = document.getElementById('stepBadge2');
            const line = document.getElementById('stepLine');
            const modalBody = document.getElementById('ownerModalBody');

            if (step === 2) {
                if (!validateOwnerStep1()) return;

                const nameInput = document.getElementById('add_owner_name');
                const emailInput = document.getElementById('add_owner_email');
                const shopNameInput = document.getElementById('add_new_shop_name');
                const existingShopSelect = document.getElementById('add_shop_id');
                const assignmentType = document.getElementById('shop_assignment_type')?.value || 'new';

                // Populate Step 2 Summary Banner
                const storeName = assignmentType === 'new'
                    ? (shopNameInput ? shopNameInput.value.trim() : 'Store Workspace')
                    : (existingShopSelect && existingShopSelect.selectedOptions[0] ? existingShopSelect.selectedOptions[0].text : 'Existing Store');

                const ownerName = nameInput ? nameInput.value.trim() : '';
                const ownerEmail = emailInput ? emailInput.value.trim() : '';
                const planSelect = document.getElementById('add_plan_id');
                const planText = planSelect && planSelect.selectedOptions[0] ? planSelect.selectedOptions[0].text : 'Standard Plan';

                const summaryShop = document.getElementById('summaryShopName');
                const summaryOwner = document.getElementById('summaryOwnerText');
                const summaryPlan = document.getElementById('summaryPlanName');

                if (summaryShop) summaryShop.textContent = storeName;
                if (summaryOwner) summaryOwner.textContent = `${ownerName} • ${ownerEmail}`;
                if (summaryPlan) summaryPlan.textContent = planText.split('—')[0] ? planText.split('—')[0].trim() : planText;

                // Toggle visibility
                if (step1) step1.style.display = 'none';
                if (step2) step2.style.display = 'block';
                if (footer1) footer1.style.display = 'none';
                if (footer2) footer2.style.display = 'flex';

                // Update Stepper pills
                if (pill1) {
                    pill1.style.color = '#059669';
                    if (badge1) {
                        badge1.style.background = '#10b981';
                        badge1.innerHTML = '&#10003;';
                    }
                }
                if (pill2) {
                    pill2.style.color = '#4338ca';
                    pill2.style.fontWeight = '700';
                    if (badge2) {
                        badge2.style.background = '#4f46e5';
                        badge2.style.color = '#ffffff';
                    }
                }
                if (line) line.style.background = '#10b981';
                if (modalBody) modalBody.scrollTop = 0;
            } else {
                // Return to Step 1
                if (step1) step1.style.display = 'block';
                if (step2) step2.style.display = 'none';
                if (footer1) footer1.style.display = 'flex';
                if (footer2) footer2.style.display = 'none';

                // Reset Stepper pills
                if (pill1) {
                    pill1.style.color = '#4338ca';
                    if (badge1) {
                        badge1.style.background = '#4f46e5';
                        badge1.textContent = '1';
                    }
                }
                if (pill2) {
                    pill2.style.color = '#94a3b8';
                    pill2.style.fontWeight = '600';
                    if (badge2) {
                        badge2.style.background = '#e2e8f0';
                        badge2.style.color = '#64748b';
                    }
                }
                if (line) line.style.background = '#e2e8f0';
                if (modalBody) modalBody.scrollTop = 0;
            }
        }

        let isExistingMode = false;
        function toggleExistingOption() {
            isExistingMode = !isExistingMode;
            const newWrap = document.getElementById('newShopContainer');
            const existingWrap = document.getElementById('existingShopContainer');
            const toggleText = document.getElementById('toggleText');
            const typeInput = document.getElementById('shop_assignment_type');
            const newShopInput = document.getElementById('add_new_shop_name');
            const existingSelect = document.getElementById('add_shop_id');

            if (isExistingMode) {
                if (newWrap) newWrap.style.display = 'none';
                if (existingWrap) existingWrap.style.display = 'block';
                if (toggleText) toggleText.textContent = '← Register brand new shop instead';
                if (typeInput) typeInput.value = 'existing';
                if (newShopInput) newShopInput.removeAttribute('required');
                if (existingSelect) existingSelect.setAttribute('required', 'required');
            } else {
                if (newWrap) newWrap.style.display = 'flex';
                if (existingWrap) existingWrap.style.display = 'none';
                if (toggleText) toggleText.textContent = 'Assign to existing shop instead?';
                if (typeInput) typeInput.value = 'new';
                if (newShopInput) newShopInput.setAttribute('required', 'required');
                if (existingSelect) existingSelect.removeAttribute('required');
            }
        }

        function toggleShopAssignment(type) {
            const existingWrap = document.getElementById('existingShopContainer');
            const newWrap = document.getElementById('newShopContainer');
            const shopSelect = document.getElementById('add_shop_id');
            const newShopInput = document.getElementById('add_new_shop_name');
            const typeInput = document.getElementById('shop_assignment_type');

            if (type === 'new') {
                if (existingWrap) existingWrap.style.display = 'none';
                if (newWrap) newWrap.style.display = 'flex';
                if (typeInput) typeInput.value = 'new';
                if (shopSelect) shopSelect.removeAttribute('required');
                if (newShopInput) newShopInput.setAttribute('required', 'required');
            } else {
                if (existingWrap) existingWrap.style.display = 'block';
                if (newWrap) newWrap.style.display = 'none';
                if (typeInput) typeInput.value = 'existing';
                if (shopSelect) shopSelect.setAttribute('required', 'required');
                if (newShopInput) newShopInput.removeAttribute('required');
            }
        }

        function switchOwnerPaymentMethod(method) {
            const trialFields = document.getElementById('ownerTrialFields');
            const cardFields = document.getElementById('ownerCardFields');
            const bankFields = document.getElementById('ownerBankFields');
            const optTrial = document.getElementById('optMethodTrial');
            const optCard = document.getElementById('optMethodCard');
            const optBank = document.getElementById('optMethodBank');
            const bankRef = document.getElementById('owner_bank_reference');
            const submitBtn = document.getElementById('btnSubmitOwnerRegistration');

            [optTrial, optCard, optBank].forEach(el => {
                if (el) {
                    el.style.border = '1.5px solid #cbd5e1';
                    el.style.background = '#ffffff';
                }
            });

            if (method === 'bank_transfer') {
                if (trialFields) trialFields.style.display = 'none';
                if (cardFields) cardFields.style.display = 'none';
                if (bankFields) bankFields.style.display = 'flex';
                if (optBank) {
                    optBank.style.border = '2px solid #4f46e5';
                    optBank.style.background = '#eef2ff';
                }
                if (bankRef) bankRef.setAttribute('required', 'required');
                if (submitBtn) submitBtn.textContent = 'Register Store & Submit Slip for Approval';
            } else if (method === 'card') {
                if (trialFields) trialFields.style.display = 'none';
                if (cardFields) cardFields.style.display = 'flex';
                if (bankFields) bankFields.style.display = 'none';
                if (optCard) {
                    optCard.style.border = '2px solid #4f46e5';
                    optCard.style.background = '#eef2ff';
                }
                if (bankRef) bankRef.removeAttribute('required');
                if (submitBtn) submitBtn.textContent = 'Complete Registration & Activate Card';
            } else {
                // trial (default)
                if (trialFields) trialFields.style.display = 'block';
                if (cardFields) cardFields.style.display = 'none';
                if (bankFields) bankFields.style.display = 'none';
                if (optTrial) {
                    optTrial.style.border = '2px solid #4f46e5';
                    optTrial.style.background = '#eef2ff';
                }
                if (bankRef) bankRef.removeAttribute('required');
                if (submitBtn) submitBtn.textContent = 'Complete Registration & Activate Store';
            }
        }

        async function submitOwnerFormViaAjax(form, triggeringBtnId) {
            clearAddOwnerAlert();
            const btn = document.getElementById(triggeringBtnId) || document.getElementById('btnSubmitOwnerRegistration');
            const originalText = btn ? btn.innerHTML : '';
            if (btn) {
                btn.disabled = true;
                btn.innerHTML = `<span style="display:inline-flex; align-items:center; gap:0.4rem;"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="animation: spin 1s linear infinite;"><line x1="12" y1="2" x2="12" y2="6"></line><line x1="12" y1="18" x2="12" y2="22"></line><line x1="4.93" y1="4.93" x2="7.76" y2="7.76"></line><line x1="16.24" y1="16.24" x2="19.07" y2="19.07"></line><line x1="2" y1="12" x2="6" y2="12"></line><line x1="18" y1="12" x2="22" y2="12"></line><line x1="4.93" y1="19.07" x2="7.76" y2="16.24"></line><line x1="16.24" y1="7.76" x2="19.07" y2="4.93"></line></svg> Registering...</span>`;
            }

            try {
                const formData = new FormData(form);
                const res = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    },
                    body: formData
                });

                const data = await res.json().catch(() => ({}));

                if (res.ok && (res.status === 200 || res.status === 201 || data.success)) {
                    showAddOwnerAlert(data.message || 'Store and owner registered successfully! Refreshing...', 'success');
                    setTimeout(() => {
                        window.location.href = data.redirect || window.location.pathname;
                    }, 500);
                    return;
                }

                // Handle 422 validation errors
                if (res.status === 422 && data.errors) {
                    const errorList = Object.values(data.errors).flat().map(msg => `<li>${msg}</li>`).join('');
                    showAddOwnerAlert(`<strong>Please correct the following errors:</strong><ul style="margin: 0.35rem 0 0; padding-left: 1.2rem;">${errorList}</ul>`, 'error');

                    const step1Fields = ['name', 'email', 'phone', 'password', 'password_confirmation', 'shop_name', 'shop_id'];
                    const hasStep1Error = Object.keys(data.errors).some(k => step1Fields.includes(k));
                    if (hasStep1Error) {
                        goToOwnerStep(1);
                    }
                } else {
                    showAddOwnerAlert(data.message || 'An error occurred during registration. Please check your inputs and try again.', 'error');
                }
            } catch (err) {
                showAddOwnerAlert('Network error occurred. Please try again: ' + err.message, 'error');
            } finally {
                if (btn) {
                    btn.disabled = false;
                    btn.innerHTML = originalText;
                }
            }
        }

        function quickRegisterOwner() {
            if (!validateOwnerStep1()) return;
            const form = document.getElementById('addOwnerForm');
            if (!form) return;
            const trialRadio = form.querySelector('input[name="payment_method"][value="trial"]');
            if (trialRadio) trialRadio.checked = true;
            switchOwnerPaymentMethod('trial');
            submitOwnerFormViaAjax(form, 'btnQuickRegister');
        }

        function openEditOwnerModal(owner, shop) {
            const form = document.getElementById('editOwnerForm');
            if (form) form.action = `/super-admin/owners/${owner.id}`;

            const nameEl = document.getElementById('edit_owner_name');
            const emailEl = document.getElementById('edit_owner_email');
            const phoneEl = document.getElementById('edit_owner_phone');
            const shopNameEl = document.getElementById('edit_owner_shop_name');
            const shopAddressEl = document.getElementById('edit_owner_business_address');
            const shopEl = document.getElementById('edit_owner_shop_id');
            const verEl = document.getElementById('edit_is_verified');

            if (nameEl) nameEl.value = owner.name || '';
            if (emailEl) emailEl.value = owner.email || '';
            if (phoneEl) phoneEl.value = owner.phone || '';
            if (shopEl) shopEl.value = owner.shop_id || '';
            if (shopNameEl) shopNameEl.value = (shop && shop.name) ? shop.name : (owner.shop ? owner.shop.name : '');
            if (shopAddressEl) shopAddressEl.value = (shop && shop.address) ? shop.address : (owner.shop ? owner.shop.address : '');
            if (verEl) verEl.checked = !!owner.email_verified_at;

            openOwnerModal('editOwnerModal');
        }

        document.addEventListener('DOMContentLoaded', function() {
            const addForm = document.getElementById('addOwnerForm');
            if (addForm) {
                addForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    if (!validateOwnerStep1()) {
                        goToOwnerStep(1);
                        return;
                    }
                    submitOwnerFormViaAjax(addForm, 'btnSubmitOwnerRegistration');
                });
            }

            @if(isset($errors) && $errors->any())
                openOwnerModal('addOwnerModal');
            @endif
        });

        window.openOwnerModal = openOwnerModal;
        window.closeOwnerModal = closeOwnerModal;
        window.goToOwnerStep = goToOwnerStep;
        window.toggleExistingOption = toggleExistingOption;
        window.toggleShopAssignment = toggleShopAssignment;
        window.switchOwnerPaymentMethod = switchOwnerPaymentMethod;
        window.openEditOwnerModal = openEditOwnerModal;
        window.quickRegisterOwner = quickRegisterOwner;
    </script>
@endsection
