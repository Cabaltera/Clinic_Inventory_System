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
        Schema::create('inventory_items', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code')->unique();
            $table->text('description')->nullable();
            $table->enum('category', ['Medical Supplies', 'Medicine', 'Equipment', 'Consumables', 'Other']);
            $table->decimal('unit_price', 10, 2);
            $table->string('unit_of_measure')->default('pcs');
            $table->integer('reorder_level')->default(10);
            $table->integer('reorder_quantity')->default(50);
            $table->date('expiry_date')->nullable();
            $table->string('manufacturer')->nullable();
            $table->string('warehouse_location')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->index('category');
            $table->index('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventory_items');
    }
};
