<x-filament-panels::page>
    @include('filament.partials.kindergarten-theme')

    @include('filament.leads.partials.lead-summary-and-timeline', [
        'lead' => $this->record,
        'timelineKeyPrefix' => 'lead-view',
    ])
</x-filament-panels::page>
