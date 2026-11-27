@extends('layouts.shop')

@section('title', 'Cashier Tills & Shifts')
@section('page-title', 'Cashier Tills & Shift Management')

@section('content')
@include('shop.partials.pos-subnav')

<div class="card" style="margin-bottom: 1.25rem;">
    <div class="card-header" style="flex-wrap: wrap; gap: 1rem; justify-content: space-between; align-items: center;">
        <div>
            <h3 style="margin: 0; font-size: 1.05rem; font-weight: 800; color: var(--text-heading); display: flex; align-items: center; gap: 0.5rem;">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#4f46e5" stroke-width="2.2"><rect x="2" y="4" width="20" height="16" rx="2"></rect><line x1="2" y1="10" x2="22" y2="10"></line><path d="M6 15h4"></path></svg>
                <span>Open Cashier Tills ({{ $openTills->count() }})</span>
            </h3>
            <p style="margin: 0.2rem 0 0; font-size: 0.8rem; color: var(--text-muted);">
                Assign a Till to each staff member. Every transaction stays permanently recorded under that cashier's name.
            </p>
        </div>

        @if(auth()->user()?->isOwnerOrAdmin())
            <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                <button type="button" class="btn btn-secondary" onclick="openModal('createCashierLoginModal')" style="font-weight: 700;">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="8.5" cy="7" r="4"></circle><line x1="20" y1="8" x2="20" y2="14"></line><line x1="23" y1="11" x2="17" y2="11"></line></svg>
                    <span>+ Create Cashier Login</span>
                </button>
                <button type="button" class="btn btn-primary" onclick="openModal('openTillModal')" style="font-weight: 700;">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                    <span>Open / Assign Till for Staff</span>
                </button>
            </div>
        @endif
    </div>

    <div class="card-body">
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 1rem;">
            @forelse($openTills as $till)
                @php $isActiveTill = (int) $activeTillId === (int) $till->id; @endphp
                <div class="card" style="margin: 0; border: 1.5px solid {{ $isActiveTill ? '#4f46e5' : 'var(--surface-border)' }}; box-shadow: {{ $isActiveTill ? '0 0 0 2px rgba(79,70,229,0.18)' : 'none' }};">
                    <div style="padding: 1rem 1.15rem;">
                        <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 0.5rem; margin-bottom: 0.65rem;">
                            <div>
                                <div style="font-size: 0.95rem; font-weight: 800; color: var(--text-heading);">{{ $till->till_name }}</div>
                                <div style="font-size: 0.78rem; color: var(--text-muted); margin-top: 0.15rem;">
                                    Cashier: <strong style="color: #4f46e5;">{{ $till->cashier?->name ?? 'Staff' }}</strong>
                                    @if($till->outlet)
                                        • {{ $till->outlet->name }}
                                    @endif
                                </div>
                            </div>
                            <div style="display: flex; flex-direction: column; align-items: flex-end; gap: 0.25rem;">
                                <span class="badge badge-success">● Open</span>
                                @if($isActiveTill)
                                    <span class="badge badge-info" style="font-size: 0.68rem;">Active on POS</span>
                                @endif
                            </div>
                        </div>

                        <div style="background: var(--surface-bg, #f8fafc); border: 1px solid var(--surface-border, #e2e8f0); border-radius: 8px; padding: 0.65rem 0.85rem; display: grid; grid-template-columns: 1fr 1fr; gap: 0.45rem; font-size: 0.78rem; margin-bottom: 0.85rem;">
                            <div>
                                <span style="color: var(--text-muted); display: block;">Opening Float</span>
                                <strong style="color: var(--text-heading);">LKR {{ number_format($till->opening_cash, 2) }}</strong>
                            </div>
                            <div>
                                <span style="color: var(--text-muted); display: block;">Transactions</span>
                                <strong style="color: var(--text-heading);">{{ $till->sales_count }} sale(s)</strong>
                            </div>
                            <div>
                                <span style="color: var(--text-muted); display: block;">Cash Sales</span>
                                <strong style="color: #059669;">LKR {{ number_format($till->cash_sales_amount, 2) }}</strong>
                            </div>
                            <div>
                                <span style="color: var(--text-muted); display: block;">Expected Drawer</span>
                                <strong style="color: #4f46e5;">LKR {{ number_format($till->computed_expected_cash, 2) }}</strong>
                            </div>
                        </div>

                        <div style="font-size: 0.72rem; color: var(--text-muted); margin-bottom: 0.75rem;">
                            Opened {{ $till->opened_at?->format('M d, h:i A') }}
                            @if($till->assignedBy)
                                by {{ $till->assignedBy->name }}
                            @endif
                        </div>

                        <div style="display: flex; gap: 0.45rem; flex-wrap: wrap; justify-content: space-between; align-items: center;">
                            <div style="display: flex; gap: 0.4rem; flex-wrap: wrap;">
                                <form method="POST" action="{{ route('shop.tills.switch') }}" style="margin: 0;">
                                    @csrf
                                    <input type="hidden" name="till_id" value="{{ $till->id }}">
                                    <button type="submit" class="btn btn-sm {{ $isActiveTill ? 'btn-primary' : 'btn-secondary' }}" style="font-size: 0.74rem; padding: 0.3rem 0.65rem;">
                                        {{ $isActiveTill ? '✓ Active POS Till' : 'Use on POS' }}
                                    </button>
                                </form>
                                <a href="{{ route('shop.tills.show', $till) }}" class="btn btn-sm btn-secondary" style="font-size: 0.74rem; padding: 0.3rem 0.65rem;">
                                    Transactions ({{ $till->sales_count }})
                                </a>
                            </div>

                            @if(auth()->user()?->isOwnerOrAdmin() || (int) $till->user_id === (int) auth()->id())
                                <button type="button" class="btn btn-sm btn-danger" style="font-size: 0.74rem; padding: 0.3rem 0.65rem;" onclick="openCloseTillModal({{ $till->id }}, '{{ addslashes($till->till_name) }}', '{{ addslashes($till->cashier?->name ?? 'Staff') }}', {{ (float) $till->computed_expected_cash }})">
                                    Close Till
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div style="grid-column: 1 / -1; text-align: center; padding: 2rem; color: var(--text-muted);">
                    No open cashier tills right now. Click <strong>Open / Assign Till for Staff</strong> to start a cashier shift.
                </div>
            @endforelse
        </div>
    </div>
