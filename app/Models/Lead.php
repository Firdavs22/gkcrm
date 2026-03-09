<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lead extends Model
{
    protected $fillable = [
        'organization_id',
        'contact_id',
        'status',
        'priority',
        'parent_name',
        'phone',
        'email',
        'child_name',
        'child_birthdate',
        'birth_date', // Legacy field
        'child_id',
        'desired_product_id',
        'desired_group_id',
        'assignee_user_id',
        'refusal_reason_id',
        'last_activity_at',
        'next_task_at',
        'source',
        'utm_source',
        'utm_medium',
        'utm_campaign',
        'utm_content',
        'utm_term',
        'notes',
        'parent_passport',
        'child_birth_certificate',
    ];

    protected $casts = [
        'last_activity_at' => 'datetime',
        'next_task_at' => 'datetime',
        'child_birthdate' => 'date',
        'birth_date' => 'date',
    ];

    /**
     * Get child age in years
     */
    public function getChildAgeAttribute(): ?string
    {
        $birthdate = $this->child_birthdate ?? $this->birth_date;
        if (!$birthdate) {
            return null;
        }

        $years = Carbon::parse($birthdate)->age;
        $lastDigit = $years % 10;
        $lastTwoDigits = $years % 100;

        if ($lastTwoDigits >= 11 && $lastTwoDigits <= 14) {
            return "{$years} лет";
        }

        return match ($lastDigit) {
            1 => "{$years} год",
            2, 3, 4 => "{$years} года",
            default => "{$years} лет",
        };
    }

    /**
     * Get formatted birthdate
     */
    public function getFormattedBirthdateAttribute(): ?string
    {
        $birthdate = $this->child_birthdate ?? $this->birth_date;
        return $birthdate ? Carbon::parse($birthdate)->format('d.m.Y') : null;
    }

    /**
     * Get last activity
     */
    public function getLastActivityAttribute()
    {
        return $this->activities()->latest()->first();
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    public function contact(): BelongsTo
    {
        return $this->belongsTo(Contact::class);
    }

    public function child(): BelongsTo
    {
        return $this->belongsTo(Child::class);
    }

    public function desiredProduct(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'desired_product_id');
    }

    public function desiredGroup(): BelongsTo
    {
        return $this->belongsTo(Group::class, 'desired_group_id');
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assignee_user_id');
    }

    public function refusalReason(): BelongsTo
    {
        return $this->belongsTo(RefusalReason::class);
    }

    public function activities(): HasMany
    {
        return $this->hasMany(LeadActivity::class);
    }
}
