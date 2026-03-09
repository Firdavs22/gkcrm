<?php

namespace App\Filament\Pages;

use App\Models\AttendanceRecord;
use App\Models\BillingPeriod;
use App\Models\Child;
use App\Models\Enrollment;
use App\Models\Group;
use App\Models\MonthlyCharge;
use App\Models\Product;
use Filament\Pages\Page;
use Filament\Notifications\Notification;
use Illuminate\Support\Collection;

class FinancialOverviewPage extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-banknotes';
    protected static ?string $title = 'Финансы';
    protected static ?string $navigationLabel = 'Финансы';
    protected static ?int $navigationSort = 4;
    protected static string $view = 'filament.pages.financial-overview-page';

    public $showGenerateModal = false;
    public $billingMonth = '';
    public $dueDate = '';

    // Filters
    public $filterGroup = '';
    public $filterPaymentStatus = '';

    // Child detail modal
    public $showChildDetail = false;
    public $selectedChildId = null;
    public $childDetailData = null;

    public function mount()
    {
        $this->billingMonth = now()->format('Y-m');
        $this->dueDate = now()->endOfMonth()->format('Y-m-d');
    }

    // ── Stats ──────────────────────────────────────────────

    public function getTotalRevenueProperty(): float
    {
        return MonthlyCharge::where('status', 'paid')
            ->sum(\DB::raw('base_amount + extra_services_amount'));
    }

    public function getOutstandingProperty(): float
    {
        return MonthlyCharge::where('status', 'pending')
            ->sum(\DB::raw('base_amount + extra_services_amount'));
    }

    public function getPaidCountProperty(): int
    {
        return MonthlyCharge::where('status', 'paid')->count();
    }

    public function getOverdueCountProperty(): int
    {
        return MonthlyCharge::where('status', 'overdue')->count();
    }

    public function getExpectedRevenueProperty(): float
    {
        $enrollments = Enrollment::with(['child.extraServices' => fn($q) => $q->where('status', 'active'), 'group'])
            ->where('status', 'active')->get();

        $total = 0;
        foreach ($enrollments as $e) {
            $base = floatval($e->getRawOriginal('actual_price') ?: ($e->group?->getRawOriginal('monthly_price') ?: 0));
            $extra = $e->child?->extraServices->sum(fn($s) => floatval($s->getRawOriginal('price') ?: 0)) ?? 0;
            $total += $base + $extra;
        }
        return $total;
    }

    public function getActiveChildrenCountProperty(): int
    {
        return Enrollment::where('status', 'active')->count();
    }

    // ── Filter options ─────────────────────────────────────

    public function getGroupOptionsProperty(): Collection
    {
        return Group::orderBy('name')->pluck('name', 'id');
    }

    // ── Filtered enrollments with payment status ───────────

    public function getFilteredEnrollmentsProperty(): Collection
    {
        $currentMonth = now()->format('Y-m');

        $query = Enrollment::with([
            'child.extraServices' => fn($q) => $q->where('status', 'active'),
            'child.extraServices.product',
            'group',
        ])->where('status', 'active');

        if ($this->filterGroup) {
            $query->where('group_id', $this->filterGroup);
        }

        return $query->get()->map(function ($enrollment) use ($currentMonth) {
            $child = $enrollment->child;
            $base = $enrollment->actual_price ?? $enrollment->group?->monthly_price ?? 0;
            $extra = $child?->extraServices->sum('price') ?? 0;

            $billingPeriod = BillingPeriod::where('month', $currentMonth)->first();
            $charge = null;
            if ($billingPeriod && $child) {
                $charge = MonthlyCharge::where('child_id', $child->id)
                    ->where('billing_period_id', $billingPeriod->id)
                    ->first();
            }

            $paymentStatus = 'no_invoice';
            if ($charge) {
                $paymentStatus = $charge->status;
            }

            // Get current month attendance summary
            $monthStart = now()->startOfMonth()->toDateString();
            $monthEnd = now()->endOfMonth()->toDateString();
            $attendance = AttendanceRecord::where('child_id', $child?->id)
                ->whereBetween('date', [$monthStart, $monthEnd])
                ->selectRaw("status, COUNT(*) as cnt")
                ->groupBy('status')
                ->pluck('cnt', 'status')
                ->toArray();

            return (object) [
                'child_id' => $child?->id,
                'child_name' => trim(($child?->first_name ?? '') . ' ' . ($child?->last_name ?? '')),
                'parent_name' => $child?->parent_name ?? '—',
                'parent_phone' => $child?->parent_phone ?? '',
                'group_name' => $enrollment->group?->name ?? '—',
                'base_price' => $base,
                'extra_price' => $extra,
                'total' => $base + $extra,
                'extra_services' => $child?->extraServices ?? collect(),
                'payment_status' => $paymentStatus,
                'charge_id' => $charge?->id,
                'present_days' => $attendance['present'] ?? 0,
                'absent_days' => $attendance['absent'] ?? 0,
                'sick_days' => $attendance['sick'] ?? 0,
                'vacation_days' => $attendance['vacation'] ?? 0,
            ];
        })->when($this->filterPaymentStatus, function ($collection) {
            return $collection->filter(fn($item) => $item->payment_status === $this->filterPaymentStatus);
        })->values();
    }

    // ── Child Detail Modal ─────────────────────────────────

    public function openChildDetail(int $childId)
    {
        $child = Child::with(['extraServices' => fn($q) => $q->where('status', 'active'), 'extraServices.product'])->find($childId);
        if (!$child)
            return;

        $enrollment = Enrollment::with('group')->where('child_id', $childId)->where('status', 'active')->first();
        if (!$enrollment)
            return;

        $monthStart = now()->startOfMonth()->toDateString();
        $monthEnd = now()->endOfMonth()->toDateString();

        // Detailed attendance records
        $records = AttendanceRecord::where('child_id', $childId)
            ->whereBetween('date', [$monthStart, $monthEnd])
            ->orderBy('date')
            ->get();

        $attendanceSummary = $records->groupBy('status')->map->count()->toArray();
        $totalDays = $records->count();

        $basePrice = $enrollment->actual_price ?? $enrollment->group?->monthly_price ?? 0;
        $extraTotal = $child->extraServices->sum('price') ?? 0;

        // Build invoice lines
        $invoiceLines = [];
        $invoiceLines[] = [
            'name' => 'Базовая стоимость (' . ($enrollment->group?->name ?? '—') . ')',
            'amount' => $basePrice,
        ];
        foreach ($child->extraServices as $svc) {
            $invoiceLines[] = [
                'name' => $svc->product?->name ?? 'Доп. услуга',
                'amount' => $svc->price,
            ];
        }

        // Check invoice status
        $currentMonth = now()->format('Y-m');
        $billingPeriod = BillingPeriod::where('month', $currentMonth)->first();
        $charge = null;
        if ($billingPeriod) {
            $charge = MonthlyCharge::where('child_id', $childId)->where('billing_period_id', $billingPeriod->id)->first();
        }

        $this->childDetailData = [
            'child_name' => trim($child->first_name . ' ' . ($child->last_name ?? '')),
            'parent_name' => $child->parent_name ?? '—',
            'parent_phone' => $child->parent_phone ?? '',
            'group_name' => $enrollment->group?->name ?? '—',
            'base_price' => $basePrice,
            'extra_total' => $extraTotal,
            'grand_total' => $basePrice + $extraTotal,
            'invoice_lines' => $invoiceLines,
            'attendance' => [
                'present' => $attendanceSummary['present'] ?? 0,
                'absent' => $attendanceSummary['absent'] ?? 0,
                'sick' => $attendanceSummary['sick'] ?? 0,
                'vacation' => $attendanceSummary['vacation'] ?? 0,
                'total' => $totalDays,
            ],
            'attendance_records' => $records->map(fn($r) => [
                'date' => $r->date->format('d.m'),
                'status' => $r->status,
                'comment' => $r->comment,
            ])->toArray(),
            'extra_services' => $child->extraServices->map(fn($s) => [
                'name' => $s->product?->name ?? 'Услуга',
                'price' => $s->price,
                'status' => $s->status,
            ])->toArray(),
            'payment_status' => $charge?->status ?? 'no_invoice',
            'charge_id' => $charge?->id,
        ];

        $this->selectedChildId = $childId;
        $this->showChildDetail = true;
    }

    public function closeChildDetail()
    {
        $this->showChildDetail = false;
        $this->selectedChildId = null;
        $this->childDetailData = null;
    }

    // ── Chart data ─────────────────────────────────────────

    public function getMonthlyChartDataProperty(): array
    {
        $data = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $monthKey = $month->format('Y-m');
            $monthLabel = $month->translatedFormat('M');

            $paid = MonthlyCharge::where('status', 'paid')
                ->whereHas('billingPeriod', fn($q) => $q->where('month', $monthKey))
                ->sum(\DB::raw('base_amount + extra_services_amount'));

            $pending = MonthlyCharge::whereIn('status', ['pending', 'overdue'])
                ->whereHas('billingPeriod', fn($q) => $q->where('month', $monthKey))
                ->sum(\DB::raw('base_amount + extra_services_amount'));

            $data[] = [
                'label' => $monthLabel,
                'paid' => (float) $paid,
                'pending' => (float) $pending,
            ];
        }
        return $data;
    }

    // ── Recent transactions ────────────────────────────────

    public function getRecentTransactionsProperty(): Collection
    {
        return MonthlyCharge::with(['child'])->latest()->limit(10)->get();
    }

    // ── Actions ────────────────────────────────────────────

    public function generateCharges()
    {
        $billingPeriod = BillingPeriod::firstOrCreate(
            ['month' => $this->billingMonth, 'organization_id' => auth()->user()->organization_id ?? 1],
            ['status' => 'draft']
        );

        $count = 0;
        $enrollments = Enrollment::with([
            'child.extraServices' => fn($q) => $q->where('status', 'active'),
            'child.extraServices.product',
            'group',
        ])->where('status', 'active')->get();

        foreach ($enrollments as $enrollment) {
            $child = $enrollment->child;
            if (!$child)
                continue;

            if (
                MonthlyCharge::where('child_id', $child->id)
                    ->where('billing_period_id', $billingPeriod->id)->exists()
            )
                continue;

            $basePrice = $enrollment->actual_price ?? $enrollment->group?->monthly_price ?? 0;
            $extraTotal = $child->extraServices->sum('price');

            $descriptions = [];
            if ($enrollment->group) {
                $descriptions[] = "Группа: {$enrollment->group->name} — {$basePrice}₽";
            }
            foreach ($child->extraServices as $svc) {
                $descriptions[] = ($svc->product?->name ?? 'Услуга') . " — {$svc->price}₽";
            }

            MonthlyCharge::create([
                'organization_id' => $enrollment->organization_id,
                'child_id' => $child->id,
                'group_id' => $enrollment->group_id,
                'billing_period_id' => $billingPeriod->id,
                'base_amount' => $basePrice,
                'final_amount' => $basePrice + $extraTotal,
                'extra_services_amount' => $extraTotal,
                'description' => implode("\n", $descriptions),
                'status' => 'pending',
                'due_date' => $this->dueDate,
            ]);
            $count++;
        }

        $this->showGenerateModal = false;

        Notification::make()
            ->title("📋 Сформировано счетов: {$count}")
            ->body("Период: {$this->billingMonth}")
            ->success()
            ->send();
    }

    public function markPaid(int $chargeId)
    {
        $charge = MonthlyCharge::find($chargeId);
        if ($charge) {
            $charge->update(['status' => 'paid', 'paid_at' => now()]);
            Notification::make()->title('✅ Оплачено')->success()->send();
        }
    }
}
