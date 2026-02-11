<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Integration extends Model
{
    protected $fillable = [
        'organization_id',
        'type',
        'status',
        'config',
        'last_checked_at',
        'last_error',
    ];

    protected $casts = [
        'config' => 'array',
        'last_checked_at' => 'datetime',
    ];

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }
}
