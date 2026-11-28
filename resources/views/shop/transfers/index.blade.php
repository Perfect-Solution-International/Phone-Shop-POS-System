@extends('layouts.shop')

@section('title', 'Branch Stock Transfers')
@section('page-title', 'Branch-to-Branch Stock Transfers')

@section('content')
<!-- Store Management Unified Sub-Navigation Tabs -->
<div class="shop-subnav-tabs no-print" style="display: flex; gap: 0.45rem; margin-bottom: 1.1rem; border-bottom: 2px solid #e2e8f0; padding-bottom: 0.75rem; overflow-x: auto; align-items: center;">
    <a href="{{ route('shop.outlets.index') }}" class="btn btn-sm {{ request()->routeIs('shop.outlets*') ? 'btn-primary' : 'btn-secondary' }}" style="border-radius: 8px; font-weight: 700; display: inline-flex; align-items: center; gap: 0.45rem; padding: 0.45rem 0.85rem; text-decoration: none; white-space: nowrap;">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M3 21h18"></path><path d="M5 21V7l8-4v18"></path><path d="M19 21V11l-6-3"></path><line x1="9" y1="9" x2="9" y2="9.01"></line><line x1="9" y1="13" x2="9" y2="13.01"></line><line x1="9" y1="17" x2="9" y2="17.01"></line></svg>
        <span>Outlets &amp; Branches</span>
    </a>
    <a href="{{ route('shop.transfers.index') }}" class="btn btn-sm {{ request()->routeIs('shop.transfers*') ? 'btn-primary' : 'btn-secondary' }}" style="border-radius: 8px; font-weight: 700; display: inline-flex; align-items: center; gap: 0.45rem; padding: 0.45rem 0.85rem; text-decoration: none; white-space: nowrap;">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M16 3h5v5"></path><path d="M4 20L21 3"></path><path d="M21 16v5h-5"></path><path d="M15 15l6 6"></path><path d="M4 4l5 5"></path></svg>
        <span>Branch Transfers</span>
    </a>
    <a href="{{ route('shop.staff') }}" class="btn btn-sm {{ request()->routeIs('shop.staff*') ? 'btn-primary' : 'btn-secondary' }}" style="border-radius: 8px; font-weight: 700; display: inline-flex; align-items: center; gap: 0.45rem; padding: 0.45rem 0.85rem; text-decoration: none; white-space: nowrap;">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
        <span>Staff &amp; Payroll</span>
    </a>
    <a href="{{ route('shop.subscription.index') }}" class="btn btn-sm {{ request()->routeIs('shop.subscription*') ? 'btn-primary' : 'btn-secondary' }}" style="border-radius: 8px; font-weight: 700; display: inline-flex; align-items: center; gap: 0.45rem; padding: 0.45rem 0.85rem; text-decoration: none; white-space: nowrap;">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"></rect><line x1="1" y1="10" x2="23" y2="10"></line></svg>
        <span>Subscription &amp; Billing</span>
    </a>
    <a href="{{ route('shop.settings') }}" class="btn btn-sm {{ request()->routeIs('shop.settings*') ? 'btn-primary' : 'btn-secondary' }}" style="border-radius: 8px; font-weight: 700; display: inline-flex; align-items: center; gap: 0.45rem; padding: 0.45rem 0.85rem; text-decoration: none; white-space: nowrap;">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="3"></circle><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path></svg>
        <span>Store Settings</span>
    </a>
</div>

