<?php

namespace App\Filament\Widgets;

use App\Models\Lead;
use App\Models\Child;
use App\Models\MonthlyCharge;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Leads', Lead::count())
                ->description('All time leads')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('success'),
            Stat::make('Active Children', Child::where('status', 'active')->count())
                ->description('Currently enrolled')
                ->color('primary'),
            Stat::make('Pending Charges', MonthlyCharge::where('status', 'pending')->count())
                ->description('Unpaid invoices')
                ->color('danger'),
        ];
    }
}
