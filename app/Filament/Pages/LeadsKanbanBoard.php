<?php

namespace App\Filament\Pages;

use App\Filament\Resources\LeadResource;
use App\Models\Child;
use App\Models\Enrollment;
use App\Models\Group;
use App\Models\Lead;
use App\Models\LeadActivity;
use App\Models\LeadStage;
use App\Models\Product;
use Mokhosh\FilamentKanban\Pages\KanbanBoard;
use Illuminate\Support\Collection;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Grid;
use Filament\Actions\CreateAction;
use Filament\Actions\Action;
use Filament\Facades\Filament;
use Filament\Notifications\Notification;
use Livewire\Attributes\On;

class LeadsKanbanBoard extends KanbanBoard
{
    protected static string $model = Lead::class;

    protected static string $recordView = 'filament.kanban.lead-card';

    protected static string $recordStatusAttribute = 'status';

    protected static ?string $navigationIcon = 'heroicon-o-view-columns';
    protected static ?string $title = 'Лиды';
    protected static ?string $navigationLabel = 'Лиды (воронка)';
    protected static ?int $navigationSort = 2;

    // Disable default edit modal
    public bool $disableEditModal = true;

    // Selected lead for detail modal
    public ?Lead $selectedLead = null;
    public $newActivityType = null;
    public $newActivityNote = '';
    public $nextTaskDate = null;

    protected function statuses(): Collection
    {
        $organizationId = Filament::getTenant()?->id;

        $stages = LeadStage::where('is_active', true)
            ->when($organizationId, fn($q) => $q->where('organization_id', $organizationId))
            ->orderBy('sort_order')
            ->get();

        if ($stages->isEmpty()) {
            return collect([
                ['id' => 'new', 'title' => 'Новый лид', 'color' => '#64748b', 'bg_color' => '#f1f5f9'],
                ['id' => 'contact', 'title' => 'Общение', 'color' => '#3b82f6', 'bg_color' => '#dbeafe'],
                ['id' => 'excursion', 'title' => 'Экскурсия', 'color' => '#f59e0b', 'bg_color' => '#fef3c7'],
                ['id' => 'meeting', 'title' => 'Встреча', 'color' => '#f97316', 'bg_color' => '#ffedd5'],
                ['id' => 'contract', 'title' => 'Договор', 'color' => '#22c55e', 'bg_color' => '#dcfce7'],
                ['id' => 'later', 'title' => 'Связаться позже', 'color' => '#64748b', 'bg_color' => '#f1f5f9'],
                ['id' => 'lost', 'title' => 'Отказ', 'color' => '#ef4444', 'bg_color' => '#fee2e2'],
            ]);
        }

        return $stages->map(fn($stage) => [
            'id' => $stage->slug,
            'title' => $stage->name,
            'color' => $stage->color,
            'bg_color' => $stage->bg_color,
        ]);
    }

