<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Platform\Shop;
use App\Models\Product;
use App\Models\Setting;
use App\Models\SparePart;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShopSettingsController extends Controller
{
    public function index(): View
    {
        abort_unless(auth()->user()?->isOwnerOrAdmin(), 403, 'Unauthorized. Shop settings are only accessible by Shop Owner / Administrator.');

        $shopId = auth()->user()->shop_id ?? session('superadmin_active_shop_id');
        $shop = Shop::with('setting')->findOrFail($shopId);
        $setting = $shop->setting ?? Setting::firstOrCreate(['shop_id' => $shop->id], ['timezone' => 'Asia/Colombo', 'currency' => 'LKR']);

        return view('shop.settings.index', compact('shop', 'setting'));
    }

    public function update(Request $request): RedirectResponse
    {
        abort_unless(auth()->user()?->isOwnerOrAdmin(), 403, 'Only shop owners and administrators can modify shop settings.');

        $shopId = auth()->user()->shop_id ?? session('superadmin_active_shop_id');
        $shop = Shop::findOrFail($shopId);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:150'],
            'address' => ['nullable', 'string', 'max:500'],
            'business_reg_number' => ['nullable', 'string', 'max:100'],
            'country' => ['nullable', 'string', 'max:100'],
            'currency' => ['required', 'string', 'max:5'],
            'timezone' => ['required', 'string', 'max:50'],
            'invoice_header_note' => ['nullable', 'string', 'max:1000'],
            'invoice_footer_note' => ['nullable', 'string', 'max:1000'],
            'warranty_terms' => ['nullable', 'string', 'max:2000'],
            'low_stock_reminder_enabled' => ['nullable', 'boolean'],
            'low_stock_threshold' => ['nullable', 'integer', 'min:0', 'max:10000'],
            'sync_existing_alerts' => ['nullable', 'boolean'],
        ]);

        $shopUpdates = [
            'name' => $data['name'],
            'phone' => $data['phone'] ?? null,
            'email' => $data['email'] ?? null,
            'address' => $data['address'] ?? null,
            'business_reg_number' => $data['business_reg_number'] ?? null,
            'country' => $data['country'] ?? 'Sri Lanka',
            'invoice_header_note' => $data['invoice_header_note'] ?? null,
            'invoice_footer_note' => $data['invoice_footer_note'] ?? null,
            'warranty_terms' => $data['warranty_terms'] ?? null,
        ];

        if ($request->has('low_stock_reminder_enabled')) {
            $shopUpdates['low_stock_reminder_enabled'] = $request->boolean('low_stock_reminder_enabled');
        }

        if (array_key_exists('low_stock_threshold', $data) && $data['low_stock_threshold'] !== null) {
            $shopUpdates['low_stock_threshold'] = (int) $data['low_stock_threshold'];
        }

        $shop->update($shopUpdates);

        if ($request->boolean('sync_existing_alerts') && isset($shopUpdates['low_stock_threshold'])) {
            Product::withoutGlobalScopes()
                ->where('shop_id', $shop->id)
                ->update(['alert_quantity' => $shopUpdates['low_stock_threshold']]);

            SparePart::withoutGlobalScopes()
                ->where('shop_id', $shop->id)
                ->update(['alert_quantity' => $shopUpdates['low_stock_threshold']]);
        }

        Setting::updateOrCreate(
            ['shop_id' => $shop->id],
            [
                'currency' => $data['currency'],
                'timezone' => $data['timezone'],
            ]
        );

        return redirect()->route('shop.settings')->with('success', 'Shop settings and invoice profile saved successfully.');
    }
}

