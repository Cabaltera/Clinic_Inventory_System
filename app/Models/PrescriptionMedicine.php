<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PrescriptionMedicine extends Model
{
    use HasFactory;

    protected $table = 'prescription_medicines';

    protected $fillable = [
        'prescription_id',
        'item_id',
        'medicine_name',
        'quantity_prescribed',
        'unit_of_measure',
        'dosage',
        'frequency',
        'duration',
        'notes',
    ];

    /**
     * Get the prescription
     */
    public function prescription(): BelongsTo
    {
        return $this->belongsTo(Prescription::class);
    }

    /**
     * Get the inventory item (if available in system)
     */
    public function item(): BelongsTo
    {
        return $this->belongsTo(InventoryItem::class, 'item_id');
    }
}
