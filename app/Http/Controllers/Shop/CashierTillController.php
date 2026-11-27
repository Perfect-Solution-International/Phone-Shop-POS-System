<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\CashierTill;
use App\Models\Employee;
use App\Models\Outlet;
use App\Models\SalePayment;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CashierTillController extends Controller
{
    public function index(): View
    {
        $shopId = (int) (auth()->user()?->shop_id ?? session('superadmin_active_shop_id'));

        $staffUsers = User::where('shop_id', $shopId)
            ->whereDoesntHave('roles', fn ($q) => $q->where('name', 'Customer'))
            ->with('roles')
            ->orderBy('name')
            ->get();

        $outlets = Outlet::orderBy('name')->get();

        $openTills = CashierTill::with(['cashier', 'outlet', 'assignedBy', 'sales.payments'])
            ->where('status', 'open')
            ->latest('opened_at')
            ->get()
            ->map(fn (CashierTill $till) => $this->attachTillStats($till));

        $closedTills = CashierTill::with(['cashier', 'outlet', 'assignedBy', 'sales.payments'])
            ->where('status', 'closed')
            ->latest('closed_at')
            ->limit(30)
            ->get()
            ->map(fn (CashierTill $till) => $this->attachTillStats($till));

        $activeTillId = session('active_till_id');

        return view('shop.tills.index', compact(
            'staffUsers',
            'outlets',
            'openTills',
            'closedTills',
            'activeTillId'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless(auth()->user()?->isOwnerOrAdmin(), 403, 'Only Shop Owners and Administrators can create and assign cashier tills.');

        $shopId = (int) (auth()->user()?->shop_id ?? session('superadmin_active_shop_id'));

        $validated = $request->validate([
            'user_id' => ['required', Rule::exists('users', 'id')->where('shop_id', $shopId)],
            'outlet_id' => ['nullable', Rule::exists('outlets', 'id')->where('shop_id', $shopId)],
            'till_name' => ['required', 'string', 'max:120'],
            'pin_code' => ['nullable', 'digits_between:4,6'],
            'opening_cash' => ['required', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $till = CashierTill::create([
            'shop_id' => $shopId,
            'outlet_id' => $validated['outlet_id'] ?? session('active_outlet_id'),
            'user_id' => $validated['user_id'],
            'assigned_by' => auth()->id(),
            'till_name' => trim($validated['till_name']),
            'pin_code' => ! empty($validated['pin_code']) ? Hash::make($validated['pin_code']) : null,
            'opening_cash' => $validated['opening_cash'],
            'status' => 'open',
            'opened_at' => now(),
            'notes' => $validated['notes'] ?? null,
        ]);

        if ($request->boolean('set_active')) {
            session(['active_till_id' => $till->id]);
        }

        $cashierName = $till->cashier?->name ?? 'Staff';

        return redirect()->route('shop.tills.index')
            ->with('success', "Till '{$till->till_name}' opened and assigned to {$cashierName}.");
    }

    public function switchTill(Request $request): RedirectResponse
    {
        $shopId = (int) (auth()->user()?->shop_id ?? session('superadmin_active_shop_id'));

        if (! $request->filled('till_id')) {
            session()->forget('active_till_id');
            return back()->with('success', 'Active POS Till cleared. Sales will be recorded under your logged-in account.');
        }

        $till = CashierTill::where('shop_id', $shopId)
            ->where('status', 'open')
            ->with('cashier')
            ->findOrFail((int) $request->input('till_id'));

        if ($till->hasPin() && ! $till->verifyPin($request->input('pin_code'))) {
            return back()->with('error', "Invalid Till PIN for '{$till->till_name}'. Please enter the correct 4-6 digit PIN.");
        }

        session(['active_till_id' => $till->id]);
        if ($till->outlet_id) {
            session(['active_outlet_id' => $till->outlet_id]);
        }

        return back()->with('success', "Switched active POS Till to '{$till->till_name}' (Cashier: {$till->cashier?->name}).");
    }

    public function close(Request $request, CashierTill $till): RedirectResponse
    {
        $user = auth()->user();
        abort_unless($user?->isOwnerOrAdmin() || (int) $till->user_id === (int) $user?->id, 403, 'Unauthorized to close this till.');

        if (! $till->isOpen()) {
            return back()->with('error', 'This till is already closed.');
        }

        $validated = $request->validate([
            'closing_cash' => ['required', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $cashSales = (float) SalePayment::whereHas('sale', fn ($q) => $q->where('till_id', $till->id))
            ->where('payment_method', 'cash')
            ->sum('amount');

        $expectedCash = (float) $till->opening_cash + $cashSales;

        $till->update([
            'closing_cash' => $validated['closing_cash'],
            'expected_cash' => $expectedCash,
            'status' => 'closed',
            'closed_at' => now(),
            'notes' => ! empty($validated['notes']) ? $validated['notes'] : $till->notes,
        ]);

        if ((int) session('active_till_id') === (int) $till->id) {
            session()->forget('active_till_id');
        }

        return redirect()->route('shop.tills.index')
            ->with('success', "Till '{$till->till_name}' ({$till->cashier?->name}) closed. Expected Cash: LKR " . number_format($expectedCash, 2) . ".");
    }

    public function createCashierAccount(Request $request): RedirectResponse
    {
        abort_unless(auth()->user()?->isOwnerOrAdmin(), 403, 'Only Shop Owners and Administrators can create cashier login accounts.');

        $shopId = (int) (auth()->user()?->shop_id ?? session('superadmin_active_shop_id'));

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')],
            'phone' => ['nullable', 'string', 'max:50'],
            'password' => ['required', 'string', 'min:6'],
            'outlet_id' => ['nullable', Rule::exists('outlets', 'id')->where('shop_id', $shopId)],
            'open_till_now' => ['nullable', 'boolean'],
            'till_name' => ['nullable', 'required_if:open_till_now,1', 'string', 'max:120'],
            'opening_cash' => ['nullable', 'numeric', 'min:0'],
            'pin_code' => ['nullable', 'digits_between:4,6'],
        ]);

        $outletId = $validated['outlet_id'] ?? session('active_outlet_id');

        DB::transaction(function () use ($shopId, $outletId, $validated): void {
            $user = User::create([
                'shop_id' => $shopId,
                'outlet_id' => $outletId,
                'name' => trim($validated['name']),
                'email' => trim($validated['email']),
                'phone' => $validated['phone'] ?? null,
                'password' => Hash::make($validated['password']),
                'email_verified_at' => now(),
            ]);
            $user->assignRole('Cashier');

            Employee::create([
                'shop_id' => $shopId,
                'outlet_id' => $outletId,
                'user_id' => $user->id,
                'employee_code' => 'EMP-' . strtoupper(substr(uniqid(), -5)),
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'position' => 'Cashier',
                'department' => 'Retail Sales',
                'basic_salary' => 0.00,
                'joined_on' => now()->toDateString(),
                'is_active' => true,
            ]);

            if (! empty($validated['open_till_now'])) {
                CashierTill::create([
                    'shop_id' => $shopId,
                    'outlet_id' => $outletId,
                    'user_id' => $user->id,
                    'assigned_by' => auth()->id(),
                    'till_name' => trim($validated['till_name'] ?: ($user->name . ' Till')),
                    'pin_code' => ! empty($validated['pin_code']) ? Hash::make($validated['pin_code']) : null,
                    'opening_cash' => (float) ($validated['opening_cash'] ?? 0),
                    'status' => 'open',
                    'opened_at' => now(),
                ]);
            }
        });

        return redirect()->route('shop.tills.index')
            ->with('success', "Cashier login created for '{$validated['name']}' ({$validated['email']}). They can now log in at /login.");
    }

    public function show(CashierTill $till): View
    {
        $till->load(['cashier', 'outlet', 'assignedBy', 'sales.customer', 'sales.items', 'sales.payments']);
        $till = $this->attachTillStats($till);

        return view('shop.tills.show', compact('till'));
    }

    private function attachTillStats(CashierTill $till): CashierTill
    {
        $sales = $till->sales;
        $cashTotal = 0.0;
        $otherTotal = 0.0;

        foreach ($sales as $sale) {
            foreach ($sale->payments as $payment) {
                if ($payment->payment_method === 'cash') {
                    $cashTotal += (float) $payment->amount;
                } else {
                    $otherTotal += (float) $payment->amount;
                }
            }
        }

        $till->setAttribute('sales_count', $sales->count());
        $till->setAttribute('total_sales_amount', (float) $sales->sum('total_amount'));
        $till->setAttribute('cash_sales_amount', $cashTotal);
        $till->setAttribute('non_cash_sales_amount', $otherTotal);
        $till->setAttribute('computed_expected_cash', (float) $till->opening_cash + $cashTotal);

        return $till;
    }
}
