<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MonthlyCharge extends Model
{
    protected $fillable = [
        'organization_id',
        'child_id',
        'billing_period_id',
        'group_id',
        'base_amount',
        'adjustments',
        'final_amount',
        'extra_services_amount',
        'description',
        'calc_meta',
        'status',
        'due_date',
        'paid_at',
        'exported_at',
    ];

    protected $casts = [
        'base_amount' => 'decimal:2',
        'adjustments' => 'decimal:2',
        'final_amount' => 'decimal:2',
        'extra_services_amount' => 'decimal:2',
        'due_date' => 'date',
        'paid_at' => 'datetime',
        'exported_at' => 'datetime',
    ];

    /**
     * Total amount (base + extra services)
     */
    public function getTotalAmountAttribute(): float
    {
        return (float) $this->base_amount + (float) $this->extra_services_amount;
    }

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

    public function billingPeriod(): BelongsTo
    {
        return $this->belongsTo(BillingPeriod::class);
    }
}
