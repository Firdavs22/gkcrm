<?php

namespace App\Models\Finance;

use App\Models\Child;
use App\Models\Group;
use App\Models\Organization;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MonthlyCharge extends Model
{
    protected $fillable = [
        'organization_id',
        'billing_period_id',
        'child_id',
        'group_id',
        'base_amount',
        'adjustments',
        'final_amount',
        'calc_meta',
        'exported_at',
    ];

    protected $casts = [
        'base_amount' => 'decimal:2',
        'adjustments' => 'decimal:2',
        'final_amount' => 'decimal:2',
        'calc_meta' => 'array',
        'exported_at' => 'datetime',
    ];

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    public function billingPeriod(): BelongsTo
    {
        return $this->belongsTo(BillingPeriod::class);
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
