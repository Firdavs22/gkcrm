<?php

namespace App\Filament\Resources\MonthlyChargeResource\Pages;

use App\Filament\Resources\MonthlyChargeResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListMonthlyCharges extends ListRecords
{
    protected static string $resource = MonthlyChargeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