</div>

<!-- Closed Tills Shift History -->
<div class="card">
    <div class="card-header">
        <span class="card-title">Closed Tills &amp; Cashier Shift History</span>
    </div>
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Till / Shift</th>
                    <th>Cashier</th>
                    <th>Branch</th>
                    <th>Opening Cash</th>
                    <th>Sales Count</th>
                    <th>Total Sales</th>
                    <th>Expected Cash</th>
                    <th>Counted Closing</th>
                    <th>Closed At</th>
                    <th style="text-align: right;">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($closedTills as $ct)
                <tr>
                    <td><strong>{{ $ct->till_name }}</strong></td>
                    <td><strong>{{ $ct->cashier?->name ?? 'Staff' }}</strong></td>
                    <td>{{ $ct->outlet?->name ?? 'Main' }}</td>
                    <td>LKR {{ number_format($ct->opening_cash, 2) }}</td>
                    <td>{{ $ct->sales_count }}</td>
                    <td><strong>LKR {{ number_format($ct->total_sales_amount, 2) }}</strong></td>
                    <td>LKR {{ number_format($ct->expected_cash ?? $ct->computed_expected_cash, 2) }}</td>
                    <td>LKR {{ number_format($ct->closing_cash ?? 0, 2) }}</td>
                    <td>{{ $ct->closed_at?->format('Y-m-d h:i A') ?? '-' }}</td>
                    <td style="text-align: right;">
                        <a href="{{ route('shop.tills.show', $ct) }}" class="btn btn-sm btn-secondary">View Sales</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="10" style="text-align: center; padding: 2rem; color: var(--text-muted);">
                        No closed tills recorded yet.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if(auth()->user()?->isOwnerOrAdmin())
