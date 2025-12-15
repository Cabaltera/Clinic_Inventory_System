<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockAdjustment extends Model
{
    use HasFactory;

    protected $table = 'stock_adjustments';

    protected $fillable = [
        'item_id',
        'adjusted_by',
        'quantity_adjustment',
        'adjustment_type',
        'reason',
        'warehouse',
    ];

    /**
     * Get the inventory item
     */
    public function item(): BelongsTo
    {
        return $this->belongsTo(InventoryItem::class, 'item_id');
    }

    /**
     * Get the user who adjusted
     */
    public function adjustedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'adjusted_by');
    }

    /**
     * Get the user (alias for adjustedBy)
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'adjusted_by');
    }
}
