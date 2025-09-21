<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained();
            $table->foreignId('location_id')->constrained('inventory_locations');
            $table->enum('movement_type', ['in', 'out', 'transfer', 'adjustment']);
            $table->enum('transaction_type', ['purchase', 'sale', 'return', 'transfer', 'adjustment', 'damage', 'theft']);
            $table->integer('quantity');
            $table->decimal('unit_cost', 15, 2)->nullable();
            $table->decimal('total_cost', 15, 2)->nullable();
            $table->string('reference_type', 50)->nullable(); // purchase_order, sales_order, etc.
            $table->unsignedBigInteger('reference_id')->nullable();
            $table->string('batch_number', 50)->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('performed_by')->constrained('users');
            $table->timestamp('performed_at')->useCurrent();

            $table->index(['product_id', 'performed_at']);
            $table->index(['location_id', 'movement_type']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('stock_movements');
    }
};