<!-- Metric Cards -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1rem; margin-bottom: 1.5rem;">
    <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 1.25rem 1.5rem; box-shadow: 0 1px 3px rgba(0,0,0,0.04);">
        <span style="font-size: 0.72rem; font-weight: 700; text-transform: uppercase; color: #64748b; display: block;">Total Transfers Logged</span>
        <div style="font-size: 1.6rem; font-weight: 800; color: #0f172a; margin-top: 0.35rem;">
            {{ number_format($transfers->total()) }}
        </div>
        <div style="font-size: 0.75rem; color: #64748b; margin-top: 0.25rem;">Inter-branch movements</div>
    </div>

    <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 1.25rem 1.5rem; box-shadow: 0 1px 3px rgba(0,0,0,0.04);">
        <span style="font-size: 0.72rem; font-weight: 700; text-transform: uppercase; color: #64748b; display: block;">Currently In Transit</span>
        <div style="font-size: 1.6rem; font-weight: 800; color: #d97706; margin-top: 0.35rem;">
            {{ number_format($inTransitCount) }}
        </div>
        <div style="font-size: 0.75rem; color: #d97706; margin-top: 0.25rem;">Awaiting receiving confirmation</div>
    </div>

    <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 1.25rem 1.5rem; box-shadow: 0 1px 3px rgba(0,0,0,0.04);">
        <span style="font-size: 0.72rem; font-weight: 700; text-transform: uppercase; color: #64748b; display: block;">Received &amp; Completed</span>
        <div style="font-size: 1.6rem; font-weight: 800; color: #166534; margin-top: 0.35rem;">
            {{ number_format($completedCount) }}
        </div>
        <div style="font-size: 0.75rem; color: #166534; margin-top: 0.25rem;">Stock updated at target branch</div>
    </div>

    <div style="display: flex; align-items: center; justify-content: flex-end;">
        <button type="button" class="btn btn-primary" onclick="openModal('transferModal')" style="width: 100%; height: 100%; max-height: 52px; font-weight: 700;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="17 1 21 5 17 9"></polyline><path d="M3 11V9a4 4 0 0 1 4-4h14"></path><polyline points="7 23 3 19 7 15"></polyline><path d="M21 13v2a4 4 0 0 1-4 4H3"></path></svg>
            Dispatch Branch Transfer
        </button>
    </div>
</div>

