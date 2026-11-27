<?php

namespace App\Models;

use App\Support\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use BelongsToTenant, HasFactory;

    protected $fillable = [
        'shop_id',
        'category_id',
        'brand_id',
        'supplier_id',
        'name',
        'code',
        'type',
        'image_path',
        'cost_price',
        'retail_price',
        'wholesale_price',
        'stock_quantity',
        'alert_quantity',
        'is_active',
        'status',
    ];

    protected $casts = [
        'cost_price' => 'decimal:2',
        'retail_price' => 'decimal:2',
        'wholesale_price' => 'decimal:2',
        'stock_quantity' => 'integer',
        'alert_quantity' => 'integer',
        'is_active' => 'boolean',
    ];

    protected $appends = [
        'image_url',
        'barcode',
        'sku',
        'selling_price',
        'quantity',
    ];

    protected static function booted(): void
    {
        static::saving(function (Product $product): void {
            if ($product->isDirty('is_active') && ! $product->isDirty('status')) {
                $product->status = $product->is_active ? 'active' : 'inactive';
            } elseif ($product->isDirty('status') && ! $product->isDirty('is_active')) {
                $product->is_active = ($product->status === 'active');
            }
        });
    }

    public function scopeActive($query)
    {
        return $query->where(function ($q): void {
            $q->where('is_active', true)->orWhere('status', 'active');
        });
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function phoneDevices(): HasMany
    {
        return $this->hasMany(PhoneDevice::class);
    }

    public function outletStocks(): HasMany
    {
        return $this->hasMany(OutletProductStock::class);
    }

    /**
     * Get available stock for a specific branch, falling back to shop-wide stock
     * when no branch-level stock rows have been initialized yet for this product.
     */
    public function stockForOutlet(?int $outletId): int
    {
        if (! $outletId) {
            return (int) $this->stock_quantity;
        }

        if ($this->relationLoaded('outletStocks')) {
            if ($this->outletStocks->isEmpty()) {
                return (int) $this->stock_quantity;
            }
            $row = $this->outletStocks->firstWhere('outlet_id', $outletId);
            return $row ? (int) $row->stock_quantity : 0;
        }

        $row = OutletProductStock::withoutGlobalScopes()
            ->where('product_id', $this->id)
            ->where('outlet_id', $outletId)
            ->first();

        if ($row) {
            return (int) $row->stock_quantity;
        }

        $hasAnyOutletRows = OutletProductStock::withoutGlobalScopes()
            ->where('product_id', $this->id)
            ->exists();

        return $hasAnyOutletRows ? 0 : (int) $this->stock_quantity;
    }

    /**
     * Adjust stock for a specific branch and keep total products.stock_quantity in sync.
     */
    public function adjustStockForOutlet(?int $outletId, int $delta): void
    {
        if (! $outletId) {
            $this->update(['stock_quantity' => max(0, (int) $this->stock_quantity + $delta)]);
            return;
        }

        $hasAnyOutletRows = OutletProductStock::withoutGlobalScopes()
            ->where('product_id', $this->id)
            ->exists();

        if (! $hasAnyOutletRows && (int) $this->stock_quantity > 0) {
            OutletProductStock::withoutGlobalScopes()->create([
                'shop_id' => $this->shop_id,
                'outlet_id' => $outletId,
                'product_id' => $this->id,
                'stock_quantity' => (int) $this->stock_quantity,
            ]);
        }

        $row = OutletProductStock::withoutGlobalScopes()
            ->where('product_id', $this->id)
            ->where('outlet_id', $outletId)
            ->first();

        if ($row) {
            $row->update(['stock_quantity' => max(0, (int) $row->stock_quantity + $delta)]);
        } else {
            OutletProductStock::withoutGlobalScopes()->create([
                'shop_id' => $this->shop_id,
                'outlet_id' => $outletId,
                'product_id' => $this->id,
                'stock_quantity' => max(0, $delta),
            ]);
        }

        $total = (int) OutletProductStock::withoutGlobalScopes()
            ->where('product_id', $this->id)
            ->sum('stock_quantity');

        $this->update(['stock_quantity' => $total]);
    }

    public function isPhone(): bool
    {
        return $this->type === 'phone_device';
    }

    public function isLowStock(): bool
    {
        return $this->stock_quantity <= $this->alert_quantity;
    }

    public function getQuantityAttribute(): int
    {
        return (int) ($this->attributes['stock_quantity'] ?? 0);
    }

    public function setQuantityAttribute($value): void
    {
        $this->attributes['stock_quantity'] = $value;
    }

    public function getSellingPriceAttribute(): float
    {
        return (float) ($this->attributes['retail_price'] ?? 0);
    }

    public function setSellingPriceAttribute($value): void
    {
        $this->attributes['retail_price'] = $value;
    }

    public function getBarcodeAttribute(): ?string
    {
        return $this->attributes['code'] ?? null;
    }

    public function getSkuAttribute(): ?string
    {
        return $this->attributes['code'] ?? null;
    }

    public function getStatusAttribute(): string
    {
        return $this->attributes['status'] ?? (($this->attributes['is_active'] ?? true) ? 'active' : 'inactive');
    }

    public function getImageUrlAttribute(): ?string
    {
        if (! empty($this->image_path)) {
            return asset('storage/' . $this->image_path);
        }
        return null;
    }
}

