<?php

namespace App\Filament\Pages;

use App\Models\Lead;
use App\Support\OrganizationContext;
use Filament\Pages\Page;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;

class TrafficPage extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-presentation-chart-line';
    protected static ?string $title = 'Трафик';
    protected static ?string $navigationLabel = 'Трафик';
    protected static ?int $navigationSort = 3;
    protected static string $view = 'filament.pages.traffic-page';

    public $period = 'all';

    /**
     * Get lead sources grouped by utm_source (with "Неизвестно" fallback)
     */
    public function getSourcesProperty(): Collection
    {
        $organizationId = OrganizationContext::currentId();
        return Lead::query()
            ->select(
                DB::raw("COALESCE(NULLIF(utm_source, ''), 'Неизвестно') as source_name"),
                DB::raw('count(*) as lead_count'),
                DB::raw("sum(case when status = 'won' then 1 else 0 end) as won_count")
            )
            ->when($organizationId, fn($q) => $q->where('organization_id', $organizationId))
            ->when($this->period === 'month', fn($q) => $q->where('created_at', '>=', now()->startOfMonth()))
            ->when($this->period === 'week', fn($q) => $q->where('created_at', '>=', now()->startOfWeek()))
            ->groupBy('source_name')
            ->orderByDesc('lead_count')
            ->get();
    }

    /**
     * Get campaigns with full UTM data
     */
    public function getCampaignsProperty(): Collection
    {
        $organizationId = OrganizationContext::currentId();
        return Lead::query()
            ->select(
                DB::raw("COALESCE(NULLIF(utm_source, ''), 'Неизвестно') as source"),
                DB::raw("COALESCE(NULLIF(utm_campaign, ''), '—') as campaign"),
                DB::raw("COALESCE(NULLIF(utm_medium, ''), '—') as medium"),
                DB::raw('count(*) as lead_count'),
                DB::raw("sum(case when status = 'won' then 1 else 0 end) as won_count"),
                DB::raw("sum(case when status = 'lost' then 1 else 0 end) as lost_count")
            )
            ->when($organizationId, fn($q) => $q->where('organization_id', $organizationId))
            ->when($this->period === 'month', fn($q) => $q->where('created_at', '>=', now()->startOfMonth()))
            ->when($this->period === 'week', fn($q) => $q->where('created_at', '>=', now()->startOfWeek()))
            ->groupBy('source', 'campaign', 'medium')
            ->orderByDesc('lead_count')
            ->get();
    }

    /**
     * Total lead count
     */
    public function getTotalLeadsProperty(): int
    {
        $organizationId = OrganizationContext::currentId();
        return Lead::query()
            ->when($organizationId, fn($q) => $q->where('organization_id', $organizationId))
            ->when($this->period === 'month', fn($q) => $q->where('created_at', '>=', now()->startOfMonth()))
            ->when($this->period === 'week', fn($q) => $q->where('created_at', '>=', now()->startOfWeek()))
            ->count();
    }
}
