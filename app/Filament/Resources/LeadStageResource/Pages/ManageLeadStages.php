<?php

namespace App\Filament\Resources\LeadStageResource\Pages;

use App\Filament\Resources\LeadStageResource;
use App\Models\Organization;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;
use Filament\Facades\Filament;

class ManageLeadStages extends ManageRecords
{
    protected static string $resource = LeadStageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->mutateFormDataUsing(function (array $data): array {
                    // Set organization_id if tenant exists, otherwise use first organization
                    $data['organization_id'] = Filament::getTenant()?->id
                        ?? Organization::first()?->id
                        ?? 1;
                    return $data;
                }),
        ];
    }
}
