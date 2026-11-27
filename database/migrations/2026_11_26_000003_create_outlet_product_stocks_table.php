<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('outlet_product_stocks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shop_id')->constrained('shops')->cascadeOnDelete();
            $table->foreignId('outlet_id')->constrained('outlets')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->integer('stock_quantity')->default(0);
            $table->timestamps();

            $table->unique(['outlet_id', 'product_id']);
            $table->index(['shop_id', 'outlet_id']);
        });

        // Backfill existing product quantities into each shop's main (or first) outlet
        $now = now();
        $products = DB::table('products')->select('id', 'shop_id', 'stock_quantity')->get();
        $mainOutlets = [];

        foreach ($products as $product) {
            if (! isset($mainOutlets[$product->shop_id])) {
                $outletId = DB::table('outlets')
                    ->where('shop_id', $product->shop_id)
                    ->orderByDesc('is_main')
                    ->orderBy('id')
                    ->value('id');
                $mainOutlets[$product->shop_id] = $outletId;
            }

            $targetOutletId = $mainOutlets[$product->shop_id];
            if ($targetOutletId && (int) $product->stock_quantity > 0) {
                DB::table('outlet_product_stocks')->insert([
                    'shop_id' => $product->shop_id,
                    'outlet_id' => $targetOutletId,
                    'product_id' => $product->id,
                    'stock_quantity' => (int) $product->stock_quantity,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('outlet_product_stocks');
    }
};
