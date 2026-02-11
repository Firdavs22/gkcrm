<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LeadStage extends Model
{
    use HasFactory;

    protected $fillable = [
        'organization_id',
        'slug',
        'name',
        'color',
        'bg_color',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    public function leads(): HasMany
    {
        return $this->hasMany(Lead::class, 'status', 'slug');
    }

    /**
     * Get active stages ordered by sort_order
     */
    public static function getActiveStages(?int $organizationId = null): \Illuminate\Support\Collection
    {
        $query = static::where('is_active', true)
            ->orderBy('sort_order');

        if ($organizationId) {
            $query->where('organization_id', $organizationId);
        }

        return $query->get();
    }
}
