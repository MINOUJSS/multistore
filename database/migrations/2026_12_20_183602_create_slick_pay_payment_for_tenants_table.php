<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('slick_pay_payment_for_tenants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('slickpay_invoice_id')->nullable()->unique();
            $table->enum('status', ['pending', 'paid', 'failed'])->default('pending');
            $table->string('currency', 10)->default('dzd');
            $table->decimal('amount', 12, 2);
            $table->string('payment_type')->nullable(); // 'seller_order', 'supplier_order'
            $table->unsignedBigInteger('payment_reference_id')->nullable();
            $table->string('checkout_url')->nullable();
            $table->json('payload')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('slick_pay_payment_for_tenants');
    }
};