<div class="card">
    <div class="card-header" style="flex-wrap: wrap; gap: 1rem;">
        <form method="GET" action="{{ route('shop.transfers.index') }}" style="display: flex; gap: 0.75rem; flex: 1; flex-wrap: wrap;">
            <select name="status" class="form-control" style="max-width: 170px;" onchange="this.form.submit()">
                <option value="">All Statuses</option>
                <option value="in_transit" {{ request('status') === 'in_transit' ? 'selected' : '' }}>In Transit (Pending)</option>
                <option value="received" {{ request('status') === 'received' ? 'selected' : '' }}>Received / Confirmed</option>
                <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
            </select>
            <button type="submit" class="btn btn-secondary btn-sm">Filter</button>
            @if(request()->has('status'))
                <a href="{{ route('shop.transfers.index') }}" class="btn btn-secondary btn-sm" style="color: #64748b;">Clear</a>
            @endif
        </form>
    </div>

    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Transfer #</th>
                    <th>Date Dispatched</th>
                    <th>Source &rarr; Destination</th>
                    <th>Transferred Items</th>
                    <th>Dispatched By</th>
                    <th>Status</th>
                    <th style="text-align: right;">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transfers as $trf)
                <tr>
                    <td>
                        <strong style="color: #4f46e5; font-family: monospace; font-size: 0.9375rem;">
                            {{ $trf->transfer_number }}
                        </strong>
                    </td>
                    <td style="font-size: 0.8125rem; color: #64748b; white-space: nowrap;">
                        {{ $trf->created_at->format('M d, Y H:i') }}
                    </td>
                    <td>
                        <div style="font-size: 0.875rem; font-weight: 700; color: #0f172a;">
                            {{ $trf->fromOutlet->name ?? 'Main' }}
                            <span style="color: #64748b; font-weight: 400;">&rarr;</span>
                            <span style="color: #4f46e5;">{{ $trf->toOutlet->name ?? 'Branch' }}</span>
                        </div>
                    </td>
                    <td>
                        @foreach($trf->items as $item)
                            <div style="font-size: 0.8125rem; color: #334155;">
                                &bull; {{ $item->item_name }} (x{{ $item->quantity }})
                            </div>
                        @endforeach
                    </td>
                    <td style="font-size: 0.8125rem; color: #64748b;">
                        {{ $trf->dispatchedByUser->name ?? 'Staff' }}
                    </td>
                    <td>
                        @if($trf->status === 'in_transit')
                            <span class="badge badge-warning" style="display: inline-flex; align-items: center; gap: 0.25rem;">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="3" width="15" height="13"></rect><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon><circle cx="5.5" cy="18.5" r="2.5"></circle><circle cx="18.5" cy="18.5" r="2.5"></circle></svg>
                                In Transit
                            </span>
                        @elseif($trf->status === 'received')
                            <span class="badge badge-success">✓ Received</span>
                        @else
                            <span class="badge" style="background: #f1f5f9; color: #64748b;">Cancelled</span>
                        @endif
                    </td>
                    <td style="text-align: right; white-space: nowrap;">
                        @if($trf->status === 'in_transit')
                            <form action="{{ route('shop.transfers.receive', $trf) }}" method="POST" style="display: inline-block;">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-sm btn-primary" style="padding: 0.25rem 0.6rem; font-size: 0.75rem;" onclick="return confirm('Confirm receipt of transfer {{ $trf->transfer_number }} into your branch stock?')">
                                    ✓ Confirm Receipt
                                </button>
                            </form>
                            <form action="{{ route('shop.transfers.cancel', $trf) }}" method="POST" style="display: inline-block;">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-sm btn-secondary" style="padding: 0.25rem 0.6rem; font-size: 0.75rem;" onclick="return confirm('Cancel this transfer and revert items?')">
                                    ✕ Cancel
                                </button>
                            </form>
                        @endif
                        <button type="button" class="btn btn-secondary btn-sm" onclick='viewTransferChallan(@json($trf))' style="padding: 0.25rem 0.6rem; font-size: 0.75rem; display: inline-flex; align-items: center; gap: 0.25rem;">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 6 2 18 2 18 9"></polyline><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path><rect x="6" y="14" width="12" height="8"></rect></svg>
                            Print
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align: center; padding: 3rem; color: #94a3b8;">
                        No branch stock transfers recorded. Click "+ Dispatch Branch Transfer" to move serialized phones or accessories between shop branches.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($transfers->hasPages())
    <div style="padding: 1rem 1.5rem; border-top: 1px solid var(--surface-border);">
        {{ $transfers->links() }}
    </div>
    @endif
</div>

