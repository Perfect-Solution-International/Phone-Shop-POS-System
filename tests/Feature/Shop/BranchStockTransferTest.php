<?php

use App\Models\Category;
use App\Models\Outlet;
use App\Models\OutletProductStock;
use App\Models\PhoneDevice;
use App\Models\Platform\Shop;
use App\Models\Platform\Subscription;
use App\Models\Platform\SubscriptionPlan;
use App\Models\Product;
use App\Models\StockTransfer;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;

beforeEach(function (): void {
    $this->seed(DatabaseSeeder::class);
});

function setupMultiBranchShop(): array
{
    $plan = SubscriptionPlan::first();
    $shop = Shop::factory()->create();

    app()->instance('tenant', $shop);
    app()->instance('tenant.id', $shop->id);

    Subscription::create([
        'shop_id' => $shop->id,
        'plan_id' => $plan->id,
        'status' => 'active',
        'billing_cycle' => 'monthly',
        'current_period_starts_at' => now(),
        'current_period_ends_at' => now()->addMonth(),
        'recurring_amount' => $plan->monthly_price,
    ]);

    $outletA = Outlet::create([
        'shop_id' => $shop->id,
        'name' => 'Main Branch',
        'code' => 'MAIN',
        'address' => 'Colombo 03',
        'is_main' => true,
        'is_active' => true,
        'approval_status' => 'approved',
    ]);

    $outletB = Outlet::create([
        'shop_id' => $shop->id,
        'name' => 'Kandy Branch',
        'code' => 'KDY',
        'address' => 'Kandy',
        'is_main' => false,
        'is_active' => true,
        'approval_status' => 'approved',
    ]);

    $owner = User::factory()->create([
        'shop_id' => $shop->id,
        'outlet_id' => $outletA->id,
        'email_verified_at' => now(),
    ]);
    $owner->assignRole('Shop Owner');

    $staffA = User::factory()->create([
        'shop_id' => $shop->id,
        'outlet_id' => $outletA->id,
        'email_verified_at' => now(),
    ]);
    $staffA->assignRole('Cashier');

    $staffB = User::factory()->create([
        'shop_id' => $shop->id,
        'outlet_id' => $outletB->id,
        'email_verified_at' => now(),
    ]);
    $staffB->assignRole('Cashier');

    test()->actingAs($owner);

    $category = Category::create([
        'shop_id' => $shop->id,
        'name' => 'Accessories',
        'slug' => 'accessories-' . $shop->id,
    ]);

    $product = Product::create([
        'shop_id' => $shop->id,
        'category_id' => $category->id,
        'name' => 'USB-C Fast Cable',
        'code' => 'CBL-001',
        'cost_price' => 500,
        'retail_price' => 1200,
        'stock_quantity' => 10,
        'alert_quantity' => 2,
        'is_active' => true,
    ]);

    OutletProductStock::create([
        'shop_id' => $shop->id,
        'outlet_id' => $outletA->id,
        'product_id' => $product->id,
        'stock_quantity' => 10,
    ]);

    $phone = PhoneDevice::create([
        'shop_id' => $shop->id,
        'outlet_id' => $outletA->id,
        'brand' => 'Apple',
        'model' => 'iPhone 15',
        'imei_1' => '111222333444555',
        'purchase_cost' => 180000,
        'selling_price' => 215000,
        'status' => 'in_stock',
    ]);

    return compact('shop', 'outletA', 'outletB', 'owner', 'staffA', 'staffB', 'product', 'phone');
}

it('dispatches multi-item branch transfers, isolates branch product stock, and restricts receipt to destination branch', function () {
    ['outletA' => $outletA, 'outletB' => $outletB, 'owner' => $owner, 'staffA' => $staffA, 'staffB' => $staffB, 'product' => $product, 'phone' => $phone] = setupMultiBranchShop();

    // 1. Owner dispatches 1 Phone + 4 Cables from Main Branch to Kandy Branch
    $this->actingAs($owner)
        ->post(route('shop.transfers.store'), [
            'from_outlet_id' => $outletA->id,
            'to_outlet_id' => $outletB->id,
            'notes' => 'Weekly branch restock',
            'items' => [
                [
                    'item_type' => 'phone',
                    'phone_device_id' => $phone->id,
                ],
                [
                    'item_type' => 'product',
                    'product_id' => $product->id,
                    'quantity' => 4,
                ],
            ],
        ])
        ->assertRedirect(route('shop.transfers.index'));

    $transfer = StockTransfer::withoutGlobalScopes()->first();
    expect($transfer)->not->toBeNull();
    expect($transfer->items()->withoutGlobalScopes()->count())->toBe(2);
    expect($phone->fresh()->status)->toBe('in_transit');
    expect($product->fresh()->stockForOutlet($outletA->id))->toBe(6);
    expect($product->fresh()->stockForOutlet($outletB->id))->toBe(0);

    // 2. Staff from source branch (outletA) cannot confirm receipt for outletB
    $this->actingAs($staffA)
        ->patch(route('shop.transfers.receive', $transfer))
        ->assertStatus(403);

    // 3. Staff from destination branch (outletB) confirms receipt
    $this->actingAs($staffB)
        ->patch(route('shop.transfers.receive', $transfer))
        ->assertRedirect(route('shop.transfers.index'));

    $transfer->refresh();
    expect($transfer->status)->toBe('received');
    expect($phone->fresh()->outlet_id)->toBe($outletB->id);
    expect($phone->fresh()->status)->toBe('in_stock');
    expect($product->fresh()->stockForOutlet($outletA->id))->toBe(6);
    expect($product->fresh()->stockForOutlet($outletB->id))->toBe(4);
    expect($product->fresh()->stock_quantity)->toBe(10);

    // 4. POS checkout at Kandy Branch cannot sell 5 cables (only 4 available at Kandy)
    $this->actingAs($staffB)
        ->withSession(['active_outlet_id' => $outletB->id])
        ->post(route('shop.pos.checkout'), [
            'items' => [
                [
                    'product_id' => $product->id,
                    'item_name' => $product->name,
                    'quantity' => 5,
                    'unit_price' => 1200,
                ],
            ],
            'payments' => [
                ['payment_method' => 'cash', 'amount' => 6000],
            ],
        ])
        ->assertSessionHas('error');

    // 5. Selling 2 cables at Kandy Branch deducts only from Kandy Branch
    $this->actingAs($staffB)
        ->withSession(['active_outlet_id' => $outletB->id])
        ->post(route('shop.pos.checkout'), [
            'items' => [
                [
                    'product_id' => $product->id,
                    'item_name' => $product->name,
                    'quantity' => 2,
                    'unit_price' => 1200,
                ],
            ],
            'payments' => [
                ['payment_method' => 'cash', 'amount' => 2400],
            ],
        ])
        ->assertRedirect();

    expect($product->fresh()->stockForOutlet($outletB->id))->toBe(2);
    expect($product->fresh()->stockForOutlet($outletA->id))->toBe(6);
    expect($product->fresh()->stock_quantity)->toBe(8);
});

