<?php

namespace App\Filament\Pages;

use App\Models\AttendanceRecord;
use App\Models\Child;
use App\Models\Group;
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
        $this->weekStart = Carbon::now()->startOfWeek()->format('Y-m-d');
        $this->groupId = Group::first()->id ?? null;
    }

    public function getGroupsProperty()
    {
        return Group::all();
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
        return Child::whereHas('enrollments', function ($query) {
            $query->where('group_id', $this->groupId)->where('status', 'active');
        })->get();
    }

    public function getAttendanceStatus($childId, $date)
    {
        $record = AttendanceRecord::where('child_id', $childId)
            ->where('date', $date)
            ->first();
        return $record ? $record->status : null;
    }

    public function toggleStatus($childId, $dateString, $status)
    {
        $date = Carbon::parse($dateString);

        AttendanceRecord::updateOrCreate(
            [
                'child_id' => $childId,
                'date' => $date->format('Y-m-d'),
                'organization_id' => 1, // Default for now
            ],
            [
                'status' => $status,
                'group_id' => $this->groupId,
            ]
        );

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
