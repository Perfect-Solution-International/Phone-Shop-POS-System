<?php

namespace App\Services;

use App\Models\Platform\Shop;
use App\Models\Product;
use App\Models\SparePart;

class LowStockService
{
    /**
     * Retrieve low-stock products and spare parts for a shop using its configured threshold.
     *
     * @return array{enabled: bool, threshold: int, products: \Illuminate\Support\Collection, spare_parts: \Illuminate\Support\Collection, total_count: int}
     */
    public function forShop(?Shop $shop, ?int $outletId = null): array
    {
        if (! $shop) {
            return [
                'enabled' => false,
                'threshold' => 5,
                'products' => collect(),
                'spare_parts' => collect(),
                'total_count' => 0,
            ];
        }

        $enabled = (bool) ($shop->low_stock_reminder_enabled ?? true);
        $threshold = max(0, (int) ($shop->low_stock_threshold ?? 5));
        $activeOutletId = $outletId ?? (session('active_outlet_id') ?: auth()->user()?->outlet_id);

        if (! $enabled) {
            return [
                'enabled' => false,
                'threshold' => $threshold,
                'products' => collect(),
                'spare_parts' => collect(),
                'total_count' => 0,
            ];
        }

        $products = Product::withoutGlobalScopes()
            ->where('shop_id', $shop->id)
            ->active()
            ->with('outletStocks')
            ->orderBy('name')
            ->get()
            ->filter(function (Product $product) use ($activeOutletId, $threshold): bool {
                $qty = $product->stockForOutlet($activeOutletId ? (int) $activeOutletId : null);
                if ($activeOutletId) {
                    $product->stock_quantity = $qty;
                }
                return $qty <= $threshold;
            })
            ->sortBy('stock_quantity')
            ->values();

        $spareParts = SparePart::withoutGlobalScopes()
            ->where('shop_id', $shop->id)
            ->where('stock_quantity', '<=', $threshold)
            ->orderBy('stock_quantity')
            ->orderBy('name')
            ->get();

        return [
            'enabled' => true,
            'threshold' => $threshold,
            'products' => $products,
            'spare_parts' => $spareParts,
            'total_count' => $products->count() + $spareParts->count(),
        ];
    }
}
