<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     * NOTE: Suppliers table is now created in 2025_12_11_100004_create_reorder_settings_table.php
     */
    public function up(): void
    {
        // Suppliers table created in reorder_settings migration to maintain proper FK order
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Suppliers table dropped in reorder_settings migration
    }
};