    public function getStatusCounts(): array
    {
        $counts = [];
        foreach ($this->statuses() as $status) {
            $counts[$status['id']] = Lead::where('status', $status['id'])->count();
        }
        return $counts;
    }

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->model(Lead::class)
                ->form([
                    Hidden::make('organization_id')
                        ->default(fn() => auth()->user()->organization_id ?? 1),

                    Section::make('Контакты родителя')
                        ->schema([
                            TextInput::make('parent_name')
                                ->label('ФИО родителя')
                                ->required(),
                            TextInput::make('phone')
                                ->label('Телефон')
                                ->tel()
                                ->required(),
                            TextInput::make('email')
                                ->label('Email')
                                ->email(),
                        ])->columns(3),

                    Section::make('Информация о ребёнке')
                        ->schema([
                            TextInput::make('child_name')
                                ->label('Имя ребёнка'),
                            DatePicker::make('child_birthdate')
                                ->label('Дата рождения'),
                        ])->columns(2),

                    Section::make('Детали лида')
                        ->schema([
                            Select::make('desired_product_id')
                                ->label('Интересующий продукт')
                                ->options(Product::all()->pluck('name', 'id'))
                                ->searchable()
                                ->placeholder('Выберите продукт'),
                            Select::make('priority')
                                ->label('Приоритет')
                                ->options([
                                    'high' => '🔥 Высокий',
                                    'medium' => '⚡ Средний',
                                    'low' => '💤 Низкий',
                                ])
                                ->default('medium'),
                            TextInput::make('utm_source')
                                ->label('UTM Source')
                                ->placeholder('Откуда пришёл'),
                        ])->columns(3),

                    Hidden::make('status')->default('new'),
                ])
                ->mutateFormDataUsing(function (array $data): array {
                    $data['last_activity_at'] = now();
                    return $data;
                })
                ->after(function ($record) {
                    LeadActivity::create([
                        'lead_id' => $record->id,
                        'type' => 'created',
                        'description' => 'Лид создан',
                    ]);
                })
                ->label('Добавить лида')
                ->icon('heroicon-o-plus'),
        ];
    }

    protected function records(): Collection
    {
        return Lead::query()
            ->with(['desiredProduct', 'activities'])
            ->where('status', '!=', 'won')
            ->latest('updated_at')
            ->get();
    }

    /**
     * Handle status change with product selection for "contact" stage
     */
    public function onStatusChanged(int|string $recordId, string $status, array $fromOrderedIds, array $toOrderedIds): void
    {
        $lead = Lead::find($recordId);

        if (!$lead) {
            return;
        }

        $oldStatus = $lead->status;

        // If moving to "contact" stage and no product selected - ask for product
        if ($status === 'contact' && !$lead->desired_product_id) {
            $this->dispatch('open-modal', id: 'select-product-modal');
            $this->selectedLeadId = $recordId;
            $this->pendingStatus = $status;
            return;
        }

        // Update status
        $lead->update([
            'status' => $status,
            'last_activity_at' => now(),
        ]);

        // Log activity
        $statusNames = [
            'new' => 'Новый лид',
            'contact' => 'Общение',
            'excursion' => 'Экскурсия',
            'meeting' => 'Встреча',
            'contract' => 'Договор',
            'later' => 'Связаться позже',
            'lost' => 'Отказ',
        ];

        $oldStatusName = $statusNames[$oldStatus] ?? $oldStatus;
        $newStatusName = $statusNames[$status] ?? $status;

        LeadActivity::create([
            'lead_id' => $lead->id,
            'type' => 'status_changed',
            'description' => "Статус изменён: {$oldStatusName} → {$newStatusName}",
        ]);
    }

    public $selectedLeadId = null;
    public $pendingStatus = null;
    public $selectedProductId = null;

    /**
     * Save product selection and complete status change
     */
    public function saveProductSelection(): void
    {
        if ($this->selectedLeadId && $this->selectedProductId) {
            $lead = Lead::find($this->selectedLeadId);
            if ($lead) {
                $lead->update([
                    'desired_product_id' => $this->selectedProductId,
                    'status' => $this->pendingStatus ?? 'contact',
                    'last_activity_at' => now(),
                ]);

                $product = Product::find($this->selectedProductId);
                LeadActivity::create([
                    'lead_id' => $lead->id,
                    'type' => 'product_selected',
                    'description' => "Выбран продукт: {$product?->name}",
                ]);

                Notification::make()
                    ->title('Продукт выбран')
                    ->success()
                    ->send();
            }
        }

        $this->dispatch('close-modal', id: 'select-product-modal');
        $this->selectedLeadId = null;
        $this->pendingStatus = null;
        $this->selectedProductId = null;
    }

    /**
     * Open enrollment modal
     */
    #[On('openEnrollmentModal')]
    public function openEnrollmentModal(int $recordId): void
    {
        $this->selectedLeadId = $recordId;
        $this->dispatch('open-modal', id: 'enrollment-modal');
    }

    public $enrollmentData = [
        'group_id' => null,
        'start_date' => null,
        'child_last_name' => '',
        'parent_passport' => '',
        'child_birth_certificate' => '',
        'actual_price' => null,
    ];

    /**
     * Process enrollment
     */
    public function processEnrollment(): void
    {
        $lead = Lead::find($this->selectedLeadId);

        if (!$lead) {
            Notification::make()->title('Лид не найден')->danger()->send();
            return;
        }

        if (!$this->enrollmentData['group_id']) {
            Notification::make()->title('Выберите группу')->warning()->send();
            return;
        }

        $group = Group::find($this->enrollmentData['group_id']);

        // Create child record
        $child = Child::create([
            'organization_id' => $lead->organization_id,
            'first_name' => $lead->child_name ?: 'Ребёнок',
            'last_name' => $this->enrollmentData['child_last_name'] ?? '',
            'birthdate' => $lead->child_birthdate ?? $lead->birth_date,
            'parent_name' => $lead->parent_name,
            'parent_phone' => $lead->phone,
            'parent_email' => $lead->email,
            'status' => 'enrolled',
        ]);

        // Create enrollment
        Enrollment::create([
            'organization_id' => $lead->organization_id,
            'child_id' => $child->id,
            'group_id' => $this->enrollmentData['group_id'],
            'status' => 'active',
            'start_date' => $this->enrollmentData['start_date'] ?? now(),
            'actual_price' => $this->enrollmentData['actual_price'] ?? $group?->monthly_price,
        ]);

        // Update lead
        $lead->update([
            'status' => 'won',
            'child_id' => $child->id,
            'parent_passport' => $this->enrollmentData['parent_passport'] ?? null,
            'child_birth_certificate' => $this->enrollmentData['child_birth_certificate'] ?? null,
            'last_activity_at' => now(),
        ]);

        // Log activity
        LeadActivity::create([
            'lead_id' => $lead->id,
            'type' => 'enrolled',
            'description' => "Зачислен в группу: {$group?->name}",
        ]);

        // Reset
        $this->dispatch('close-modal', id: 'enrollment-modal');
        $this->selectedLeadId = null;
        $this->enrollmentData = [
            'group_id' => null,
            'start_date' => null,
            'child_last_name' => '',
            'parent_passport' => '',
            'child_birth_certificate' => '',
            'actual_price' => null,
        ];

        Notification::make()
            ->title('🎉 Ребёнок зачислен!')
            ->body("Добавлен в группу {$group?->name}")
            ->success()
            ->send();
    }

    public function getProducts(): Collection
    {
        return Product::all();
    }

    public function getGroups(): Collection
    {
        return Group::all();
    }

    protected function getFooterWidgets(): array
    {
        return [];
    }

    /**
     * Handle record click - open custom lead detail modal
     */
    public function recordClicked(int|string $recordId, array $data): void
    {
        $this->selectedLead = Lead::with([
            'desiredProduct',
            'activities' => function ($q) {
                $q->latest()->limit(20);
            }
        ])->find($recordId);

        if ($this->selectedLead) {
            $this->dispatch('open-modal', id: 'lead-detail-modal');
        }
    }

    /**
     * Add a new activity to the lead
     */
    public function addActivity(): void
    {
        if (!$this->selectedLead || !$this->newActivityType) {
            return;
        }

        $typeLabels = [
            'call' => '📞 Звонок',
            'message' => '💬 Сообщение',
            'meeting' => '🤝 Встреча',
            'visit' => '🏠 Экскурсия',
            'note' => '📝 Заметка',
        ];

        LeadActivity::create([
            'lead_id' => $this->selectedLead->id,
            'type' => $this->newActivityType,
            'description' => $this->newActivityNote ?: ($typeLabels[$this->newActivityType] ?? $this->newActivityType),
        ]);

        // Update next task if set
        if ($this->nextTaskDate) {
            $this->selectedLead->update(['next_task_at' => $this->nextTaskDate]);
        }

        $this->selectedLead->update(['last_activity_at' => now()]);

        // Refresh lead
        $this->selectedLead = Lead::with([
            'desiredProduct',
            'activities' => function ($q) {
                $q->latest()->limit(20);
            }
        ])->find($this->selectedLead->id);

        // Reset form
        $this->newActivityType = null;
        $this->newActivityNote = '';
        $this->nextTaskDate = null;

        Notification::make()
            ->title('Активность добавлена')
            ->success()
            ->send();
    }

    /**
     * Close lead detail modal
     */
    public function closeLeadDetail(): void
    {
        $this->selectedLead = null;
        $this->dispatch('close-modal', id: 'lead-detail-modal');
    }

    /**
     * Get activities for selected lead
     */
    public function getLeadActivities(): Collection
    {
        if (!$this->selectedLead) {
            return collect();
        }
        return $this->selectedLead->activities()->latest()->limit(20)->get();
    }
}
