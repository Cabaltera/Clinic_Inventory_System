<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DispensingRecord extends Model
{
    use HasFactory;

    protected $table = 'dispensing_records';

    protected $fillable = [
        'prescription_id',
        'prescription_medicine_id',
        'item_id',
        'medicine_name',
        'quantity_dispensed',
        'batch_number',
        'expiry_date',
        'unit_price',
        'dispensed_by',
        'dispensed_date',
        'notes',
        'is_returned',
        'return_date',
        'return_reason',
    ];

    protected $casts = [
        'expiry_date' => 'date',
        'dispensed_date' => 'datetime',
        'return_date' => 'datetime',
        'is_returned' => 'boolean',
    ];

    /**
     * Get the prescription
     */
    public function prescription(): BelongsTo
    {
        return $this->belongsTo(Prescription::class);
    }

    /**
     * Get the prescription medicine
     */
    public function prescriptionMedicine(): BelongsTo
    {
        return $this->belongsTo(PrescriptionMedicine::class);
    }

    /**
     * Get the inventory item
     */
    public function item(): BelongsTo
    {
        return $this->belongsTo(InventoryItem::class);
    }

    /**
     * Get the pharmacist who dispensed
     */
    public function dispensedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dispensed_by');
    }

    /**
     * Check if medicine is expired
     */
    public function isExpired(): bool
    {
        return $this->expiry_date && $this->expiry_date->isPast();
    }

    /**
     * Check if medicine is expiring soon (within 30 days)
     */
    public function isExpiringsoon(): bool
    {
        if (!$this->expiry_date) {
            return false;
        }
        return $this->expiry_date->diffInDays(now()) <= 30 && $this->expiry_date->isFuture();
    }
}
