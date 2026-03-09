<?php

namespace App\Filament\Pages;

use App\Models\AttendanceRecord;
use App\Models\Child;
use App\Models\Enrollment;
use App\Models\Group;
use App\Models\Lead;
use App\Models\LeadActivity;
use App\Models\MonthlyCharge;
use App\Models\LeadStage;
use Filament\Facades\Filament;
use Carbon\Carbon;
use Filament\Pages\Page;
use Illuminate\Contracts\Support\Htmlable;

class CustomDashboard extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-home';
    protected static ?string $title = 'Инфопанель';
    protected static ?string $navigationLabel = 'Инфопанель';
    protected static ?int $navigationSort = -2;
    protected static ?string $slug = 'dashboard';
    protected static string $view = 'filament.pages.custom-dashboard';

    public function getHeading(): string | Htmlable
    {
        // Hide default Filament page heading to avoid duplicate title on dashboard.
        return '';
    }

    // ── Stats ─────────────────────────────────────────────

    public function getActiveChildrenCountProperty(): int
    {
        return Enrollment::where('status', 'active')->distinct('child_id')->count('child_id');
    }

    public function getNewLeadsCountProperty(): int
    {
        return Lead::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();
    }

    public function getLeadsGrowthProperty(): float
    {
        $thisMonth = Lead::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)->count();
        $lastMonth = Lead::whereMonth('created_at', now()->subMonth()->month)
            ->whereYear('created_at', now()->subMonth()->year)->count();
        if ($lastMonth === 0)
            return $thisMonth > 0 ? 100 : 0;
        return round(($thisMonth - $lastMonth) / $lastMonth * 100);
    }

    public function getTotalGroupSpotsProperty(): int
    {
        return Group::sum('capacity') ?: 1;
    }

    public function getOccupancyRateProperty(): int
    {
        $totalSpots = $this->totalGroupSpots;
        $enrolled = Enrollment::where('status', 'active')->count();
        return $totalSpots > 0 ? min(100, round($enrolled / $totalSpots * 100)) : 0;
    }

    public function getAvailableSpotsProperty(): int
    {
        return max(0, $this->totalGroupSpots - Enrollment::where('status', 'active')->count());
    }

    // ── Revenue ───────────────────────────────────────────

    public function getMonthlyRevenueProperty(): array
    {
        $data = [];
        for ($i = 7; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $revenue = MonthlyCharge::where('status', 'paid')
                ->whereMonth('created_at', $month->month)
                ->whereYear('created_at', $month->year)
                ->sum(\DB::raw('base_amount + extra_services_amount'));
            $data[] = [
                'month' => $month->translatedFormat('M'),
                'revenue' => floatval($revenue),
            ];
        }
        return $data;
    }

    public function getTotalRevenueYtdProperty(): float
    {
        return MonthlyCharge::where('status', 'paid')
            ->whereYear('created_at', now()->year)
            ->sum(\DB::raw('base_amount + extra_services_amount'));
    }

    // ── Attendance Today ──────────────────────────────────

    public function getTodayAttendanceProperty(): array
    {
        $today = now()->format('Y-m-d');
        $total = Enrollment::where('status', 'active')->count();

        // Use whereBetween to efficiently query by date range and avoid lint warnings
        $range = ["$today 00:00:00", "$today 23:59:59"];

        $present = AttendanceRecord::whereBetween('date', $range)
            ->where('status', 'present')->count();

        $absent = AttendanceRecord::whereBetween('date', $range)
            ->where('status', 'absent')->count();

        $notMarked = $total - $present - $absent;

        return [
            'total' => $total,
            'present' => $present,
            'absent' => $absent,
            'not_marked' => max(0, $notMarked),
            'rate' => $total > 0 ? round($present / $total * 100) : 0,
        ];
    }

    // ── Groups Overview ───────────────────────────────────

    public function getGroupsOverviewProperty(): \Illuminate\Support\Collection
    {
        return Group::withCount([
            'enrollments' => function ($query) {
                $query->where('status', 'active');
            }
        ])->get()->map(function ($group) {
            $capacity = $group->capacity ?: 1;
            return [
                'name' => $group->name,
                'enrolled' => $group->enrollments_count,
                'capacity' => $group->capacity,
                'percentage' => min(100, round($group->enrollments_count / $capacity * 100)),
            ];
        });
    }

    public function getStatusesProperty(): \Illuminate\Support\Collection
    {
        $organizationId = Filament::getTenant()?->id;
        $stages = LeadStage::where('is_active', true)
            ->when($organizationId, fn($q) => $q->where('organization_id', $organizationId))
            ->orderBy('sort_order')
            ->get();

        if ($stages->isEmpty()) {
            return collect([
                'new' => ['label' => 'Новый', 'color' => '#64748b'],
                'contact' => ['label' => 'Общение', 'color' => '#3b82f6'],
                'excursion' => ['label' => 'Экскурсия', 'color' => '#f59e0b'],
                'meeting' => ['label' => 'Встреча', 'color' => '#f97316'],
                'contract' => ['label' => 'Договор', 'color' => '#22c55e'],
                'later' => ['label' => 'Позже', 'color' => '#64748b'],
                'lost' => ['label' => 'Отказ', 'color' => '#ef4444'],
            ]);
        }

        return $stages->mapWithKeys(fn($stage) => [
            $stage->slug => [
                'label' => $stage->name,
                'color' => $stage->color,
            ]
        ]);
    }

    public function getRecentActivitiesProperty(): \Illuminate\Support\Collection
    {
        return LeadActivity::with('lead')
            ->latest()
            ->take(10)
            ->get();
    }
}
