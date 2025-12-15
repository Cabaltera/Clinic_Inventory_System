<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Prescription extends Model
{
    use HasFactory;

    protected $table = 'prescriptions';

    protected $fillable = [
        'prescription_number',
        'patient_name',
        'patient_id',
        'issued_by',
        'prescription_date',
        'status',
        'notes',
    ];

    protected $casts = [
        'prescription_date' => 'date',
    ];

    /**
     * Get the doctor who issued the prescription
     */
    public function issuedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'issued_by');
    }

    /**
     * Get the prescription items/medicines
     */
    public function medicines(): HasMany
    {
        return $this->hasMany(PrescriptionMedicine::class, 'prescription_id');
    }

    /**
     * Get the dispensing records for this prescription
     */
    public function dispensingRecords(): HasMany
    {
        return $this->hasMany(DispensingRecord::class, 'prescription_id');
    }
}
