<?php

namespace App\Filament\Resources\LeadResource\Pages;

use App\Filament\Resources\LeadResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewLead extends ViewRecord
{
    protected static string $resource = LeadResource::class;

    protected static string $view = 'filament.resources.leads.pages.view-lead';

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make()->label('Редактировать'),
            Actions\Action::make('call')
                ->label('Позвонить')
                ->icon('heroicon-m-phone')
                ->url(fn() => filled($this->record->phone) ? 'tel:' . preg_replace('/\s+/', '', $this->record->phone) : null)
                ->openUrlInNewTab()
                ->visible(fn() => filled($this->record->phone))
                ->color('gray')
                ->outlined(),
            Actions\Action::make('email')
                ->label('Написать email')
                ->icon('heroicon-m-envelope')
                ->url(fn() => filled($this->record->email) ? "mailto:{$this->record->email}" : null)
                ->openUrlInNewTab()
                ->visible(fn() => filled($this->record->email))
                ->color('gray')
                ->outlined(),
        ];
    }
}
