<?php

namespace App\Filament\Resources\LeadStageResource\Pages;

use App\Filament\Resources\LeadStageResource;
use App\Support\OrganizationContext;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManageLeadStages extends ManageRecords
{
    protected static string $resource = LeadStageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->mutateFormDataUsing(function (array $data): array {
                    if ($organizationId = OrganizationContext::currentId()) {
                        $data['organization_id'] = $organizationId;
                    }
                    return $data;
                }),
        ];
    }
}
