<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmergencyContact extends Model
{
    public const SERVICES = [
        'police' => 'Police',
        'ambulance' => 'Ambulance',
        'fire' => 'Fire Service',
    ];

    protected $fillable = ['area_id', 'service', 'name', 'phone', 'address', 'notes'];

    public function area(): BelongsTo
    {
        return $this->belongsTo(Area::class);
    }
}
