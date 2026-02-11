<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Enrollment extends Model
{
    protected $fillable = [
        'organization_id',
        'child_id',
        'group_id',
        'start_date',
        'end_date',
        'status',
        'actual_price',  // Added for individual child pricing
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'actual_price' => 'decimal:2',
    ];

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    public function child(): BelongsTo
    {
        return $this->belongsTo(Child::class);
    }

    public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class);
    }
}
