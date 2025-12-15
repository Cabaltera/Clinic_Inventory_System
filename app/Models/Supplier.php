<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Supplier extends Model
{
    use HasFactory;

    protected $table = 'suppliers';

    protected $fillable = [
        'name',
        'code',
        'contact_person',
        'email',
        'phone',
        'address',
        'city',
        'country',
        'average_lead_time',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'average_lead_time' => 'decimal:2',
    ];

    /**
     * Get the reorder settings for this supplier
     */
    public function reorderSettings(): HasMany
    {
        return $this->hasMany(ReorderSetting::class, 'supplier_id');
    }
}
