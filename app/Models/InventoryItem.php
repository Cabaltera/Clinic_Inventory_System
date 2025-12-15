<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class InventoryItem extends Model
{
    use HasFactory;

    protected $table = 'inventory_items';

    protected $fillable = [
        'name',
        'code',
        'description',
        'category',
        'unit_price',
        'unit_of_measure',
        'reorder_level',
        'reorder_quantity',
        'expiry_date',
        'manufacturer',
        'warehouse_location',
        'is_active',
    ];

    protected $casts = [
        'expiry_date' => 'date',
        'is_active' => 'boolean',
        'unit_price' => 'decimal:2',
    ];

    /**
     * Get the stock levels for this item
     */
    public function stockLevels(): HasMany
    {
        return $this->hasMany(StockLevel::class, 'item_id');
    }

    /**
     * Get the issuance logs for this item
     */
    public function issuanceLogs(): HasMany
    {
        return $this->hasMany(IssuanceLog::class, 'item_id');
    }

    /**
     * Get the stock adjustments for this item
     */
    public function stockAdjustments(): HasMany
    {
        return $this->hasMany(StockAdjustment::class, 'item_id');
    }

    /**
     * Get the adjustments (alias for stockAdjustments)
     */
    public function adjustments(): HasMany
    {
        return $this->hasMany(StockAdjustment::class, 'item_id');
    }

    /**
     * Get the reorder settings for this item
     */
    public function reorderSettings(): HasMany
    {
        return $this->hasMany(ReorderSetting::class, 'item_id');
    }

    /**
     * Get the total quantity across all warehouses
     */
    public function getTotalQuantity(): int
    {
        return $this->stockLevels()->sum('quantity');
    }

    /**
     * Check if item is low stock
     */
    public function isLowStock(): bool
    {
        return $this->getTotalQuantity() <= $this->reorder_level;
    }

    /**
     * Check if item is out of stock
     */
    public function isOutOfStock(): bool
    {
        return $this->getTotalQuantity() === 0;
    }

    /**
     * Check if item is soon to expire
     */
    public function isSoonToExpire(): bool
    {
        if (!$this->expiry_date) {
            return false;
        }
        return $this->expiry_date->diffInDays(now()) <= 30;
    }
}
