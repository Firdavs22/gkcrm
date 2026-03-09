<?php

namespace App\Support;

use Filament\Facades\Filament;

class OrganizationContext
{
    public static function currentId(): ?int
    {
        $tenant = Filament::getTenant();
        if ($tenant?->id) {
            return $tenant->id;
        }

        $user = auth()->user();
        return $user?->organization_id;
    }
}