it('validates source branch ownership and reverts stock when an in-transit transfer is cancelled', function () {
    ['outletA' => $outletA, 'outletB' => $outletB, 'owner' => $owner, 'product' => $product, 'phone' => $phone] = setupMultiBranchShop();

    // Cannot dispatch phone from outletB when it belongs to outletA
    $this->actingAs($owner)
        ->post(route('shop.transfers.store'), [
            'from_outlet_id' => $outletB->id,
            'to_outlet_id' => $outletA->id,
            'items' => [
                [
                    'item_type' => 'phone',
                    'phone_device_id' => $phone->id,
                ],
            ],
        ])
        ->assertSessionHasErrors();

    // Cannot dispatch more product stock than available in source branch
    $this->actingAs($owner)
        ->post(route('shop.transfers.store'), [
            'from_outlet_id' => $outletA->id,
            'to_outlet_id' => $outletB->id,
            'items' => [
                [
                    'item_type' => 'product',
                    'product_id' => $product->id,
                    'quantity' => 15,
                ],
            ],
        ])
        ->assertSessionHasErrors();

    // Valid dispatch then cancel reverts stock back to outletA
    $this->actingAs($owner)
        ->post(route('shop.transfers.store'), [
            'from_outlet_id' => $outletA->id,
            'to_outlet_id' => $outletB->id,
            'items' => [
                [
                    'item_type' => 'phone',
                    'phone_device_id' => $phone->id,
                ],
                [
                    'item_type' => 'product',
                    'product_id' => $product->id,
                    'quantity' => 3,
                ],
            ],
        ])
        ->assertRedirect(route('shop.transfers.index'));

    expect($product->fresh()->stockForOutlet($outletA->id))->toBe(7);

    $transfer = StockTransfer::withoutGlobalScopes()->first();
    $this->actingAs($owner)
        ->patch(route('shop.transfers.cancel', $transfer))
        ->assertRedirect(route('shop.transfers.index'));

    expect($transfer->fresh()->status)->toBe('cancelled');
    expect($phone->fresh()->status)->toBe('in_stock');
    expect($product->fresh()->stockForOutlet($outletA->id))->toBe(10);
    expect($product->fresh()->stock_quantity)->toBe(10);
});

it('evaluates low stock per branch and resolves payhere gateway driver with valid signature verification', function () {
    ['shop' => $shop, 'outletA' => $outletA, 'outletB' => $outletB, 'product' => $product] = setupMultiBranchShop();

    // Put 2 units in outletB (below threshold 5) while outletA has 10 units (above threshold 5)
    $product->adjustStockForOutlet($outletA->id, -2);
    $product->adjustStockForOutlet($outletB->id, 2);

    $shop->update(['low_stock_reminder_enabled' => true, 'low_stock_threshold' => 5]);
    $lowStock = app(\App\Services\LowStockService::class);

    expect($lowStock->forShop($shop, $outletA->id)['products'])->toHaveCount(0);
    expect($lowStock->forShop($shop, $outletB->id)['products'])->toHaveCount(1);

    config([
        'payment.gateways.payhere.merchant_id' => '1211149',
        'payment.gateways.payhere.secret' => 'payhere-test-secret',
        'payment.gateways.payhere.is_sandbox' => true,
    ]);

    $gateway = app(\App\Services\Payment\PaymentGatewayManager::class)->driver('payhere');
    expect($gateway->getIdentifier())->toBe('payhere');

    $payload = [
        'merchant_id' => '1211149',
        'order_id' => 'SUB-1-12345',
        'payhere_amount' => '4500.00',
        'payhere_currency' => 'LKR',
        'status_code' => '2',
        'payment_id' => 'PH-TXN-999',
    ];
    $payload['md5sig'] = $gateway->generateSignature($payload);

    $parsed = $gateway->parseCallback($payload);
    expect($parsed->isSuccessful)->toBeTrue();
    expect($parsed->signatureValid)->toBeTrue();
    expect($parsed->status)->toBe('approved');
});
