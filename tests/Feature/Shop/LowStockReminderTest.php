<?php

use App\Models\Category;
use App\Models\Platform\Shop;
use App\Models\Platform\Subscription;
use App\Models\Platform\SubscriptionPlan;
use App\Models\Product;
use App\Models\SparePart;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;

beforeEach(function (): void {
    $this->seed(DatabaseSeeder::class);
});

function createShopOwnerWithSubscription(array $shopOverrides = []): array
{
    $plan = SubscriptionPlan::first();
    $shop = Shop::factory()->create(array_merge([
        'low_stock_reminder_enabled' => true,
        'low_stock_threshold' => 5,
    ], $shopOverrides));

    Subscription::create([
        'shop_id' => $shop->id,
        'plan_id' => $plan->id,
        'status' => 'active',
        'billing_cycle' => 'monthly',
        'current_period_starts_at' => now(),
        'current_period_ends_at' => now()->addMonth(),
        'recurring_amount' => $plan->monthly_price,
    ]);

    $owner = User::factory()->create([
        'shop_id' => $shop->id,
        'email_verified_at' => now(),
    ]);
    $owner->assignRole('Shop Owner');

    return [$shop, $owner];
}

function createShopProduct(Shop $shop, array $overrides = []): Product
{
    $category = Category::withoutGlobalScopes()->firstOrCreate(
        ['shop_id' => $shop->id, 'slug' => 'accessories-' . $shop->id],
        ['name' => 'Accessories']
    );

    return Product::create(array_merge([
        'shop_id' => $shop->id,
        'category_id' => $category->id,
        'name' => 'Sample Product',
        'code' => 'CODE-' . uniqid(),
        'cost_price' => 1000,
        'retail_price' => 1800,
        'stock_quantity' => 10,
        'alert_quantity' => 3,
        'is_active' => true,
        'status' => 'active',
    ], $overrides));
}

test('shop owner can configure low stock reminder quantity threshold in settings', function (): void {
    [$shop, $owner] = createShopOwnerWithSubscription();

    $response = $this->actingAs($owner)->put(route('shop.settings.update'), [
        'name' => $shop->name,
        'currency' => 'LKR',
        'timezone' => 'Asia/Colombo',
        'low_stock_reminder_enabled' => '1',
        'low_stock_threshold' => 12,
    ]);

    $response->assertRedirect(route('shop.settings'));
    $this->assertDatabaseHas('shops', [
        'id' => $shop->id,
        'low_stock_reminder_enabled' => true,
        'low_stock_threshold' => 12,
    ]);
});

test('low stock reminder displays products and spare parts at or below configured threshold', function (): void {
    [$shop, $owner] = createShopOwnerWithSubscription(['low_stock_threshold' => 8]);

    createShopProduct($shop, [
        'name' => 'USB-C Fast Charger',
        'stock_quantity' => 8,
    ]);

    createShopProduct($shop, [
        'name' => 'Plenty Stock Case',
        'stock_quantity' => 20,
    ]);

    SparePart::create([
        'shop_id' => $shop->id,
        'name' => 'iPhone 13 OLED Display',
        'part_number' => 'IP13-OLED',
        'quality_type' => 'original',
        'cost_price' => 15000,
        'selling_price' => 25000,
        'stock_quantity' => 3,
        'alert_quantity' => 2,
    ]);

    $response = $this->actingAs($owner)->get(route('shop.dashboard'));

    $response->assertOk()
        ->assertSee('Low Stock (2)')
        ->assertSee('Low Stock Reminder (2 Items Need Attention)')
        ->assertSee('USB-C Fast Charger')
        ->assertSee('iPhone 13 OLED Display')
        ->assertDontSee('Plenty Stock Case');
});

test('disabling low stock reminder hides reminder alerts even when stock is low', function (): void {
    [$shop, $owner] = createShopOwnerWithSubscription(['low_stock_threshold' => 10]);

    createShopProduct($shop, [
        'name' => 'Low Stock Cable',
        'stock_quantity' => 2,
    ]);

    $this->actingAs($owner)->put(route('shop.settings.update'), [
        'name' => $shop->name,
        'currency' => 'LKR',
        'timezone' => 'Asia/Colombo',
        'low_stock_reminder_enabled' => '0',
        'low_stock_threshold' => 10,
    ])->assertRedirect(route('shop.settings'));

    $response = $this->actingAs($owner)->get(route('shop.dashboard'));

    $response->assertOk()
        ->assertSee('Reminders paused in settings')
        ->assertDontSee('Low Stock Reminder (');
});

test('sync existing alerts option updates alert quantity on existing products and spare parts', function (): void {
    [$shop, $owner] = createShopOwnerWithSubscription(['low_stock_threshold' => 5]);

    $product = createShopProduct($shop, [
        'alert_quantity' => 3,
    ]);

    $part = SparePart::create([
        'shop_id' => $shop->id,
        'name' => 'Battery Pack',
        'part_number' => 'BAT-01',
        'quality_type' => 'oem',
        'cost_price' => 2000,
        'selling_price' => 4500,
        'stock_quantity' => 10,
        'alert_quantity' => 2,
    ]);

    $this->actingAs($owner)->put(route('shop.settings.update'), [
        'name' => $shop->name,
        'currency' => 'LKR',
        'timezone' => 'Asia/Colombo',
        'low_stock_reminder_enabled' => '1',
        'low_stock_threshold' => 7,
        'sync_existing_alerts' => '1',
    ])->assertRedirect(route('shop.settings'));

    expect($product->fresh()->alert_quantity)->toBe(7);
    expect($part->fresh()->alert_quantity)->toBe(7);
});

test('dashboard displays 7-day free trial card and low stock reminder for trial shops', function (): void {
    $plan = SubscriptionPlan::first();
    $shop = Shop::factory()->create([
        'low_stock_reminder_enabled' => true,
        'low_stock_threshold' => 5,
    ]);

    Subscription::create([
        'shop_id' => $shop->id,
        'plan_id' => $plan->id,
        'status' => 'trial',
        'billing_cycle' => 'monthly',
        'trial_ends_at' => now()->addDays(5),
        'current_period_starts_at' => now(),
        'current_period_ends_at' => now()->addDays(5),
        'recurring_amount' => $plan->monthly_price,
    ]);

    $owner = User::factory()->create([
        'shop_id' => $shop->id,
        'email_verified_at' => now(),
    ]);
    $owner->assignRole('Shop Owner');

    createShopProduct($shop, [
        'name' => 'Trial Low Stock Item',
        'stock_quantity' => 3,
    ]);

    $response = $this->actingAs($owner)->get(route('shop.dashboard'));

    $response->assertOk()
        ->assertSee('7-Day Free Trial')
        ->assertSee('Days Left')
        ->assertSee('Upgrade Plan')
        ->assertSee('Low Stock Reminder (1 Items Need Attention)')
        ->assertSee('Trial Low Stock Item');
});

