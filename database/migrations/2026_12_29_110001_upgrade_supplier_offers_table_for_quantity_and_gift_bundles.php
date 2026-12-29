<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('supplier_offers', function (Blueprint $table) {
            if (!Schema::hasColumn('supplier_offers', 'supplier_id')) {
                $table->foreignId('supplier_id')->nullable()->after('id')->constrained('suppliers')->onDelete('cascade');
            }
            if (!Schema::hasColumn('supplier_offers', 'badge')) {
                $table->string('badge')->nullable()->after('title');
            }
            if (!Schema::hasColumn('supplier_offers', 'offer_type')) {
                $table->enum('offer_type', ['buy_x_get_y', 'gift', 'fixed_bundle', 'percentage', 'fixed'])
                    ->default('buy_x_get_y')
                    ->after('discount_type');
            }
            if (!Schema::hasColumn('supplier_offers', 'buy_qty')) {
                $table->unsignedInteger('buy_qty')->default(1)->after('offer_type');
            }
            if (!Schema::hasColumn('supplier_offers', 'free_qty')) {
                $table->unsignedInteger('free_qty')->default(0)->after('buy_qty');
            }
            if (!Schema::hasColumn('supplier_offers', 'gift_name')) {
                $table->string('gift_name')->nullable()->after('free_qty');
            }
            if (!Schema::hasColumn('supplier_offers', 'bundle_price')) {
                $table->decimal('bundle_price', 10, 2)->nullable()->after('gift_name');
            }
            if (!Schema::hasColumn('supplier_offers', 'free_shipping')) {
                $table->boolean('free_shipping')->default(false)->after('bundle_price');
            }
            if (!Schema::hasColumn('supplier_offers', 'sort_order')) {
                $table->integer('sort_order')->default(0)->after('status');
            }
        });

        if (Schema::getConnection()->getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE `supplier_offers` MODIFY `discount_value` DECIMAL(10, 2) NULL DEFAULT 0.00");
            DB::statement("ALTER TABLE `supplier_offers` MODIFY `start_date` DATETIME NULL DEFAULT NULL");
            DB::statement("ALTER TABLE `supplier_offers` MODIFY `end_date` DATETIME NULL DEFAULT NULL");
            DB::statement("ALTER TABLE `supplier_offers` MODIFY `status` ENUM('active', 'inactive') NOT NULL DEFAULT 'active'");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::getConnection()->getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE `supplier_offers` MODIFY `status` ENUM('active', 'inactive') NOT NULL DEFAULT 'inactive'");
        }

        Schema::table('supplier_offers', function (Blueprint $table) {
            if (Schema::hasColumn('supplier_offers', 'supplier_id')) {
                $table->dropForeign(['supplier_id']);
                $table->dropColumn('supplier_id');
            }
            foreach (['badge', 'offer_type', 'buy_qty', 'free_qty', 'gift_name', 'bundle_price', 'free_shipping', 'sort_order'] as $col) {
                if (Schema::hasColumn('supplier_offers', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
