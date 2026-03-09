<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Child extends Model
{
    protected $fillable = [
        'organization_id',
        'contact_id',
        'first_name',
        'last_name',
        'birthdate',  // Fixed: was birth_date
        'gender',
        'parent_name',
        'parent_phone',
        'parent_email',
        'address',
        'emergency_contact_name',
        'emergency_contact_phone',
        'notes',
        'documents',
        'status',
    ];

    protected $casts = [
        'birthdate' => 'date',
        'documents' => 'array',
    ];

    /**
     * Get full name
     */
    public function getFullNameAttribute(): string
    {
        return trim("{$this->first_name} {$this->last_name}");
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    public function contact(): BelongsTo
    {
        return $this->belongsTo(Contact::class);
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    public function extraServices(): HasMany
    {
        return $this->hasMany(ChildExtraService::class);
    }

    public function leads(): HasMany
    {
        return $this->hasMany(Lead::class);
    }

    /**
     * Get total monthly extra services cost
     */
    public function getExtraServicesTotalAttribute(): float
    {
        return $this->extraServices()
            ->where('status', 'active')
            ->sum('price') ?? 0;
    }
}