<!-- Modal: Dispatch Transfer (Multi-Item) -->
<div class="modal-backdrop" id="transferModal">
    <div class="modal-box" style="max-width: 680px;">
        <div class="modal-header">
            <h3>Dispatch Branch Stock Transfer</h3>
            <button type="button" class="modal-close" onclick="closeModal('transferModal')">&times;</button>
        </div>
        <form id="dispatchTransferForm" action="{{ route('shop.transfers.store') }}" method="POST">
            @csrf
            <div class="modal-body">
                <div class="form-row">
                    <div class="form-group">
                        <label>Source Branch (From) *</label>
                        <select name="from_outlet_id" id="selFromOutlet" class="form-control" required onchange="refreshTransferItemOptions()">
                            @foreach($outlets as $out)
                                <option value="{{ $out->id }}" {{ (session('active_outlet_id') == $out->id) ? 'selected' : '' }}>{{ $out->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Destination Branch (To) *</label>
                        <select name="to_outlet_id" id="selToOutlet" class="form-control" required>
                            <option value="">— Select Destination —</option>
                            @foreach($outlets as $out)
                                <option value="{{ $out->id }}">{{ $out->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.6rem;">
                    <label style="margin: 0; font-weight: 700;">Items to Transfer *</label>
                    <button type="button" class="btn btn-secondary btn-sm" onclick="addTransferItemRow()">+ Add Another Item</button>
                </div>

                <div id="transferItemsContainer" style="display: flex; flex-direction: column; gap: 0.75rem; margin-bottom: 1rem;">
                    <!-- Rows rendered via JS -->
                </div>

                <div class="form-group" style="margin-bottom: 0;">
                    <label>Transfer Instructions / Notes</label>
                    <textarea name="notes" class="form-control" rows="2" placeholder="e.g. Dispatched via shop driver Kamal for customer reservation."></textarea>
                </div>
            </div>
            <div style="padding: 1rem 1.5rem; border-top: 1px solid var(--surface-border); display: flex; justify-content: flex-end; gap: 0.5rem;">
                <button type="button" class="btn btn-secondary" onclick="closeModal('transferModal')">Cancel</button>
                <button type="submit" class="btn btn-primary">Dispatch Stock Transfer</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal: Transfer Challan Print -->
<div class="modal-backdrop" id="challanModal">
    <div class="modal-box" style="max-width: 520px; font-family: monospace;">
        <div class="modal-header no-print">
            <h3>Branch Transfer Dispatch Challan</h3>
            <button type="button" class="modal-close" onclick="closeModal('challanModal')">&times;</button>
        </div>
        <div class="modal-body" id="challanContent">
            <!-- Dynamically populated -->
        </div>
        <div class="no-print" style="padding: 1rem 1.5rem; border-top: 1px solid var(--surface-border); display: flex; justify-content: flex-end; gap: 0.5rem;">
            <button type="button" class="btn btn-secondary" onclick="closeModal('challanModal')">Close</button>
            <button type="button" class="btn btn-primary" onclick="printTransferChallan()" style="display: inline-flex; align-items: center; gap: 0.35rem;">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 6 2 18 2 18 9"></polyline><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path><rect x="6" y="14" width="12" height="8"></rect></svg>
                Print Challan
            </button>
        </div>
    </div>
</div>

@push('scripts')
@php
    $phonesJson = $availablePhones->map(function ($p) {
        return [
            'id' => $p->id,
            'outlet_id' => $p->outlet_id,
            'outlet_name' => $p->outlet?->name,
            'label' => trim("{$p->brand} {$p->model} (IMEI: {$p->imei_1})" . ($p->color ? " • {$p->color}" : '') . ($p->outlet ? " [{$p->outlet->name}]" : '')),
        ];
    })->values();

    $productsJson = $availableProducts->map(function ($prod) use ($outlets) {
        $stocks = [];
        foreach ($outlets as $out) {
            $stocks[$out->id] = $prod->stockForOutlet($out->id);
        }
        return [
            'id' => $prod->id,
            'name' => $prod->name,
            'total_stock' => (int) $prod->stock_quantity,
            'outlet_stocks' => $stocks,
        ];
    })->values();
@endphp
<style>
    .transfer-combo-wrap {
        position: relative;
    }
    .transfer-combo-toggle {
        position: absolute;
        right: 0.45rem;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        cursor: pointer;
        color: #64748b;
        padding: 0.25rem;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .transfer-combo-dropdown {
        display: none;
        position: fixed;
        background: #ffffff;
        border: 1.5px solid #cbd5e1;
        border-radius: 8px;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.22);
        max-height: 220px;
        overflow-y: auto;
        z-index: 9999;
        padding: 0.35rem;
    }
    .transfer-combo-dropdown .combobox-item {
        padding: 0.48rem 0.7rem;
        font-size: 0.8125rem;
        color: #1e293b;
        border-radius: 6px;
        cursor: pointer;
        transition: all 0.12s ease;
    }
    .transfer-combo-dropdown .combobox-item:hover {
        background: #eef2ff;
        color: #4338ca;
        font-weight: 600;
    }
    .transfer-combo-dropdown .combobox-item.selected {
        background: #e0e7ff;
        color: #3730a3;
        font-weight: 700;
    }
</style>
<script>
    const TRANSFER_PHONES = @json($phonesJson);
    const TRANSFER_PRODUCTS = @json($productsJson);
    let transferRowIndex = 0;

    function getFilteredPhones(fromOutletId, query) {
        const q = (query || '').trim().toLowerCase();
        const matching = TRANSFER_PHONES.filter(p => !q || p.label.toLowerCase().includes(q));
        if (!fromOutletId) return matching;
        return matching.slice().sort((a, b) => {
            const aMatch = String(a.outlet_id) === String(fromOutletId) ? 0 : 1;
            const bMatch = String(b.outlet_id) === String(fromOutletId) ? 0 : 1;
            return aMatch - bMatch;
        });
    }

    function getFilteredProducts(fromOutletId, query) {
        const q = (query || '').trim().toLowerCase();
        return TRANSFER_PRODUCTS
            .map(prod => {
                const avail = fromOutletId && prod.outlet_stocks && (fromOutletId in prod.outlet_stocks)
                    ? prod.outlet_stocks[fromOutletId]
                    : prod.total_stock;
                return { ...prod, avail };
            })
            .filter(prod => prod.avail > 0 && (!q || prod.name.toLowerCase().includes(q)));
    }

    function renderPhoneDropdown(row, query) {
        const fromOutletId = document.getElementById('selFromOutlet').value;
        const dropdown = row.querySelector('.transfer-phone-dropdown');
        const hiddenId = row.querySelector('.transfer-phone-id').value;
        const phones = getFilteredPhones(fromOutletId, query);

        if (phones.length === 0) {
            dropdown.innerHTML = '<div style="padding: 0.5rem 0.7rem; font-size: 0.78rem; color: #94a3b8;">No matching in-stock phones found.</div>';
            return;
        }

        dropdown.innerHTML = '';
        phones.forEach(p => {
            const item = document.createElement('div');
            item.className = 'combobox-item' + (String(p.id) === String(hiddenId) ? ' selected' : '');
            item.textContent = p.label;
            item.addEventListener('click', function (e) {
                e.stopPropagation();
                row.querySelector('.transfer-phone-id').value = p.id;
                const searchInput = row.querySelector('.transfer-phone-search');
                searchInput.value = p.label;
                searchInput.setCustomValidity('');
                dropdown.style.display = 'none';

                if (p.outlet_id && String(document.getElementById('selFromOutlet').value) !== String(p.outlet_id)) {
                    document.getElementById('selFromOutlet').value = p.outlet_id;
                    refreshTransferItemOptions();
                }
            });
            dropdown.appendChild(item);
        });
    }

    function renderProductDropdown(row, query) {
        const fromOutletId = document.getElementById('selFromOutlet').value;
        const dropdown = row.querySelector('.transfer-product-dropdown');
        const hiddenId = row.querySelector('.transfer-product-id').value;
        const products = getFilteredProducts(fromOutletId, query);

        if (products.length === 0) {
            dropdown.innerHTML = '<div style="padding: 0.5rem 0.7rem; font-size: 0.78rem; color: #94a3b8;">No matching products in stock.</div>';
            return;
        }

        dropdown.innerHTML = '';
        products.forEach(prod => {
            const item = document.createElement('div');
            item.className = 'combobox-item' + (String(prod.id) === String(hiddenId) ? ' selected' : '');
            item.textContent = `${prod.name} (Branch Stock: ${prod.avail})`;
            item.addEventListener('click', function (e) {
                e.stopPropagation();
                row.querySelector('.transfer-product-id').value = prod.id;
                const searchInput = row.querySelector('.transfer-product-search');
                searchInput.value = `${prod.name} (Branch Stock: ${prod.avail})`;
                searchInput.setCustomValidity('');
                const qtyInput = row.querySelector('.transfer-qty-input');
                qtyInput.max = prod.avail;
                if (parseInt(qtyInput.value || '1', 10) > prod.avail) {
                    qtyInput.value = prod.avail;
                }
                dropdown.style.display = 'none';
            });
            dropdown.appendChild(item);
        });
    }

    function closeAllTransferDropdowns(exceptDropdown = null) {
        document.querySelectorAll('.transfer-combo-dropdown').forEach(dd => {
            if (dd !== exceptDropdown) dd.style.display = 'none';
        });
    }

    function positionTransferDropdown(searchInput, dropdown) {
        const rect = searchInput.getBoundingClientRect();
        dropdown.style.left = rect.left + 'px';
        dropdown.style.top = (rect.bottom + 4) + 'px';
        dropdown.style.width = rect.width + 'px';
    }

    function bindRowCombobox(row, type) {
        const isPhone = type === 'phone';
        const searchInput = row.querySelector(isPhone ? '.transfer-phone-search' : '.transfer-product-search');
        const hiddenInput = row.querySelector(isPhone ? '.transfer-phone-id' : '.transfer-product-id');
        const toggleBtn = row.querySelector(isPhone ? '.transfer-phone-toggle' : '.transfer-product-toggle');
        const dropdown = row.querySelector(isPhone ? '.transfer-phone-dropdown' : '.transfer-product-dropdown');
        const renderFn = isPhone ? renderPhoneDropdown : renderProductDropdown;

        function showDropdown(queryText) {
            closeAllTransferDropdowns(dropdown);
            renderFn(row, queryText);
            positionTransferDropdown(searchInput, dropdown);
            dropdown.style.display = 'block';
        }

        searchInput.addEventListener('focus', function () {
            showDropdown('');
        });

        searchInput.addEventListener('click', function (e) {
            e.stopPropagation();
            showDropdown('');
        });

        searchInput.addEventListener('input', function () {
            hiddenInput.value = '';
            showDropdown(searchInput.value);
        });

        toggleBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            if (dropdown.style.display === 'block') {
                dropdown.style.display = 'none';
            } else {
                showDropdown('');
                searchInput.focus();
            }
        });
    }

    function addTransferItemRow() {
        const container = document.getElementById('transferItemsContainer');
        const idx = transferRowIndex++;

        const row = document.createElement('div');
        row.className = 'transfer-item-row';
        row.style.cssText = 'border: 1px solid var(--surface-border, #e2e8f0); border-radius: 10px; padding: 0.75rem; background: var(--surface-bg, #f8fafc);';
        row.innerHTML = `
            <div style="display: grid; grid-template-columns: 165px 1fr auto; gap: 0.6rem; align-items: end;">
                <div>
                    <label style="font-size: 0.72rem; font-weight: 700;">Type</label>
                    <select name="items[${idx}][item_type]" class="form-control transfer-type-select" onchange="onTransferRowTypeChange(this)">
                        <option value="phone" selected>Phone (IMEI)</option>
                        <option value="product">Accessory / Product</option>
                    </select>
                </div>
                <div class="transfer-phone-wrap">
                    <label style="font-size: 0.72rem; font-weight: 700;">In-Stock Phone *</label>
                    <div class="transfer-combo-wrap">
                        <input type="hidden" name="items[${idx}][phone_device_id]" class="transfer-phone-id">
                        <input type="text" class="form-control transfer-phone-search" placeholder="Search or select phone (Model / IMEI)..." autocomplete="off" style="padding-right: 2rem;" required>
                        <button type="button" class="transfer-combo-toggle transfer-phone-toggle" tabindex="-1" title="Show all available phones">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"></polyline></svg>
                        </button>
                        <div class="combobox-dropdown transfer-combo-dropdown transfer-phone-dropdown"></div>
                    </div>
                </div>
                <div class="transfer-product-wrap" style="display: none;">
                    <div style="display: grid; grid-template-columns: 1fr 90px; gap: 0.5rem;">
                        <div>
                            <label style="font-size: 0.72rem; font-weight: 700;">Product *</label>
                            <div class="transfer-combo-wrap">
                                <input type="hidden" name="items[${idx}][product_id]" class="transfer-product-id">
                                <input type="text" class="form-control transfer-product-search" placeholder="Search or select product..." autocomplete="off" style="padding-right: 2rem;">
                                <button type="button" class="transfer-combo-toggle transfer-product-toggle" tabindex="-1" title="Show all products">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"></polyline></svg>
                                </button>
                                <div class="combobox-dropdown transfer-combo-dropdown transfer-product-dropdown"></div>
                            </div>
                        </div>
                        <div>
                            <label style="font-size: 0.72rem; font-weight: 700;">Qty *</label>
                            <input type="number" name="items[${idx}][quantity]" class="form-control transfer-qty-input" value="1" min="1">
                        </div>
                    </div>
                </div>
                <div>
                    <button type="button" class="btn btn-secondary btn-sm" onclick="removeTransferItemRow(this)" title="Remove item" style="padding: 0.45rem 0.6rem;">&times;</button>
                </div>
            </div>
        `;
        container.appendChild(row);
        bindRowCombobox(row, 'phone');
        bindRowCombobox(row, 'product');
    }

    function removeTransferItemRow(btn) {
        const container = document.getElementById('transferItemsContainer');
        if (container.querySelectorAll('.transfer-item-row').length <= 1) {
            return;
        }
        btn.closest('.transfer-item-row').remove();
    }

    function onTransferRowTypeChange(selectEl) {
        const row = selectEl.closest('.transfer-item-row');
        const isPhone = selectEl.value === 'phone';
        const phoneWrap = row.querySelector('.transfer-phone-wrap');
        const prodWrap = row.querySelector('.transfer-product-wrap');
        const phoneSearch = row.querySelector('.transfer-phone-search');
        const prodSearch = row.querySelector('.transfer-product-search');

        phoneWrap.style.display = isPhone ? 'block' : 'none';
        prodWrap.style.display = isPhone ? 'none' : 'block';
        phoneSearch.required = isPhone;
        prodSearch.required = !isPhone;
        phoneSearch.setCustomValidity('');
        prodSearch.setCustomValidity('');
        closeAllTransferDropdowns();
    }

    function refreshTransferItemOptions() {
        document.querySelectorAll('.transfer-item-row').forEach(row => {
            if (row.querySelector('.transfer-phone-dropdown').style.display === 'block') {
                renderPhoneDropdown(row, row.querySelector('.transfer-phone-search').value);
            }
            if (row.querySelector('.transfer-product-dropdown').style.display === 'block') {
                renderProductDropdown(row, row.querySelector('.transfer-product-search').value);
            }
        });
    }

    document.addEventListener('click', function (e) {
        if (!e.target.closest('.transfer-combo-wrap')) {
            closeAllTransferDropdowns();
        }
    });

    document.addEventListener('DOMContentLoaded', () => {
        if (document.getElementById('transferItemsContainer').children.length === 0) {
            addTransferItemRow();
        }

        const form = document.getElementById('dispatchTransferForm');
        if (form) {
            form.addEventListener('submit', function (e) {
                let valid = true;
                document.querySelectorAll('.transfer-item-row').forEach(row => {
                    const type = row.querySelector('.transfer-type-select').value;
                    if (type === 'phone') {
                        const id = row.querySelector('.transfer-phone-id').value;
                        const input = row.querySelector('.transfer-phone-search');
                        if (!id) {
                            input.setCustomValidity('Please select a phone from the list.');
                            input.reportValidity();
                            valid = false;
                        } else {
                            input.setCustomValidity('');
                        }
                    } else {
                        const id = row.querySelector('.transfer-product-id').value;
                        const input = row.querySelector('.transfer-product-search');
                        if (!id) {
                            input.setCustomValidity('Please select a product from the list.');
                            input.reportValidity();
                            valid = false;
                        } else {
                            input.setCustomValidity('');
                        }
                    }
                });
                if (!valid) {
                    e.preventDefault();
                }
            });
        }
    });

    function viewTransferChallan(trf) {
        const c = document.getElementById('challanContent');
        c.innerHTML = `
            <div style="text-align: center; border-bottom: 2px dashed #0f172a; padding-bottom: 0.75rem; margin-bottom: 1rem;">
                <h2 style="margin: 0; font-size: 1.25rem; font-weight: 800; color: #0f172a;">{{ auth()->user()->shop->name ?? 'Phone Shop' }}</h2>
                <div style="font-size: 0.75rem; color: #64748b;">Inter-Branch Stock Transfer Challan</div>
                <div style="font-size: 0.8125rem; font-weight: 700; color: #4f46e5; margin-top: 0.25rem;">Transfer Ref: ${trf.transfer_number}</div>
                <div style="font-size: 0.75rem; color: #64748b;">Date: ${new Date(trf.created_at).toLocaleDateString()}</div>
            </div>

            <div style="display: flex; justify-content: space-between; font-size: 0.8125rem; background: #f8fafc; padding: 0.75rem; border-radius: 6px; margin-bottom: 1rem;">
                <div>
                    <strong>Dispatched From:</strong><br>
                    ${trf.from_outlet ? trf.from_outlet.name : 'Origin Branch'}
                </div>
                <div style="text-align: right;">
                    <strong>Destination:</strong><br>
                    ${trf.to_outlet ? trf.to_outlet.name : 'Target Branch'}
                </div>
            </div>

            <table style="width: 100%; border-collapse: collapse; font-size: 0.8125rem; margin-bottom: 1rem;">
                <thead>
                    <tr style="border-bottom: 1px solid #cbd5e1; text-align: left; background: #f1f5f9;">
                        <th style="padding: 6px 8px;">Item Description</th>
                        <th style="padding: 6px 8px; text-align: right;">Quantity</th>
                    </tr>
                </thead>
                <tbody>
                    ${trf.items.map(it => `
                        <tr style="border-bottom: 1px dashed #e2e8f0;">
                            <td style="padding: 6px 8px;">${it.item_name}</td>
                            <td style="padding: 6px 8px; text-align: right; font-weight: 700;">${it.quantity}</td>
                        </tr>
                    `).join('')}
                </tbody>
            </table>

            <div style="font-size: 0.75rem; color: #64748b; margin-bottom: 1.5rem;">
                Status: <strong>${trf.status.toUpperCase()}</strong> &bull; Dispatched by: ${trf.dispatched_by_user ? trf.dispatched_by_user.name : 'Staff'}
            </div>

            <div style="display: flex; justify-content: space-between; margin-top: 2.5rem; font-size: 0.75rem;">
                <div style="text-align: center; border-top: 1px solid #94a3b8; width: 140px; padding-top: 4px;">Dispatched By</div>
                <div style="text-align: center; border-top: 1px solid #94a3b8; width: 140px; padding-top: 4px;">Received By</div>
            </div>
        `;
        openModal('challanModal');
    }

    function printTransferChallan() {
        const content = document.getElementById('challanContent');
        if (!content) return;
        const win = window.open('', '', 'width=600,height=720');
        win.document.write(`
            <html>
                <head>
                    <title>Branch Transfer Challan</title>
                    <style>
                        * { box-sizing: border-box; }
                        body { font-family: monospace; margin: 0; padding: 24px 16px; color: #0f172a; background: #ffffff; }
                        .challan-print-sheet { max-width: 520px; margin: 0 auto; border: 1px solid #cbd5e1; border-radius: 8px; padding: 20px; }
                        @media print {
                            @page { margin: 10mm; }
                            body { padding: 0; }
                            .challan-print-sheet { border: none; padding: 0; }
                        }
                    </style>
                </head>
                <body><div class="challan-print-sheet">${content.innerHTML}</div></body>
            </html>
        `);
        win.document.close();
        win.focus();
        setTimeout(() => { win.print(); win.close(); }, 250);
    }
</script>
@endpush
@endsection

