<?php

namespace App\Filament\Pages;

use App\Models\AttendanceRecord;
use App\Models\Child;
use App\Models\Group;
use App\Support\OrganizationContext;
use Carbon\Carbon;
use Filament\Pages\Page;
use Filament\Notifications\Notification;

class AttendancePage extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';
    protected static ?string $title = 'Журнал посещений';
    protected static ?string $navigationLabel = 'Посещение';
    protected static ?int $navigationSort = 6;
    protected static string $view = 'filament.pages.attendance-page';

    public $groupId;
    public $weekStart;

    public function mount()
    {
        $organizationId = OrganizationContext::currentId();
        $this->weekStart = Carbon::now()->startOfWeek()->format('Y-m-d');
        $this->groupId = Group::query()
            ->when($organizationId, fn($q) => $q->where('organization_id', $organizationId))
            ->first()
            ?->id;
    }

    public function getGroupsProperty()
    {
        $organizationId = OrganizationContext::currentId();
        return Group::query()
            ->when($organizationId, fn($q) => $q->where('organization_id', $organizationId))
            ->get();
    }

    public function getDaysProperty()
    {
        $start = Carbon::parse($this->weekStart);
        $days = [];
        for ($i = 0; $i < 5; $i++) { // Mon-Fri
            $days[] = $start->copy()->addDays($i);
        }
        return $days;
    }

    public function getChildrenProperty()
    {
        if (!$this->groupId)
            return [];
        $organizationId = OrganizationContext::currentId();
        return Child::query()
            ->when($organizationId, fn($q) => $q->where('organization_id', $organizationId))
            ->whereHas('enrollments', function ($query) {
                $query->where('group_id', $this->groupId)->where('status', 'active');
            })
            ->get();
    }

    public function getAttendanceStatus($childId, $date)
    {
        $record = AttendanceRecord::where('child_id', $childId)
            ->where('group_id', $this->groupId)
            ->whereDate('date', Carbon::parse($date)->format('Y-m-d'))
            ->first();
        return $record ? $record->status : null;
    }

    public function toggleStatus($childId, $dateString, $status)
    {
        $dateFormatted = Carbon::parse($dateString)->format('Y-m-d');
        $organizationId = OrganizationContext::currentId();

        $record = AttendanceRecord::where('child_id', $childId)
            ->where('group_id', $this->groupId)
            ->whereDate('date', $dateFormatted)
            ->first();

        if ($record) {
            $record->update(['status' => $status]);
        } else {
            AttendanceRecord::create([
                'child_id' => $childId,
                'group_id' => $this->groupId,
                'date' => $dateFormatted,
                'status' => $status,
                'organization_id' => $organizationId,
            ]);
        }

        Notification::make()
            ->title('Посещение сохранено')
            ->success()
            ->send();
    }

    public function previousWeek()
    {
        $this->weekStart = Carbon::parse($this->weekStart)->subWeek()->format('Y-m-d');
    }

    public function nextWeek()
    {
        $this->weekStart = Carbon::parse($this->weekStart)->addWeek()->format('Y-m-d');
    }
}
