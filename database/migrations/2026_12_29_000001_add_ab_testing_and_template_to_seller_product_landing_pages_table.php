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
        Schema::table('seller_product_landing_pages', function (Blueprint $table) {
            if (!Schema::hasColumn('seller_product_landing_pages', 'template')) {
                $table->string('template')->default('classic')->after('marketing_angle');
            }
            if (!Schema::hasColumn('seller_product_landing_pages', 'ab_enabled')) {
                $table->boolean('ab_enabled')->default(false)->after('status')->index();
            }
            if (!Schema::hasColumn('seller_product_landing_pages', 'ab_weight')) {
                $table->unsignedTinyInteger('ab_weight')->default(50)->after('ab_enabled');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('seller_product_landing_pages', function (Blueprint $table) {
            $dropCols = [];
            foreach (['template', 'ab_enabled', 'ab_weight'] as $col) {
                if (Schema::hasColumn('seller_product_landing_pages', $col)) {
                    $dropCols[] = $col;
                }
            }
            if (!empty($dropCols)) {
                $table->dropColumn($dropCols);
            }
        });
    }
};
