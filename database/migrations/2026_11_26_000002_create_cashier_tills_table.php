<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('cashier_tills')) {
            Schema::create('cashier_tills', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('shop_id')->constrained('shops')->cascadeOnDelete();
                $table->foreignId('outlet_id')->nullable()->constrained('outlets')->nullOnDelete();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->foreignId('assigned_by')->nullable()->constrained('users')->nullOnDelete();
                $table->string('till_name');
                $table->decimal('opening_cash', 12, 2)->default(0.00);
                $table->decimal('closing_cash', 12, 2)->nullable();
                $table->decimal('expected_cash', 12, 2)->nullable();
                $table->string('status')->default('open'); // open, closed
                $table->timestamp('opened_at')->useCurrent();
                $table->timestamp('closed_at')->nullable();
                $table->text('notes')->nullable();
                $table->timestamps();

                $table->index(['shop_id', 'status']);
                $table->index(['shop_id', 'user_id', 'status']);
            });
        }

        if (Schema::hasTable('sales') && ! Schema::hasColumn('sales', 'till_id')) {
            Schema::table('sales', function (Blueprint $table): void {
                $table->foreignId('till_id')->nullable()->after('user_id')->constrained('cashier_tills')->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('sales') && Schema::hasColumn('sales', 'till_id')) {
            Schema::table('sales', function (Blueprint $table): void {
                $table->dropConstrainedForeignId('till_id');
            });
        }
        Schema::dropIfExists('cashier_tills');
    }
};
