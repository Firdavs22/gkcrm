<?php

namespace App\Filament\Pages;

use App\Models\Lead;
use Filament\Pages\Page;
use Illuminate\Support\Facades\DB;

class TrafficPage extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-presentation-chart-line';
    protected static ?string $title = 'Трафик';
    protected static ?string $navigationLabel = 'Трафик';
    protected static ?int $navigationSort = 3;
    protected static string $view = 'filament.pages.traffic-page';

    public function getCampaignsProperty()
    {
        return Lead::query()
            ->select('utm_campaign', DB::raw('count(*) as lead_count'))
            ->whereNotNull('utm_campaign')
            ->groupBy('utm_campaign')
            ->get();
    }
}
