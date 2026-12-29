<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('seller_order_items', function (Blueprint $table) {
            if (!Schema::hasColumn('seller_order_items', 'offer_id')) {
                $table->unsignedBigInteger('offer_id')->nullable()->after('attribute_id');
            }
            if (!Schema::hasColumn('seller_order_items', 'offer_title')) {
                $table->string('offer_title')->nullable()->after('offer_id');
            }
            if (!Schema::hasColumn('seller_order_items', 'free_qty')) {
                $table->unsignedInteger('free_qty')->default(0)->after('offer_title');
            }
            if (!Schema::hasColumn('seller_order_items', 'gift_name')) {
                $table->string('gift_name')->nullable()->after('free_qty');
            }
        });

        Schema::table('seller_order_abandoned_items', function (Blueprint $table) {
            if (!Schema::hasColumn('seller_order_abandoned_items', 'offer_id')) {
                $table->unsignedBigInteger('offer_id')->nullable()->after('attribute_id');
            }
            if (!Schema::hasColumn('seller_order_abandoned_items', 'offer_title')) {
                $table->string('offer_title')->nullable()->after('offer_id');
            }
            if (!Schema::hasColumn('seller_order_abandoned_items', 'free_qty')) {
                $table->unsignedInteger('free_qty')->default(0)->after('offer_title');
            }
            if (!Schema::hasColumn('seller_order_abandoned_items', 'gift_name')) {
                $table->string('gift_name')->nullable()->after('free_qty');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('seller_order_items', function (Blueprint $table) {
            foreach (['offer_id', 'offer_title', 'free_qty', 'gift_name'] as $col) {
                if (Schema::hasColumn('seller_order_items', $col)) {
                    $table->dropColumn($col);
                }
            }
        });

        Schema::table('seller_order_abandoned_items', function (Blueprint $table) {
            foreach (['offer_id', 'offer_title', 'free_qty', 'gift_name'] as $col) {
                if (Schema::hasColumn('seller_order_abandoned_items', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
