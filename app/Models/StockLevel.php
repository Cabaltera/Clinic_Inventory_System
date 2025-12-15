<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockLevel extends Model
{
    use HasFactory;

    protected $table = 'stock_levels';

    protected $fillable = [
        'item_id',
        'warehouse',
        'department',
        'quantity',
        'reserved_quantity',
        'damaged_quantity',
        'last_counted',
    ];

    protected $casts = [
        'last_counted' => 'datetime',
    ];

    /**
     * Get the inventory item
     */
    public function item(): BelongsTo
    {
        return $this->belongsTo(InventoryItem::class, 'item_id');
    }

    /**
     * Get available quantity
     */
    public function getAvailableQuantity(): int
    {
        return max(0, $this->quantity - $this->reserved_quantity - $this->damaged_quantity);
    }
}
