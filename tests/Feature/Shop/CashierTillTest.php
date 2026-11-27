<?php

use App\Models\CashierTill;
use App\Models\Category;
use App\Models\Outlet;
use App\Models\Platform\Shop;
use App\Models\Platform\Subscription;
use App\Models\Platform\SubscriptionPlan;
use App\Models\Product;
use App\Models\Sale;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;

beforeEach(function (): void {
    $this->seed(DatabaseSeeder::class);
});

function createShopWithTwoCashiers(): array
{
    $plan = SubscriptionPlan::first();
    $shop = Shop::factory()->create();

    Subscription::create([
        'shop_id' => $shop->id,
        'plan_id' => $plan->id,
        'status' => 'active',
        'billing_cycle' => 'monthly',
        'current_period_starts_at' => now(),
        'current_period_ends_at' => now()->addMonth(),
        'recurring_amount' => $plan->monthly_price,
    ]);

    $outlet = Outlet::create([
        'shop_id' => $shop->id,
        'name' => 'Main Counter',
        'code' => 'MAIN-01',
        'address' => '100 Main Street, Colombo',
        'is_main' => true,
        'is_active' => true,
        'approval_status' => 'approved',
    ]);

    $owner = User::factory()->create([
        'shop_id' => $shop->id,
        'outlet_id' => $outlet->id,
        'name' => 'Shop Owner',
        'email_verified_at' => now(),
    ]);
    $owner->assignRole('Shop Owner');

    $cashierOne = User::factory()->create([
        'shop_id' => $shop->id,
        'outlet_id' => $outlet->id,
        'name' => 'Kasun Cashier',
        'email_verified_at' => now(),
    ]);
    $cashierOne->assignRole('Cashier');

    $cashierTwo = User::factory()->create([
        'shop_id' => $shop->id,
        'outlet_id' => $outlet->id,
        'name' => 'Nimali Cashier',
        'email_verified_at' => now(),
    ]);
    $cashierTwo->assignRole('Cashier');

    $category = Category::withoutGlobalScopes()->firstOrCreate(
        ['shop_id' => $shop->id, 'slug' => 'accessories-' . $shop->id],
        ['name' => 'Accessories']
    );

    $product = Product::create([
        'shop_id' => $shop->id,
        'category_id' => $category->id,
        'name' => 'Fast Charger 20W',
        'code' => 'CHG-20W-' . uniqid(),
        'cost_price' => 1500,
        'retail_price' => 3000,
        'stock_quantity' => 50,
        'alert_quantity' => 5,
        'is_active' => true,
        'status' => 'active',
    ]);

    return [$shop, $outlet, $owner, $cashierOne, $cashierTwo, $product];
}

test('shop owner can open and assign tills for staff and attribute sales to each cashier separately', function (): void {
    [$shop, $outlet, $owner, $cashierOne, $cashierTwo, $product] = createShopWithTwoCashiers();

    // 1. Owner opens Morning Till for Kasun Cashier and sets it active
    $this->actingAs($owner)->post(route('shop.tills.store'), [
        'user_id' => $cashierOne->id,
        'outlet_id' => $outlet->id,
        'till_name' => 'Morning Till #1',
        'opening_cash' => 5000,
        'set_active' => '1',
    ])->assertRedirect(route('shop.tills.index'));

    $tillOne = CashierTill::withoutGlobalScopes()->where('user_id', $cashierOne->id)->first();
    expect($tillOne)->not->toBeNull();
    expect($tillOne->status)->toBe('open');

    // 2. Sale processed while Kasun's Till is active is attributed to Kasun
    $this->actingAs($owner)->postJson(route('shop.pos.checkout'), [
        'customer_name' => 'Customer A',
        'customer_phone' => '0771111111',
        'items' => [
            ['product_id' => $product->id, 'quantity' => 1, 'unit_price' => 3000],
        ],
        'payments' => [
            ['payment_method' => 'cash', 'amount' => 3000],
        ],
    ])->assertCreated();

    $saleOne = Sale::withoutGlobalScopes()->latest('id')->first();
    expect((int) $saleOne->user_id)->toBe($cashierOne->id);
    expect((int) $saleOne->till_id)->toBe($tillOne->id);

    // 3. Kasun finishes shift -> Owner closes Kasun's Till
    $this->actingAs($owner)->post(route('shop.tills.close', $tillOne), [
        'closing_cash' => 8000,
    ])->assertRedirect(route('shop.tills.index'));

    $tillOne->refresh();
    expect($tillOne->status)->toBe('closed');
    expect((float) $tillOne->expected_cash)->toBe(8000.0);

    // 4. Owner opens Evening Till for Nimali Cashier and sets it active
    $this->actingAs($owner)->post(route('shop.tills.store'), [
        'user_id' => $cashierTwo->id,
        'outlet_id' => $outlet->id,
        'till_name' => 'Evening Till #2',
        'opening_cash' => 2000,
        'set_active' => '1',
    ])->assertRedirect(route('shop.tills.index'));

    $tillTwo = CashierTill::withoutGlobalScopes()->where('user_id', $cashierTwo->id)->first();

    // 5. Sale processed while Nimali's Till is active is attributed to Nimali
    $this->actingAs($owner)->postJson(route('shop.pos.checkout'), [
        'customer_name' => 'Customer B',
        'customer_phone' => '0772222222',
        'items' => [
            ['product_id' => $product->id, 'quantity' => 2, 'unit_price' => 3000],
        ],
        'payments' => [
            ['payment_method' => 'cash', 'amount' => 6000],
        ],
    ])->assertCreated();

    $saleTwo = Sale::withoutGlobalScopes()->latest('id')->first();
    expect((int) $saleTwo->user_id)->toBe($cashierTwo->id);
    expect((int) $saleTwo->till_id)->toBe($tillTwo->id);

    // 6. Verify Sales page displays both cashiers accurately and supports filtering by cashier
    $this->actingAs($owner)->get(route('shop.sales'))
        ->assertOk()
        ->assertSee('Kasun Cashier')
        ->assertSee('Morning Till #1')
        ->assertSee('Nimali Cashier')
        ->assertSee('Evening Till #2');

    $this->actingAs($owner)->get(route('shop.sales', ['cashier_id' => $cashierOne->id]))
        ->assertOk()
        ->assertSee('Customer A')
        ->assertDontSee('Customer B');

    // 7. Verify Cashbook shows both Tills and Cashier names
    $this->actingAs($owner)->get(route('shop.cashbook'))
        ->assertOk()
        ->assertSee('Cashier Tills &amp; Staff Shift Breakdown', false)
        ->assertSee('Kasun Cashier')
        ->assertSee('Nimali Cashier');
});

