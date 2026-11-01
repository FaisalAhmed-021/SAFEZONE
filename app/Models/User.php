<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Collection;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'area_id',
        'phone',
        'blood_group',
        'bio',
        'latitude',
        'longitude',
        'is_donor',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_donor' => 'boolean',
            'is_admin' => 'boolean',
        ];
    }

    public function area(): BelongsTo
    {
        return $this->belongsTo(Area::class);
    }

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    public function groups(): BelongsToMany
    {
        return $this->belongsToMany(Group::class, 'group_user')->withTimestamps();
    }

    /**
     * The friendship row between this user and another user (any direction), or null.
     */
    public function friendshipWith(User $other): ?Friendship
    {
        return Friendship::where(function ($q) use ($other) {
            $q->where('requester_id', $this->id)->where('addressee_id', $other->id);
        })->orWhere(function ($q) use ($other) {
            $q->where('requester_id', $other->id)->where('addressee_id', $this->id);
        })->first();
    }

    public function isFriendWith(User $other): bool
    {
        $friendship = $this->friendshipWith($other);

        return $friendship !== null && $friendship->status === 'accepted';
    }

    /**
     * IDs of all users who are accepted friends of this user.
     */
    public function friendIds(): Collection
    {
        return Friendship::where('status', 'accepted')
            ->where(function ($q) {
                $q->where('requester_id', $this->id)->orWhere('addressee_id', $this->id);
            })
            ->get()
            ->map(fn ($f) => $f->requester_id == $this->id ? $f->addressee_id : $f->requester_id)
            ->values();
    }
}
