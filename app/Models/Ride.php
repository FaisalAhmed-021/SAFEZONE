<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ride extends Model
{
    protected $fillable = [
        'driver_id',
        'from_area_id',
        'to_area_id',
        'departs_at',
        'seats',
        'car_serial',
        'car_details',
        'notes',
        'car_photo',
    ];

    protected function casts(): array
    {
        return [
            'departs_at' => 'datetime',
        ];
    }

    public function driver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'driver_id');
    }

    public function fromArea(): BelongsTo
    {
        return $this->belongsTo(Area::class, 'from_area_id');
    }

    public function toArea(): BelongsTo
    {
        return $this->belongsTo(Area::class, 'to_area_id');
    }

    public function requests(): HasMany
    {
        return $this->hasMany(RideRequest::class);
    }

    public function getCarPhotoUrlAttribute(): ?string
    {
        return $this->car_photo
            ? route('media.show', ['path' => $this->car_photo])
            : null;
    }

    public function seatsLeft(): int
    {
        $accepted = $this->requests()->where('status', 'accepted')->count();

        return max(0, $this->seats - $accepted);
    }
}
