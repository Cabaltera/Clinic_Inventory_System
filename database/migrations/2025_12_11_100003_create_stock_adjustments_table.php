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
        Schema::create('stock_adjustments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('item_id')->constrained('inventory_items')->cascadeOnDelete();
            $table->foreignId('adjusted_by')->constrained('users')->cascadeOnDelete();
            $table->integer('quantity_adjustment');
            $table->enum('adjustment_type', ['damaged', 'expired', 'correction', 'loss', 'return', 'received']);
            $table->text('reason');
            $table->string('warehouse')->default('Main');
            $table->timestamps();
            $table->index('item_id');
            $table->index('adjusted_by');
            $table->index('adjustment_type');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_adjustments');
    }
};