<!-- Modal: Open / Assign Till for Staff -->
<div class="modal-backdrop" id="openTillModal">
    <div class="modal-box" style="max-width: 500px;">
        <div class="modal-header">
            <h3>Open &amp; Assign Cashier Till</h3>
            <button type="button" class="modal-close" onclick="closeModal('openTillModal')">&times;</button>
        </div>
        <form method="POST" action="{{ route('shop.tills.store') }}">
            @csrf
            <div class="modal-body">
                <div class="form-group">
                    <label>Select Staff / Cashier *</label>
                    <select name="user_id" class="form-control" required>
                        @foreach($staffUsers as $staff)
                            <option value="{{ $staff->id }}">{{ $staff->name }} ({{ $staff->roles->pluck('name')->join(', ') ?: 'Staff' }})</option>
                        @endforeach
                    </select>
                </div>
                    <div class="form-group">
                        <label>Till / Shift Name *</label>
                        <input type="text" name="till_name" class="form-control" required value="Till #{{ $openTills->count() + 1 }} - {{ now()->format('M d') }}" placeholder="e.g. Morning Till - Counter 1">
                    </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Opening Cash Float (LKR) *</label>
                        <input type="number" step="0.01" min="0" name="opening_cash" class="form-control" required value="0.00">
                    </div>
                    <div class="form-group">
                        <label>Till PIN (4-6 digits, Optional)</label>
                        <input type="password" inputmode="numeric" pattern="[0-9]{4,6}" maxlength="6" name="pin_code" class="form-control" placeholder="e.g. 1234 (for POS Till lock)">
                    </div>
                </div>
                @if($outlets->count() > 0)
                <div class="form-group">
                    <label>Branch / Outlet</label>
                    <select name="outlet_id" class="form-control">
                        @foreach($outlets as $outlet)
                            <option value="{{ $outlet->id }}" {{ session('active_outlet_id') == $outlet->id ? 'selected' : '' }}>{{ $outlet->name }}</option>
                        @endforeach
                    </select>
                </div>
                @endif
                <div class="form-group">
                    <label>Notes (Optional)</label>
                    <input type="text" name="notes" class="form-control" placeholder="e.g. Morning shift handover">
                </div>
                <label style="display: inline-flex; align-items: center; gap: 0.45rem; cursor: pointer; font-size: 0.84rem; font-weight: 600;">
                    <input type="checkbox" name="set_active" value="1" checked>
                    <span>Set as active Till on this POS terminal immediately</span>
                </label>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('openTillModal')">Cancel</button>
                <button type="submit" class="btn btn-primary">Open &amp; Assign Till</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal: Create Cashier Login -->
