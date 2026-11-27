<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('shops', function (Blueprint $table): void {
            if (! Schema::hasColumn('shops', 'low_stock_reminder_enabled')) {
                $table->boolean('low_stock_reminder_enabled')->default(true)->after('sms_on_sale');
            }
            if (! Schema::hasColumn('shops', 'low_stock_threshold')) {
                $table->unsignedInteger('low_stock_threshold')->default(5)->after('low_stock_reminder_enabled');
            }
        });
    }

    public function down(): void
    {
        Schema::table('shops', function (Blueprint $table): void {
            $columns = [];
            if (Schema::hasColumn('shops', 'low_stock_reminder_enabled')) {
                $columns[] = 'low_stock_reminder_enabled';
            }
            if (Schema::hasColumn('shops', 'low_stock_threshold')) {
                $columns[] = 'low_stock_threshold';
            }
            if (! empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};
