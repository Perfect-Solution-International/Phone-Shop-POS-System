<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\PhoneDevice;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\SparePart;
use App\Models\StockMovement;
use App\Models\Supplier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PurchaseViewController extends Controller
{
    public function index(Request $request): View
    {
        $query = Purchase::with(['supplier', 'items']);

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search): void {
                $q->where('purchase_number', 'like', "%{$search}%")
                    ->orWhereHas('supplier', function ($s) use ($search): void {
                        $s->where('name', 'like', "%{$search}%")
                            ->orWhere('company_name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('items', function ($i) use ($search): void {
                        $i->where('item_name', 'like', "%{$search}%");
                    });
            });
        }

        if ($supplierId = $request->input('supplier_id')) {
            $query->where('supplier_id', $supplierId);
        }

        if ($date = $request->input('date')) {
            $query->whereDate('purchase_date', $date);
        }

        if ($status = $request->input('payment_status')) {
            $query->where('payment_status', $status);
        }

        $purchases = $query->latest()->paginate(15)->withQueryString();
        $suppliers = Supplier::orderBy('name')->get();
        $products = Product::where('is_active', true)->orderBy('name')->get();
        $spareParts = SparePart::orderBy('name')->get();

        $totalPurchasesAmount = (float) Purchase::sum('total_amount');
        $totalPaidAmount = (float) Purchase::sum('paid_amount');
        $totalOutstandingPayables = (float) Supplier::sum('balance');

        return view('shop.purchases.index', compact(
            'purchases',
            'suppliers',
            'products',
            'spareParts',
            'totalPurchasesAmount',
            'totalPaidAmount',
            'totalOutstandingPayables'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless(auth()->user()?->isOwnerOrAdmin(), 403, 'Only shop owners and administrators can create inbound purchases.');

        $shopId = (int) auth()->user()?->shop_id;
        $request->validate([
            'supplier_id' => ['required', Rule::exists('suppliers', 'id')->where('shop_id', $shopId)],
            'purchase_date' => ['required', 'date'],
            'paid_amount' => ['nullable', 'numeric', 'min:0'],
            'payment_method' => ['nullable', 'in:cash,bank_transfer,card,cheque,online'],
            'payment_reference' => ['nullable', 'string', 'max:120'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.item_type' => ['required', 'in:product,spare_part,phone'],
            'items.*.item_name' => ['required', 'string', 'max:255'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'items.*.unit_cost' => ['required', 'numeric', 'min:0'],
            'items.*.product_id' => ['nullable', Rule::exists('products', 'id')->where('shop_id', $shopId)],
            'items.*.spare_part_id' => ['nullable', Rule::exists('spare_parts', 'id')->where('shop_id', $shopId)],
            'items.*.brand' => ['nullable', 'string', 'max:255'],
            'items.*.model' => ['nullable', 'string', 'max:255'],
            'items.*.imei_1' => ['nullable', 'string', 'max:50'],
            'items.*.imei_2' => ['nullable', 'string', 'max:50'],
            'items.*.selling_price' => ['nullable', 'numeric', 'min:0'],
        ]);

        $shopId = auth()->user()->shop_id ?? session('superadmin_active_shop_id');
        $supplier = Supplier::findOrFail($request->input('supplier_id'));
        $paidAmount = (float) ($request->input('paid_amount') ?? 0.00);

        DB::transaction(function () use ($request, $shopId, $supplier, $paidAmount): void {
            $purchaseNumber = 'PUR-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -5));

            $totalAmount = 0.00;
            foreach ($request->input('items') as $row) {
                $totalAmount += ((int) $row['quantity']) * ((float) $row['unit_cost']);
            }

            $paymentStatus = 'paid';
            if ($paidAmount <= 0) {
                $paymentStatus = 'unpaid';
            } elseif ($paidAmount < $totalAmount) {
                $paymentStatus = 'partial';
            }

            $appliedPaid = min($paidAmount, $totalAmount);
            $notes = trim((string) $request->input('notes'));
            if ($appliedPaid > 0) {
                $methodLabel = match ($request->input('payment_method', 'cash')) {
                    'bank_transfer' => 'Bank Transfer',
                    'card' => 'Card / POS',
                    'cheque' => 'Cheque',
                    'online' => 'Online Gateway',
                    default => 'Cash',
                };
                $payLog = '[' . now()->format('Y-m-d H:i') . '] Paid LKR ' . number_format($appliedPaid, 2) . ' via ' . $methodLabel;
                if ($ref = trim((string) $request->input('payment_reference'))) {
                    $payLog .= ' (Ref: ' . $ref . ')';
                }
                $notes = $notes !== '' ? $notes . "\n" . $payLog : $payLog;
            }

            $purchase = Purchase::create([
                'shop_id' => $shopId,
                'supplier_id' => $supplier->id,
                'purchase_number' => $purchaseNumber,
                'purchase_date' => $request->input('purchase_date'),
                'total_amount' => $totalAmount,
                'paid_amount' => $appliedPaid,
                'payment_status' => $paymentStatus,
                'notes' => $notes !== '' ? $notes : null,
            ]);

            foreach ($request->input('items') as $itemData) {
                $qty = (int) $itemData['quantity'];
                $unitCost = (float) $itemData['unit_cost'];
                $subtotal = $qty * $unitCost;

                $productId = $itemData['product_id'] ?? null;
                $sparePartId = $itemData['spare_part_id'] ?? null;
                $phoneDeviceId = null;

                if ($itemData['item_type'] === 'product' && $productId) {
                    $prod = Product::find($productId);
                    if ($prod) {
                        $activeOutletId = $purchase->outlet_id ?? (session('active_outlet_id') ?: auth()->user()?->outlet_id);
                        $prod->adjustStockForOutlet($activeOutletId ? (int) $activeOutletId : null, $qty);
                        StockMovement::create([
                            'shop_id' => $shopId,
                            'product_id' => $prod->id,
                            'type' => 'purchase',
                            'quantity' => $qty,
                            'reference_type' => 'Purchase',
                            'reference_id' => $purchase->id,
                            'notes' => "Purchased via {$purchase->purchase_number}",
                        ]);
                    }
                } elseif ($itemData['item_type'] === 'spare_part' && $sparePartId) {
                    $part = SparePart::find($sparePartId);
                    if ($part) {
                        $part->increment('stock_quantity', $qty);
                    }
                } elseif ($itemData['item_type'] === 'phone' && !empty($itemData['imei_1'])) {
                    $phone = PhoneDevice::create([
                        'shop_id' => $shopId,
                        'supplier_id' => $supplier->id,
                        'brand' => $itemData['brand'] ?? 'Smartphone',
                        'model' => $itemData['model'] ?? $itemData['item_name'],
                        'imei_1' => $itemData['imei_1'],
                        'imei_2' => $itemData['imei_2'] ?? null,
                        'purchase_cost' => $unitCost,
                        'selling_price' => (float) ($itemData['selling_price'] ?? ($unitCost * 1.15)),
                        'status' => 'in_stock',
                    ]);
                    $phoneDeviceId = $phone->id;

                    StockMovement::create([
                        'shop_id' => $shopId,
                        'phone_device_id' => $phone->id,
                        'type' => 'purchase',
                        'quantity' => 1,
                        'reference_type' => 'Purchase',
                        'reference_id' => $purchase->id,
                        'notes' => "Purchased phone {$phone->brand} {$phone->model} (IMEI: {$phone->imei_1})",
                    ]);
                }

                PurchaseItem::create([
                    'shop_id' => $shopId,
                    'purchase_id' => $purchase->id,
                    'product_id' => $productId,
                    'spare_part_id' => $sparePartId,
                    'phone_device_id' => $phoneDeviceId,
                    'item_name' => $itemData['item_name'],
                    'quantity' => $qty,
                    'unit_cost' => $unitCost,
                    'subtotal' => $subtotal,
                ]);
            }

            // Update supplier balance by uncollected difference
            $unpaidDiff = max(0, $totalAmount - $paidAmount);
            if ($unpaidDiff > 0) {
                $supplier->increment('balance', $unpaidDiff);
            }
        });

        return redirect()->route('shop.purchases')->with('success', 'Purchase record created and inventory stock updated successfully.');
    }

    /**
     * Record a follow-up payment towards an unpaid or partial inbound stock purchase.
     */
    public function pay(Request $request, Purchase $purchase): RedirectResponse
    {
        abort_unless(auth()->user()?->isOwnerOrAdmin(), 403, 'Only shop owners and administrators can record supplier payments.');

        $shopId = (int) (auth()->user()?->shop_id ?? session('superadmin_active_shop_id'));
        abort_unless((int) $purchase->shop_id === $shopId, 403, 'Unauthorized purchase access.');

        $remainingBalance = round(max(0, (float) $purchase->total_amount - (float) $purchase->paid_amount), 2);
        if ($remainingBalance <= 0) {
            return redirect()->route('shop.purchases')->with('success', 'This purchase is already fully paid.');
        }

        $validated = $request->validate([
            'payment_amount' => ['required', 'numeric', 'min:0.01', 'max:' . $remainingBalance],
            'payment_method' => ['required', 'in:cash,bank_transfer,card,cheque,online'],
            'payment_reference' => ['nullable', 'string', 'max:120'],
            'payment_notes' => ['nullable', 'string', 'max:500'],
        ]);

        $payAmount = round((float) $validated['payment_amount'], 2);

        DB::transaction(function () use ($purchase, $payAmount, $validated): void {
            $newPaid = round(min((float) $purchase->total_amount, (float) $purchase->paid_amount + $payAmount), 2);
            $newStatus = $newPaid >= (float) $purchase->total_amount ? 'paid' : 'partial';

            $methodLabel = match ($validated['payment_method']) {
                'bank_transfer' => 'Bank Transfer',
                'card' => 'Card / POS',
                'cheque' => 'Cheque',
                'online' => 'Online Gateway',
                default => 'Cash',
            };

            $logEntry = '[' . now()->format('Y-m-d H:i') . '] Paid LKR ' . number_format($payAmount, 2) . ' via ' . $methodLabel;
            if (!empty($validated['payment_reference'])) {
                $logEntry .= ' (Ref: ' . trim($validated['payment_reference']) . ')';
            }
            if (!empty($validated['payment_notes'])) {
                $logEntry .= ' — ' . trim($validated['payment_notes']);
            }

            $existingNotes = trim((string) $purchase->notes);
            $updatedNotes = $existingNotes !== '' ? $existingNotes . "\n" . $logEntry : $logEntry;

            $purchase->update([
                'paid_amount' => $newPaid,
                'payment_status' => $newStatus,
                'notes' => $updatedNotes,
            ]);

            if ($purchase->supplier) {
                $decrement = min((float) $purchase->supplier->balance, $payAmount);
                if ($decrement > 0) {
                    $purchase->supplier->decrement('balance', $decrement);
                }
            }
        });

        return redirect()->route('shop.purchases')->with('success', 'Supplier payment of LKR ' . number_format($payAmount, 2) . " recorded for {$purchase->purchase_number}.");
    }
}

