@extends('layouts.super-admin')

@section('title', 'All Payments')
@section('page_title', 'All Subscription Payments & Invoices')

@section('content')
    <div class="data-card">
        <div class="data-card-header" style="flex-wrap: wrap; gap: 1rem;">
            <h2 class="data-card-title">Payments Ledger ({{ $payments->total() }})</h2>

            <!-- Filter -->
            <form method="GET" action="{{ route('superadmin.payments.index') }}" style="display: flex; gap: 0.75rem; align-items: center;">
                <select name="status" style="padding: 0.45rem 0.85rem; border: 1.5px solid var(--surface-border); border-radius: 8px; font-size: 0.875rem;">
                    <option value="">All Statuses</option>
                    <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Approved</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="under_review" {{ request('status') === 'under_review' ? 'selected' : '' }}>Under Review</option>
                    <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                </select>

                <select name="method" style="padding: 0.45rem 0.85rem; border: 1.5px solid var(--surface-border); border-radius: 8px; font-size: 0.875rem;">
                    <option value="">All Methods</option>
                    <option value="bank_transfer" {{ request('method') === 'bank_transfer' ? 'selected' : '' }}>Bank Transfer</option>
                    <option value="online" {{ request('method') === 'online' ? 'selected' : '' }}>Online Gateway</option>
                </select>

                <button type="submit" class="btn-action btn-primary">Filter</button>
            </form>
        </div>

        <table class="saas-table">
            <thead>
                <tr>
                    <th>Payment ID</th>
                    <th>Shop</th>
                    <th>Plan</th>
                    <th>Amount</th>
                    <th>Method</th>
                    <th>Status</th>
                    <th>Reference / Details</th>
                    <th>Verified By</th>
                    <th>Date</th>
                    <th style="text-align: right;">Slip</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($payments as $payment)
                    <tr>
                        <td>#{{ $payment->id }}</td>
                        <td>
                            <strong>{{ $payment->shop->name ?? 'N/A' }}</strong>
                            <div style="font-size: 0.75rem; color: #64748b;">ID #{{ $payment->shop_id }}</div>
                        </td>
                        <td>{{ $payment->plan->name ?? 'N/A' }}</td>
                        <td><strong>LKR {{ number_format($payment->amount, 2) }}</strong></td>
                        <td>
                            <span style="font-size: 0.775rem; text-transform: uppercase;">
                                {{ str_replace('_', ' ', $payment->payment_method) }}
                            </span>
                        </td>
                        <td>
                            <span class="status-pill status-{{ $payment->status }}">
                                {{ $payment->status }}
                            </span>
                        </td>
                        <td>
                            <div style="font-size: 0.8125rem;">{{ $payment->reference_number ?? ($payment->transaction_id ?? 'None') }}</div>
                            @if ($payment->rejection_reason)
                                <div style="font-size: 0.75rem; color: #ef4444;">Reason: {{ $payment->rejection_reason }}</div>
                            @endif
                        </td>
                        <td>{{ $payment->verifier->name ?? 'System' }}</td>
                        <td>{{ $payment->created_at->format('M d, Y H:i') }}</td>
                        <td style="text-align: right; white-space: nowrap;">
                            @if ($payment->receipt_url)
                                <button type="button"
                                        class="btn-action btn-primary"
                                        data-slip="{{ json_encode([
                                            'url' => $payment->receipt_url,
                                            'title' => 'Payment #' . $payment->id . ' — ' . ($payment->shop->name ?? 'Shop'),
                                            'meta' => ($payment->plan->name ?? 'Plan') . ' • LKR ' . number_format($payment->amount, 2) . ' • Ref: ' . ($payment->reference_number ?? ($payment->transaction_id ?? 'N/A')),
                                        ]) }}"
                                        onclick="openPaymentSlipModal(this)"
                                        style="padding: 0.3rem 0.65rem; font-size: 0.75rem; display: inline-flex; align-items: center; gap: 0.3rem;">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                    View Slip
                                </button>
                            @else
                                <span style="font-size: 0.75rem; color: #94a3b8;">No Slip</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" style="text-align: center; color: #94a3b8; padding: 2.5rem;">No payments match your filter.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div style="padding: 1.25rem 1.5rem; border-top: 1px solid var(--surface-border);">
            {{ $payments->links() }}
        </div>
    </div>

    <!-- Modal: Payment Slip Preview -->
    <div id="paymentSlipModal" onclick="if(event.target === this) closePaymentSlipModal();" style="display: none; position: fixed; inset: 0; background: rgba(2, 6, 23, 0.75); backdrop-filter: blur(4px); z-index: 9999; align-items: center; justify-content: center; padding: 1.25rem;">
        <div class="owner-modal-box" style="background: var(--surface-card, #ffffff); border: 1px solid var(--surface-border, #e2e8f0); border-radius: 14px; max-width: 720px; width: 100%; max-height: 90vh; display: flex; flex-direction: column; overflow: hidden; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.45);">
            <div class="owner-modal-header" style="padding: 1rem 1.35rem; border-bottom: 1px solid var(--surface-border, #e2e8f0); display: flex; align-items: center; justify-content: space-between; gap: 1rem;">
                <div>
                    <h3 id="slipModalTitle" style="margin: 0; font-size: 1rem; font-weight: 700;">Payment Slip</h3>
                    <div id="slipModalMeta" style="font-size: 0.78rem; color: #64748b; margin-top: 0.2rem;"></div>
                </div>
                <button type="button" onclick="closePaymentSlipModal()" style="background: none; border: none; font-size: 1.5rem; line-height: 1; cursor: pointer; color: #94a3b8; padding: 0 0.25rem;">&times;</button>
            </div>
            <div style="padding: 1.25rem; overflow-y: auto; text-align: center; flex: 1; background: rgba(15, 23, 42, 0.04);">
                <img id="slipModalImg" src="" alt="Payment Slip" style="display: none; max-width: 100%; max-height: 62vh; border-radius: 8px; border: 1px solid var(--surface-border, #e2e8f0); margin: 0 auto;">
                <iframe id="slipModalFrame" src="about:blank" style="display: none; width: 100%; height: 62vh; border: 1px solid var(--surface-border, #e2e8f0); border-radius: 8px; background: #ffffff;"></iframe>
            </div>
            <div class="owner-modal-footer" style="padding: 0.9rem 1.35rem; border-top: 1px solid var(--surface-border, #e2e8f0); display: flex; justify-content: flex-end; gap: 0.6rem;">
                <a id="slipModalExternal" href="#" target="_blank" class="btn-action btn-outline" style="text-decoration: none;">Open in New Tab ↗</a>
                <button type="button" class="btn-action btn-primary" onclick="closePaymentSlipModal()">Close</button>
            </div>
        </div>
    </div>

    <script>
        function openPaymentSlipModal(btn) {
            const data = JSON.parse(btn.getAttribute('data-slip'));
            const modal = document.getElementById('paymentSlipModal');
            const img = document.getElementById('slipModalImg');
            const frame = document.getElementById('slipModalFrame');

            document.getElementById('slipModalTitle').textContent = data.title;
            document.getElementById('slipModalMeta').textContent = data.meta;
            document.getElementById('slipModalExternal').href = data.url;

            const isPdf = /\.pdf(\?.*)?$/i.test(data.url);
            if (isPdf) {
                img.style.display = 'none';
                img.src = '';
                frame.src = data.url;
                frame.style.display = 'block';
            } else {
                frame.style.display = 'none';
                frame.src = 'about:blank';
                img.src = data.url;
                img.style.display = 'block';
            }

            modal.style.display = 'flex';
        }

        function closePaymentSlipModal() {
            const modal = document.getElementById('paymentSlipModal');
            modal.style.display = 'none';
            document.getElementById('slipModalImg').src = '';
            document.getElementById('slipModalFrame').src = 'about:blank';
        }
    </script>
@endsection

