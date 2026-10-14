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
        Schema::create('shipping_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->unique()->constrained('orders')->cascadeOnDelete();
            $table->enum('delivery_method', ['GLS_BOX', 'FOXPOST_BOX', 'PACKETA_ZBOX', 'PACKETA_PICKUP_POINT', 'HOME_DELIVERY']);
            $table->string('pickup_point_code', 50)->nullable();
            $table->string('name', 100);
            $table->string('phone', 30);
            $table->string('email', 100);
            $table->string('country', 50)->nullable();
            $table->string('postcode', 10)->nullable();
            $table->string('city', 60)->nullable();
            $table->string('street', 100)->nullable();
            $table->string('house_number', 20)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shipping_details');
    }
};
