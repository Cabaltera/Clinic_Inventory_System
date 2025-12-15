<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReorderSetting extends Model
{
    use HasFactory;

    protected $table = 'reorder_settings';

    protected $fillable = [
        'item_id',
        'supplier_id',
        'reorder_level',
        'reorder_quantity',
        'unit_cost',
        'lead_time_days',
        'supplier_code',
        'is_preferred',
    ];

    protected $casts = [
        'unit_cost' => 'decimal:2',
        'is_preferred' => 'boolean',
    ];

    /**
     * Get the inventory item
     */
    public function item(): BelongsTo
    {
        return $this->belongsTo(InventoryItem::class, 'item_id');
    }

    /**
     * Get the supplier
     */
    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }
}
