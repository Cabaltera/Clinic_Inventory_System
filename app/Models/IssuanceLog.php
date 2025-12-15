<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IssuanceLog extends Model
{
    use HasFactory;

    protected $table = 'issuance_logs';

    protected $fillable = [
        'item_id',
        'issued_by',
        'quantity_issued',
        'recipient_name',
        'recipient_type',
        'recipient_department',
        'reason',
        'notes',
        'source_warehouse',
    ];

    /**
     * Get the inventory item
     */
    public function item(): BelongsTo
    {
        return $this->belongsTo(InventoryItem::class, 'item_id');
    }

    /**
     * Get the user who issued
     */
    public function issuedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'issued_by');
    }

    /**
     * Get the user (alias for issuedBy)
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'issued_by');
    }
}
