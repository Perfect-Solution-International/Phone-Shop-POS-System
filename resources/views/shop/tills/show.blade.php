@extends('layouts.shop')

@section('title', 'Till Transactions — ' . $till->till_name)
@section('page-title', 'Till Shift Summary & Transactions')

@section('content')
@include('shop.partials.pos-subnav')

<div class="card" style="margin-bottom: 1.25rem;">
    <div class="card-header" style="justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.75rem;">
        <div>
            <h3 style="margin: 0; font-size: 1.05rem; font-weight: 800; color: var(--text-heading);">
                {{ $till->till_name }} — Cashier: {{ $till->cashier?->name ?? 'Staff' }}
            </h3>
            <div style="font-size: 0.8rem; color: var(--text-muted); margin-top: 0.2rem;">
                Opened: {{ $till->opened_at?->format('Y-m-d h:i A') }}
                @if($till->closed_at)
                    • Closed: {{ $till->closed_at->format('Y-m-d h:i A') }}
                @endif
                • Status: <strong>{{ strtoupper($till->status) }}</strong>
            </div>
        </div>
        <a href="{{ route('shop.tills.index') }}" class="btn btn-sm btn-secondary">&larr; Back to Tills</a>
    </div>
    <div class="card-body">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 0.85rem;">
            <div style="background: var(--surface-bg, #f8fafc); border: 1px solid var(--surface-border, #e2e8f0); border-radius: 10px; padding: 0.85rem;">
                <span style="font-size: 0.72rem; color: var(--text-muted); font-weight: 700; text-transform: uppercase;">Opening Float</span>
                <div style="font-size: 1.2rem; font-weight: 800; margin-top: 0.2rem;">LKR {{ number_format($till->opening_cash, 2) }}</div>
            </div>
            <div style="background: var(--surface-bg, #f8fafc); border: 1px solid var(--surface-border, #e2e8f0); border-radius: 10px; padding: 0.85rem;">
                <span style="font-size: 0.72rem; color: var(--text-muted); font-weight: 700; text-transform: uppercase;">Total Sales ({{ $till->sales_count }})</span>
                <div style="font-size: 1.2rem; font-weight: 800; color: #4f46e5; margin-top: 0.2rem;">LKR {{ number_format($till->total_sales_amount, 2) }}</div>
            </div>
            <div style="background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 10px; padding: 0.85rem;">
                <span style="font-size: 0.72rem; color: #166534; font-weight: 700; text-transform: uppercase;">Cash Collected</span>
                <div style="font-size: 1.2rem; font-weight: 800; color: #059669; margin-top: 0.2rem;">LKR {{ number_format($till->cash_sales_amount, 2) }}</div>
            </div>
            <div style="background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 10px; padding: 0.85rem;">
                <span style="font-size: 0.72rem; color: #1e40af; font-weight: 700; text-transform: uppercase;">Expected Drawer</span>
                <div style="font-size: 1.2rem; font-weight: 800; color: #1d4ed8; margin-top: 0.2rem;">LKR {{ number_format($till->expected_cash ?? $till->computed_expected_cash, 2) }}</div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <span class="card-title">Transactions Handled by {{ $till->cashier?->name ?? 'Staff' }}</span>
    </div>
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Invoice #</th>
                    <th>Time</th>
                    <th>Customer</th>
                    <th>Items</th>
                    <th>Payment</th>
                    <th>Total</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($till->sales as $sale)
                <tr>
                    <td><strong style="color: #4f46e5;">{{ $sale->invoice_number }}</strong></td>
                    <td>{{ $sale->created_at?->format('Y-m-d h:i A') }}</td>
                    <td>{{ $sale->customer?->name ?? 'Walk-in Customer' }}</td>
                    <td>{{ $sale->items->pluck('item_name')->join(', ') }}</td>
                    <td><span class="badge badge-info">{{ ucfirst($sale->payment_method) }}</span></td>
                    <td><strong>LKR {{ number_format($sale->total_amount, 2) }}</strong></td>
                    <td><a href="{{ route('shop.sales.show', $sale) }}" class="btn btn-sm btn-secondary">Invoice</a></td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align: center; padding: 2rem; color: var(--text-muted);">
                        No sales recorded in this till yet.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
