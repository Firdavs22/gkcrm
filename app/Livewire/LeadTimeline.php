<?php

namespace App\Livewire;

use App\Models\Lead;
use App\Models\LeadActivity;
use Livewire\Component;
use Filament\Facades\Filament;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Log;
use Throwable;

class LeadTimeline extends Component
{
    public int $leadId;
    public $activeTab = 'all'; // all, notes, emails, calls
    public $newNote = '';

    public function mount(Lead|int $lead): void
    {
        $this->leadId = $lead instanceof Lead ? $lead->id : (int) $lead;
    }

    public function getLeadProperty(): Lead
    {
        return Lead::findOrFail($this->leadId);
    }

    public function addNote(): void
    {
        $validated = $this->validate([
            'newNote' => 'required|string|min:3',
        ]);

        try {
            LeadActivity::create([
                'lead_id' => $this->leadId,
                'user_id' => Filament::auth()->id() ?? auth()->id(),
                'type' => 'note',
                'description' => $validated['newNote'],
                'payload' => ['content' => $validated['newNote']],
            ]);

            $this->newNote = '';
            $this->activeTab = 'all';

            Notification::make()
                ->title('Заметка добавлена')
                ->success()
                ->send();
        } catch (Throwable $e) {
            Log::error('LeadTimeline addNote failed', [
                'lead_id' => $this->leadId,
                'error' => $e->getMessage(),
            ]);

            Notification::make()
                ->title('Не удалось сохранить заметку')
                ->danger()
                ->send();
        }
    }

    public function setTab(string $tab): void
    {
        if (!in_array($tab, ['all', 'notes', 'emails', 'calls'], true)) {
            return;
        }

        $this->activeTab = $tab;
    }

    public function render()
    {
        $activities = LeadActivity::query()
            ->where('lead_id', $this->leadId)
            ->with('user')
            ->latest()
            ->when($this->activeTab !== 'all', function ($q) {
                if ($this->activeTab === 'notes') {
                    return $q->where('type', 'note');
                }

                if ($this->activeTab === 'emails') {
                    return $q->whereIn('type', ['message', 'email']);
                }

                if ($this->activeTab === 'calls') {
                    return $q->whereIn('type', ['call', 'phone_call', 'incoming_call', 'outgoing_call']);
                }
            })
            ->get();

        return view('livewire.lead-timeline', [
            'activities' => $activities,
        ]);
    }
}
