<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Contact extends Model
{
    protected $fillable = [
        'organization_id',
        'first_name',
        'last_name',
        'phone',
        'additional_phone',
        'email',
        'address',
        'metadata',
    ];

    protected $casts = [
        'metadata' => 'array',
    ];

    /**
     * Full name accessor
     */
    public function getFullNameAttribute(): string
    {
        return trim($this->first_name . ' ' . ($this->last_name ?? ''));
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    public function leads(): HasMany
    {
        return $this->hasMany(Lead::class);
    }

    public function children(): HasMany
    {
        return $this->hasMany(Child::class);
    }

    /**
     * Find or create contact by phone number within an organization.
     */
    public static function findOrCreateByPhone(int $organizationId, string $phone, array $attributes = []): self
    {
        $normalized = preg_replace('/[^\d+]/', '', $phone);

        $contact = static::where('organization_id', $organizationId)
            ->where(function ($q) use ($normalized) {
                $q->where('phone', $normalized)
                    ->orWhere('phone', 'LIKE', '%' . substr(preg_replace('/\D/', '', $normalized), -10));
            })
            ->first();

        if ($contact) {
            // Update any new attributes
            $contact->update(array_filter($attributes));
            return $contact;
        }

        return static::create(array_merge([
            'organization_id' => $organizationId,
            'phone' => $normalized,
        ], $attributes));
    }
}
