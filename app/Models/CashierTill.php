<?php

namespace App\Models;

use App\Support\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CashierTill extends Model
{
    use BelongsToTenant, HasFactory;

    protected $fillable = [
        'shop_id',
        'outlet_id',
        'user_id',
        'assigned_by',
        'till_name',
        'pin_code',
        'opening_cash',
        'closing_cash',
        'expected_cash',
        'status',
        'opened_at',
        'closed_at',
        'notes',
    ];

    protected $hidden = [
        'pin_code',
    ];

    protected $casts = [
        'opening_cash' => 'decimal:2',
        'closing_cash' => 'decimal:2',
        'expected_cash' => 'decimal:2',
        'opened_at' => 'datetime',
        'closed_at' => 'datetime',
    ];

    public function shop(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Platform\Shop::class, 'shop_id');
    }

    public function outlet(): BelongsTo
    {
        return $this->belongsTo(Outlet::class);
    }

    public function cashier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function assignedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }

    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class, 'till_id');
    }

    public function isOpen(): bool
    {
        return $this->status === 'open';
    }

    public function hasPin(): bool
    {
        return ! empty($this->pin_code);
    }

    public function verifyPin(?string $pin): bool
    {
        if (! $this->hasPin()) {
            return true;
        }

        return $pin !== null && \Illuminate\Support\Facades\Hash::check($pin, $this->pin_code);
    }
}