<div class="modal-backdrop" id="createCashierLoginModal">
    <div class="modal-box" style="max-width: 520px;">
        <div class="modal-header">
            <h3>Create Cashier Login Account</h3>
            <button type="button" class="modal-close" onclick="closeModal('createCashierLoginModal')">&times;</button>
        </div>
        <form method="POST" action="{{ route('shop.tills.cashier-account') }}">
            @csrf
            <div class="modal-body">
                <div class="form-row">
                    <div class="form-group">
                        <label>Cashier Full Name *</label>
                        <input type="text" name="name" class="form-control" required placeholder="e.g. Kasun Perera">
                    </div>
                    <div class="form-group">
                        <label>Phone (Optional)</label>
                        <input type="text" name="phone" class="form-control" placeholder="0771234567">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Login Email *</label>
                        <input type="email" name="email" class="form-control" required placeholder="kasun@shop.lk">
                    </div>
                    <div class="form-group">
                        <label>Login Password *</label>
                        <input type="password" name="password" class="form-control" required minlength="6" placeholder="Min 6 characters">
                    </div>
                </div>
                @if($outlets->count() > 0)
                <div class="form-group">
                    <label>Assigned Branch / Outlet</label>
                    <select name="outlet_id" class="form-control">
                        @foreach($outlets as $outlet)
                            <option value="{{ $outlet->id }}" {{ session('active_outlet_id') == $outlet->id ? 'selected' : '' }}>{{ $outlet->name }}</option>
                        @endforeach
                    </select>
                </div>
                @endif

                <label style="display: inline-flex; align-items: center; gap: 0.45rem; cursor: pointer; font-size: 0.84rem; font-weight: 700; margin-bottom: 0.75rem;">
                    <input type="checkbox" name="open_till_now" value="1" checked onchange="document.getElementById('newCashierTillFields').style.display = this.checked ? 'block' : 'none';">
                    <span>Open &amp; assign a Cashier Till for this login immediately</span>
                </label>

                <div id="newCashierTillFields" style="background: var(--surface-bg, #f8fafc); border: 1px solid var(--surface-border, #e2e8f0); border-radius: 10px; padding: 0.85rem;">
                    <div class="form-group">
                        <label>Till / Counter Name *</label>
                        <input type="text" name="till_name" class="form-control" value="Counter Till - {{ now()->format('M d') }}" placeholder="e.g. Counter 1 - Kasun">
                    </div>
                    <div class="form-row" style="margin-bottom: 0;">
                        <div class="form-group" style="margin-bottom: 0;">
                            <label>Opening Cash Float (LKR)</label>
                            <input type="number" step="0.01" min="0" name="opening_cash" class="form-control" value="0.00">
                        </div>
                        <div class="form-group" style="margin-bottom: 0;">
                            <label>Till PIN (4-6 digits, Optional)</label>
                            <input type="password" inputmode="numeric" pattern="[0-9]{4,6}" maxlength="6" name="pin_code" class="form-control" placeholder="e.g. 1234">
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('createCashierLoginModal')">Cancel</button>
                <button type="submit" class="btn btn-primary">Create Cashier Login</button>
            </div>
        </form>
    </div>
</div>
@endif

<!-- Modal: Close Till -->
<div class="modal-backdrop" id="closeTillModal">
    <div class="modal-box" style="max-width: 460px;">
        <div class="modal-header">
            <h3>Close Cashier Till</h3>
            <button type="button" class="modal-close" onclick="closeModal('closeTillModal')">&times;</button>
        </div>
        <form id="closeTillForm" method="POST" action="">
            @csrf
            <div class="modal-body">
                <p style="font-size: 0.85rem; margin-bottom: 0.75rem;">
                    Closing <strong id="closeTillName"></strong> for cashier <strong id="closeTillCashier"></strong>.
                </p>
                <div style="background: var(--surface-bg, #f8fafc); border: 1px solid var(--surface-border, #e2e8f0); border-radius: 8px; padding: 0.65rem 0.85rem; margin-bottom: 0.85rem; font-size: 0.84rem;">
                    Expected Cash in Drawer: <strong id="closeTillExpected" style="color: #4f46e5;">LKR 0.00</strong>
                </div>
                <div class="form-group">
                    <label>Counted Closing Cash (LKR) *</label>
                    <input type="number" step="0.01" min="0" name="closing_cash" id="closeTillInput" class="form-control" required>
                </div>
                <div class="form-group" style="margin-bottom: 0;">
                    <label>Closing Notes (Optional)</label>
                    <input type="text" name="notes" class="form-control" placeholder="Handover notes or variance explanation">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('closeTillModal')">Cancel</button>
                <button type="submit" class="btn btn-danger">Confirm &amp; Close Till</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openCloseTillModal(id, tillName, cashierName, expectedCash) {
        const form = document.getElementById('closeTillForm');
        if (form) form.action = '/shop/tills/' + id + '/close';
        document.getElementById('closeTillName').innerText = tillName;
        document.getElementById('closeTillCashier').innerText = cashierName;
        document.getElementById('closeTillExpected').innerText = 'LKR ' + Number(expectedCash).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        document.getElementById('closeTillInput').value = Number(expectedCash).toFixed(2);
        openModal('closeTillModal');
    }
</script>
@endsection
