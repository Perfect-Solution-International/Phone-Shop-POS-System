<?php

use App\Models\Platform\Shop;
use App\Models\Platform\Subscription;
use App\Models\Platform\SubscriptionPlan;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;

beforeEach(function (): void {
    $this->seed(DatabaseSeeder::class);
});

test('pwa manifest, service worker, and offline fallback assets exist and are valid', function (): void {
    expect(file_exists(public_path('manifest.json')))->toBeTrue();
    expect(file_exists(public_path('sw.js')))->toBeTrue();
    expect(file_exists(public_path('offline.html')))->toBeTrue();

    $manifest = json_decode(file_get_contents(public_path('manifest.json')), true);
    expect($manifest)->toBeArray();
    expect($manifest['start_url'])->toBe('/shop/pos');
    expect($manifest['display'])->toBe('standalone');
});

test('shop pos page includes pwa registration, offline status indicator, and offline sale queue', function (): void {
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

    $owner = User::factory()->create([
        'shop_id' => $shop->id,
        'email_verified_at' => now(),
    ]);
    $owner->assignRole('Shop Owner');

    $response = $this->actingAs($owner)->get(route('shop.pos'));

    $response->assertOk()
        ->assertSee('manifest.json', false)
        ->assertSee("navigator.serviceWorker.register('/sw.js')", false)
        ->assertSee('offlineStatusPill', false)
        ->assertSee('pos_offline_sales_queue', false);
});
