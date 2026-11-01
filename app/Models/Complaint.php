<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Complaint extends Model
{
    public const STATUSES = [
        'pending' => 'Pending',
        'solved' => 'Solved',
        'not_solved' => 'Not solved',
    ];

    public const CATEGORIES = [
        'dashboard' => 'Dashboard post',
        'group' => 'Group',
        'message' => 'Messages / another user',
        'ride' => 'Ride sharing',
        'job' => 'Job board',
        'market' => 'Buy & Sell',
        'blood' => 'Blood donors',
        'emergency' => 'Emergency contacts',
        'other' => 'Something else',
    ];

    protected $fillable = [
        'user_id',
        'category',
        'subject',
        'message',
        'status',
        'admin_remark',
        'handled_at',
    ];

    protected function casts(): array
    {
        return [
            'handled_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
