<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Outlet;
use App\Models\PhoneDevice;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\StockTransfer;
use App\Models\StockTransferItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class StockTransferViewController extends Controller
{
    public function index(Request $request): View
    {
        $shopId = auth()->user()->shop_id ?? session('superadmin_active_shop_id');
        $status = $request->input('status');

        $query = StockTransfer::with(['fromOutlet', 'toOutlet', 'dispatchedByUser', 'receivedByUser', 'items.phoneDevice', 'items.product'])
            ->where('shop_id', $shopId);

        if ($status) {
            $query->where('status', $status);
        }

        $transfers = $query->latest()->paginate(15);

        $outlets = Outlet::where('shop_id', $shopId)->orderBy('name')->get();

        // In-stock phones available for transfer (with outlet_id for client-side branch filtering)
        $availablePhones = PhoneDevice::where('shop_id', $shopId)
            ->whereIn('status', ['in_stock', 'In Stock'])
            ->with('outlet')
            ->orderBy('brand')
            ->orderBy('model')
            ->get();

        $availableProducts = Product::where('shop_id', $shopId)
            ->where('stock_quantity', '>', 0)
            ->with('outletStocks')
            ->orderBy('name')
            ->get();

        $inTransitCount = StockTransfer::where('shop_id', $shopId)->where('status', 'in_transit')->count();
        $completedCount = StockTransfer::where('shop_id', $shopId)->where('status', 'received')->count();

        return view('shop.transfers.index', compact(
            'transfers',
            'outlets',
            'availablePhones',
            'availableProducts',
            'inTransitCount',
            'completedCount',
            'status'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $shopId = auth()->user()->shop_id ?? session('superadmin_active_shop_id');

        // Support both multi-item array payload and legacy single-item payload
        if ($request->has('items') && is_array($request->input('items'))) {
            $data = $request->validate([
                'from_outlet_id' => ['required', Rule::exists('outlets', 'id')->where('shop_id', $shopId)],
                'to_outlet_id' => ['required', Rule::exists('outlets', 'id')->where('shop_id', $shopId), 'different:from_outlet_id'],
                'notes' => ['nullable', 'string', 'max:500'],
                'items' => ['required', 'array', 'min:1'],
                'items.*.item_type' => ['required', 'in:phone,product'],
                'items.*.phone_device_id' => ['nullable', 'required_if:items.*.item_type,phone', Rule::exists('phone_devices', 'id')->where('shop_id', $shopId)],
                'items.*.product_id' => ['nullable', 'required_if:items.*.item_type,product', Rule::exists('products', 'id')->where('shop_id', $shopId)],
                'items.*.quantity' => ['nullable', 'integer', 'min:1'],
            ]);
            $rawItems = $data['items'];
        } else {
            $data = $request->validate([
                'from_outlet_id' => ['required', Rule::exists('outlets', 'id')->where('shop_id', $shopId)],
                'to_outlet_id' => ['required', Rule::exists('outlets', 'id')->where('shop_id', $shopId), 'different:from_outlet_id'],
                'item_type' => ['required', 'in:phone,product'],
                'phone_device_id' => ['nullable', 'required_if:item_type,phone', Rule::exists('phone_devices', 'id')->where('shop_id', $shopId)],
                'product_id' => ['nullable', 'required_if:item_type,product', Rule::exists('products', 'id')->where('shop_id', $shopId)],
                'quantity' => ['nullable', 'integer', 'min:1'],
                'notes' => ['nullable', 'string', 'max:500'],
            ]);
            $rawItems = [[
                'item_type' => $data['item_type'],
                'phone_device_id' => $data['phone_device_id'] ?? null,
                'product_id' => $data['product_id'] ?? null,
                'quantity' => $data['quantity'] ?? 1,
            ]];
        }

        $transferNumber = 'TRF-' . strtoupper(substr(uniqid(), -5));
        $fromOutletId = (int) $data['from_outlet_id'];
        $toOutletId = (int) $data['to_outlet_id'];

        DB::transaction(function () use ($shopId, $data, $rawItems, $transferNumber, $fromOutletId, $toOutletId) {
            $transfer = StockTransfer::create([
                'shop_id' => $shopId,
                'transfer_number' => $transferNumber,
                'from_outlet_id' => $fromOutletId,
                'to_outlet_id' => $toOutletId,
                'dispatched_by' => auth()->id(),
                'status' => 'in_transit',
                'notes' => $data['notes'] ?? null,
                'dispatched_at' => now(),
            ]);

            $seenPhones = [];

            foreach ($rawItems as $index => $item) {
                $itemType = $item['item_type'];
                $qty = $itemType === 'phone' ? 1 : max(1, (int) ($item['quantity'] ?? 1));

                if ($itemType === 'phone') {
                    $phoneId = (int) ($item['phone_device_id'] ?? 0);
                    if (in_array($phoneId, $seenPhones, true)) {
                        throw ValidationException::withMessages([
                            "items.{$index}.phone_device_id" => 'Duplicate phone selected in the same transfer.',
                        ]);
                    }
                    $seenPhones[] = $phoneId;

                    $phone = PhoneDevice::where('shop_id', $shopId)->lockForUpdate()->findOrFail($phoneId);
                    $normalizedStatus = strtolower(trim(str_replace(' ', '_', (string) $phone->status)));

                    if ($normalizedStatus !== 'in_stock') {
                        throw ValidationException::withMessages([
                            "items.{$index}.phone_device_id" => "Phone IMEI {$phone->imei_1} is not in stock (status: {$phone->status}).",
                        ]);
                    }

                    if ($phone->outlet_id && (int) $phone->outlet_id !== $fromOutletId) {
                        $branchName = $phone->outlet?->name ?? "Outlet #{$phone->outlet_id}";
                        throw ValidationException::withMessages([
                            "items.{$index}.phone_device_id" => "Phone IMEI {$phone->imei_1} belongs to '{$branchName}', not the selected source branch.",
                        ]);
                    }

                    $itemName = "{$phone->brand} {$phone->model} (IMEI: {$phone->imei_1})";
                    $phone->update([
                        'status' => 'In Transit',
                    ]);
                } else {
                    $productId = (int) ($item['product_id'] ?? 0);
                    $product = Product::where('shop_id', $shopId)->lockForUpdate()->findOrFail($productId);
                    $availableInBranch = $product->stockForOutlet($fromOutletId);

                    if ($availableInBranch < $qty) {
                        throw ValidationException::withMessages([
                            "items.{$index}.quantity" => "Insufficient stock for '{$product->name}' in source branch. Available: {$availableInBranch}, Requested: {$qty}.",
                        ]);
                    }

                    $itemName = $product->name;
                    $product->adjustStockForOutlet($fromOutletId, -$qty);

                    StockMovement::create([
                        'shop_id' => $shopId,
                        'product_id' => $product->id,
                        'type' => 'transfer_out',
                        'quantity' => -$qty,
                        'reference_type' => 'StockTransfer',
                        'reference_id' => $transfer->id,
                        'notes' => "{$transferNumber}: Dispatched from Outlet #{$fromOutletId} to Outlet #{$toOutletId}",
                    ]);
                }

                StockTransferItem::create([
                    'shop_id' => $shopId,
                    'stock_transfer_id' => $transfer->id,
                    'item_type' => $itemType,
                    'phone_device_id' => $itemType === 'phone' ? $item['phone_device_id'] : null,
                    'product_id' => $itemType === 'product' ? $item['product_id'] : null,
                    'item_name' => $itemName,
                    'quantity' => $qty,
                ]);
            }
        });

        $count = count($rawItems);
        return redirect()->route('shop.transfers.index')
            ->with('success', "Stock Transfer {$transferNumber} ({$count} item" . ($count > 1 ? 's' : '') . ") dispatched and marked In Transit.");
    }

    public function receive(StockTransfer $transfer): RedirectResponse
    {
        if ($transfer->status !== 'in_transit') {
            return redirect()->route('shop.transfers.index')->with('error', 'Only in-transit transfers can be confirmed.');
        }

        $user = auth()->user();
        if ($user && ! $user->isOwnerOrAdmin() && $user->outlet_id && (int) $user->outlet_id !== (int) $transfer->to_outlet_id) {
            abort(403, 'Only staff assigned to the destination branch or the shop owner can confirm receipt of this transfer.');
        }

        DB::transaction(function () use ($transfer) {
            foreach ($transfer->items as $item) {
                if ($item->item_type === 'phone' && $item->phoneDevice) {
                    $item->phoneDevice->update([
                        'outlet_id' => $transfer->to_outlet_id,
                        'status' => 'in_stock',
                    ]);
                } elseif ($item->item_type === 'product' && $item->product) {
                    $item->product->adjustStockForOutlet((int) $transfer->to_outlet_id, (int) $item->quantity);

                    StockMovement::create([
                        'shop_id' => $transfer->shop_id,
                        'product_id' => $item->product_id,
                        'type' => 'transfer_in',
                        'quantity' => $item->quantity,
                        'reference_type' => 'StockTransfer',
                        'reference_id' => $transfer->id,
                        'notes' => "{$transfer->transfer_number}: Received at Destination Outlet #{$transfer->to_outlet_id}",
                    ]);
                }
            }

            $transfer->update([
                'status' => 'received',
                'received_by' => auth()->id(),
                'received_at' => now(),
            ]);
        });

        return redirect()->route('shop.transfers.index')
            ->with('success', "Stock Transfer {$transfer->transfer_number} received and added to destination branch stock.");
    }

    public function cancel(StockTransfer $transfer): RedirectResponse
    {
        if ($transfer->status !== 'in_transit') {
            return redirect()->route('shop.transfers.index')->with('error', 'Only in-transit transfers can be cancelled.');
        }

        $user = auth()->user();
        if ($user && ! $user->isOwnerOrAdmin() && $user->outlet_id && (int) $user->outlet_id !== (int) $transfer->from_outlet_id) {
            abort(403, 'Only staff assigned to the source branch or the shop owner can cancel this transfer.');
        }

        DB::transaction(function () use ($transfer) {
            foreach ($transfer->items as $item) {
                if ($item->item_type === 'phone' && $item->phoneDevice) {
                    $item->phoneDevice->update([
                        'status' => 'in_stock',
                    ]);
                } elseif ($item->item_type === 'product' && $item->product) {
                    $item->product->adjustStockForOutlet((int) $transfer->from_outlet_id, (int) $item->quantity);

                    StockMovement::create([
                        'shop_id' => $transfer->shop_id,
                        'product_id' => $item->product_id,
                        'type' => 'transfer_cancel',
                        'quantity' => $item->quantity,
                        'reference_type' => 'StockTransfer',
                        'reference_id' => $transfer->id,
                        'notes' => "{$transfer->transfer_number}: Transfer cancelled; reverted to Source Outlet #{$transfer->from_outlet_id}",
                    ]);
                }
            }

            $transfer->update([
                'status' => 'cancelled',
            ]);
        });

        return redirect()->route('shop.transfers.index')
            ->with('success', "Stock Transfer {$transfer->transfer_number} cancelled and items reverted to source outlet.");
    }
}
