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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('sku', 13)->unique();
            $table->string('ean', 13)->unique();
            $table->string('name', 254);
            $table->text('description')->nullable();
            $table->foreignId('category_id')->constrained('categories', 'id');
            $table->decimal('unit_price', 10, 2);
            $table->string('unit', 5);
            $table->integer('min_stock');
            $table->boolean('is_active');
            $table->timestamps();
            $table->softDeletes('deleted_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
