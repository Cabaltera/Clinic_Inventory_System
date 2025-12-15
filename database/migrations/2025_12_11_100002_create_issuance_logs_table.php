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
        Schema::create('issuance_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('item_id')->constrained('inventory_items')->cascadeOnDelete();
            $table->foreignId('issued_by')->constrained('users')->cascadeOnDelete();
            $table->integer('quantity_issued');
            $table->string('recipient_name');
            $table->enum('recipient_type', ['Patient', 'Staff', 'Department', 'Other']);
            $table->string('recipient_department')->nullable();
            $table->string('reason');
            $table->text('notes')->nullable();
            $table->string('source_warehouse')->default('Main');
            $table->timestamps();
            $table->index('item_id');
            $table->index('issued_by');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('issuance_logs');
    }
};
