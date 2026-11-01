<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JobListing extends Model
{
    public const TYPES = ['Full-time', 'Part-time', 'Contract', 'Internship', 'Gig'];

    protected $fillable = [
        'user_id',
        'area_id',
        'title',
        'company',
        'job_type',
        'salary',
        'description',
        'contact',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function area(): BelongsTo
    {
        return $this->belongsTo(Area::class);
    }
}
