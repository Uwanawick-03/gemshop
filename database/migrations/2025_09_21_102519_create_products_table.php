<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('sku', 50)->unique();
            $table->string('barcode', 100)->unique()->nullable();
            $table->text('qr_code')->nullable();
            $table->string('name');
            $table->foreignId('category_id')->constrained();
            $table->enum('product_type', ['gemstone', 'jewelry', 'accessory', 'raw_material']);

            // Gemstone specific fields
            $table->string('gemstone_type', 100)->nullable();
            $table->string('origin', 100)->nullable();
            $table->decimal('carat_weight', 8, 3)->nullable();
            $table->string('cut_type', 50)->nullable();
            $table->string('clarity', 50)->nullable();
            $table->string('color', 50)->nullable();
            $table->string('shape', 50)->nullable();
            $table->string('treatment', 100)->nullable();
            $table->string('certification', 100)->nullable();
            $table->string('certificate_number', 100)->nullable();

            // Jewelry specific fields
            $table->string('metal_type', 50)->nullable();
            $table->string('metal_purity', 20)->nullable();
            $table->decimal('gross_weight', 8, 3)->nullable();
            $table->decimal('net_weight', 8, 3)->nullable();
            $table->decimal('stone_weight', 8, 3)->nullable();
            $table->string('design_code', 50)->nullable();

            // Common fields
            $table->text('description')->nullable();
            $table->json('images')->nullable();
            $table->decimal('cost_price', 15, 2);
            $table->decimal('selling_price', 15, 2);
            $table->decimal('min_selling_price', 15, 2)->nullable();
            $table->decimal('wholesale_price', 15, 2)->nullable();
            $table->string('currency_code', 3)->default('LKR');

            // Inventory fields
            $table->integer('current_stock')->default(0);
            $table->integer('minimum_stock')->default(0);
            $table->integer('maximum_stock')->default(1000);
            $table->integer('reorder_level')->default(5);

            // Status and tracking
            $table->enum('status', ['active', 'inactive', 'discontinued'])->default('active');
            $table->boolean('is_serialized')->default(false);
            $table->json('tags')->nullable();

            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();

            $table->index('sku');
            $table->index('barcode');
            $table->index(['product_type', 'status']);
            $table->index('category_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('products');
    }
};