test('non-owner staff cannot create or assign tills for other staff members', function (): void {
    [$shop, $outlet, $owner, $cashierOne, $cashierTwo] = createShopWithTwoCashiers();

    $this->actingAs($cashierOne)->post(route('shop.tills.store'), [
        'user_id' => $cashierTwo->id,
        'till_name' => 'Unauthorized Till',
        'opening_cash' => 1000,
    ])->assertForbidden();
});

test('shop owner can create a cashier login with pin-protected till and cashier can log in', function (): void {
    [$shop, $outlet, $owner, $cashierOne] = createShopWithTwoCashiers();

    // Non-owner cannot create cashier logins
    $this->actingAs($cashierOne)->post(route('shop.tills.cashier-account'), [
        'name' => 'Unauthorized Cashier',
        'email' => 'unauth@shop.lk',
        'password' => 'Secret123!',
    ])->assertForbidden();

    // Owner creates new Cashier login + opens PIN-protected Till
    $this->actingAs($owner)->post(route('shop.tills.cashier-account'), [
        'name' => 'Saman Cashier',
        'email' => 'saman@shop.lk',
        'phone' => '0779876543',
        'password' => 'Cashier@123',
        'outlet_id' => $outlet->id,
        'open_till_now' => 1,
        'till_name' => 'Counter 3 - Saman',
        'opening_cash' => 2500,
        'pin_code' => '4321',
    ])->assertRedirect(route('shop.tills.index'));

    $samanUser = User::where('email', 'saman@shop.lk')->first();
    expect($samanUser)->not->toBeNull();
    expect($samanUser->hasRole('Cashier'))->toBeTrue();
    expect($samanUser->outlet_id)->toBe($outlet->id);

    $samanTill = CashierTill::withoutGlobalScopes()->where('user_id', $samanUser->id)->first();
    expect($samanTill)->not->toBeNull();
    expect($samanTill->hasPin())->toBeTrue();

    // Switching to Saman's Till with wrong PIN fails
    $this->actingAs($owner)->post(route('shop.tills.switch'), [
        'till_id' => $samanTill->id,
        'pin_code' => '9999',
    ])->assertSessionHas('error');
    expect(session('active_till_id'))->not->toBe($samanTill->id);

    // Switching to Saman's Till with correct PIN succeeds
    $this->actingAs($owner)->post(route('shop.tills.switch'), [
        'till_id' => $samanTill->id,
        'pin_code' => '4321',
    ])->assertSessionHas('success');
    expect((int) session('active_till_id'))->toBe($samanTill->id);

    // Newly created Cashier can authenticate and open POS with their Till
    auth()->logout();
    $this->post('/login', [
        'email' => 'saman@shop.lk',
        'password' => 'Cashier@123',
    ])->assertRedirect();

    $this->actingAs($samanUser)->get(route('shop.pos'))
        ->assertOk()
        ->assertSee('Saman Cashier');
});

test('pos checkout allows custom ad-hoc sale without an inventory product', function (): void {
    [$shop, $outlet, $owner, $cashierOne] = createShopWithTwoCashiers();

    $this->actingAs($cashierOne)
        ->post(route('shop.pos.checkout'), [
            'customer_name' => 'Walk-in Custom Buyer',
            'customer_phone' => '0775551122',
            'items' => [
                [
                    'item_name' => 'Tempered Glass & Fitting',
                    'quantity' => 2,
                    'unit_price' => 1500,
                ],
            ],
            'payments' => [
                ['payment_method' => 'cash', 'amount' => 3000],
            ],
        ])
        ->assertRedirect(route('shop.pos'));

    $sale = Sale::withoutGlobalScopes()->latest('id')->first();
    expect($sale)->not->toBeNull();
    expect((float) $sale->total_amount)->toBe(3000.0);
    expect($sale->items()->withoutGlobalScopes()->first()->item_name)->toBe('Tempered Glass & Fitting');
});
