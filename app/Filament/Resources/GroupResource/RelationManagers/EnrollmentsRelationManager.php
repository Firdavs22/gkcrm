<?php

namespace App\Filament\Resources\GroupResource\RelationManagers;

use App\Models\Child;
use App\Models\Lead;
use App\Models\LeadActivity;
use Filament\Forms;
use Filament\Forms\Get;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Notifications\Notification;
use Illuminate\Support\Collection;
use Illuminate\Support\HtmlString;

class EnrollmentsRelationManager extends RelationManager
{
    protected static string $relationship = 'enrollments';

    protected static ?string $title = 'Ученики (Состав группы)';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('child_id')
                    ->label('Ребенок')
                    ->relationship('child', 'first_name')
                    ->searchable()
                    ->preload()
                    ->required(),
                Forms\Components\TextInput::make('actual_price')
                    ->label('Стоимость для ученика')
                    ->numeric()
                    ->prefix('₽')
                    ->helperText('Если отличается от стандартной цены группы')
                    ->default(function ($livewire) {
                        return $livewire->ownerRecord->monthly_price ?? null;
                    }),
                Forms\Components\DatePicker::make('start_date')
                    ->label('Дата начала')
                    ->required(),
                Forms\Components\DatePicker::make('end_date')
                    ->label('Дата окончания (выбытие)'),
                Forms\Components\Select::make('status')
                    ->label('Статус')
                    ->options([
                        'active' => 'Активный',
                        'paused' => 'Пауза',
                        'completed' => 'Завершил',
                        'dropped' => 'Выбыл',
                    ])
                    ->required(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('child.id')
            ->columns([
                Tables\Columns\TextColumn::make('child.first_name')
                    ->label('Имя')
                    ->searchable(),
                Tables\Columns\TextColumn::make('child.last_name')
                    ->label('Фамилия')
                    ->searchable(),
                Tables\Columns\TextColumn::make('actual_price')
                    ->label('Стоимость')
                    ->money('rub')
                    ->sortable(),
                Tables\Columns\TextColumn::make('child.parent_name')
                    ->label('Родитель')
                    ->searchable(),
                Tables\Columns\TextColumn::make('child.parent_phone')
                    ->label('Телефон родителя')
                    ->copyable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('start_date')
                    ->label('Дата начала')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->label('Статус')
                    ->badge()
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'active' => 'Активный',
                        'paused' => 'Пауза',
                        'completed' => 'Завершил',
                        'dropped' => 'Выбыл',
                        default => $state,
                    })
                    ->color(fn(string $state): string => match ($state) {
                        'active' => 'success',
                        'paused' => 'warning',
                        'dropped' => 'danger',
                        default => 'gray',
                    }),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->label('Добавить ученика вручную'),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->label('Зачисление'),

                // Личное дело ребенка - редактируемое модальное окно
                Tables\Actions\Action::make('edit_child')
                    ->label('Личное дело')
                    ->icon('heroicon-o-document-text')
                    ->color('info')
                    ->modalHeading(function ($record) {
                        $completion = $this->getDocumentsCompletionForChild($record->child);
                        $childName = trim("{$record->child->first_name} {$record->child->last_name}");

                        return "Личное дело: {$childName} • Документы {$completion['done']}/{$completion['total']} ({$completion['percent']}%)";
                    })
                    ->modalWidth('5xl')
                    ->fillForm(function ($record) {
                        $documents = $this->getPrefilledDocumentsForChild($record->child);

                        return [
                            // Child data
                            'first_name' => $record->child->first_name,
                            'last_name' => $record->child->last_name,
                            'birthdate' => $record->child->birthdate,
                            'gender' => $record->child->gender,
                            'parent_name' => $record->child->parent_name,
                            'parent_phone' => $record->child->parent_phone,
                            'parent_email' => $record->child->parent_email,
                            'address' => $record->child->address,
                            'emergency_contact_name' => $record->child->emergency_contact_name,
                            'emergency_contact_phone' => $record->child->emergency_contact_phone,
                            'notes' => $record->child->notes,
                            'child_status' => $record->child->status,
                            'documents' => $documents,
                            'history_filter' => 'all',
                            // Enrollment data
                            'actual_price' => $record->actual_price,
                        ];
                    })
                    ->form([
                        Forms\Components\Tabs::make('Личное дело')
                            ->tabs([
                                Forms\Components\Tabs\Tab::make('Сводка')
                                    ->icon('heroicon-o-squares-2x2')
                                    ->schema([
                                        Forms\Components\Placeholder::make('dossier_summary')
                                            ->hiddenLabel()
                                            ->content(function ($record) {
                                                return new HtmlString(
                                                    view('filament.components.child-dossier-summary', [
                                                        'child' => $record->child,
                                                        'enrollment' => $record,
                                                    ])->render()
                                                );
                                            }),
                                    ]),

                                Forms\Components\Tabs\Tab::make('Личные данные')
                                    ->icon('heroicon-o-user')
                                    ->schema([
                                        Forms\Components\Grid::make(2)->schema([
                                            Forms\Components\TextInput::make('first_name')
                                                ->label('Имя')
                                                ->required(),
                                            Forms\Components\TextInput::make('last_name')
                                                ->label('Фамилия'),
                                            Forms\Components\DatePicker::make('birthdate')
                                                ->label('Дата рождения'),
                                            Forms\Components\Select::make('gender')
                                                ->label('Пол')
                                                ->options([
                                                    'male' => 'Мальчик',
                                                    'female' => 'Девочка',
                                                ]),
                                            Forms\Components\Select::make('child_status')
                                                ->label('Статус ребёнка')
                                                ->options([
                                                    'lead_child' => 'Лид',
                                                    'enrolled' => 'Зачислен',
                                                    'paused' => 'Приостановлен',
                                                    'left' => 'Выбыл',
                                                ]),
                                        ]),
                                    ]),

                                Forms\Components\Tabs\Tab::make('Контакты')
                                    ->icon('heroicon-o-phone')
                                    ->schema([
                                        Forms\Components\Grid::make(2)->schema([
                                            Forms\Components\TextInput::make('parent_name')
                                                ->label('ФИО родителя'),
                                            Forms\Components\TextInput::make('parent_phone')
                                                ->label('Телефон')
                                                ->tel(),
                                            Forms\Components\TextInput::make('parent_email')
                                                ->label('Email')
                                                ->email(),
                                            Forms\Components\TextInput::make('address')
                                                ->label('Адрес'),
                                        ]),
                                        Forms\Components\Section::make('Экстренный контакт')
                                            ->schema([
                                                Forms\Components\Grid::make(2)->schema([
                                                    Forms\Components\TextInput::make('emergency_contact_name')
                                                        ->label('Имя'),
                                                    Forms\Components\TextInput::make('emergency_contact_phone')
                                                        ->label('Телефон')
                                                        ->tel(),
                                                ]),
                                            ])->collapsed(),
                                    ]),

                                Forms\Components\Tabs\Tab::make('Документы')
                                    ->icon('heroicon-o-check-badge')
                                    ->schema([
                                        Forms\Components\Placeholder::make('documents_progress')
                                            ->hiddenLabel()
                                            ->content(function (Get $get) {
                                                $defaultDocuments = $this->getDefaultDocuments();
                                                $documents = array_merge($defaultDocuments, (array) $get('documents'));
                                                $done = collect($documents)->filter(fn($value) => (bool) $value)->count();
                                                $total = count($defaultDocuments);
                                                $percent = $total > 0 ? (int) round(($done / $total) * 100) : 0;

                                                return new HtmlString(
                                                    "<div class='rounded-lg border border-green-100 bg-green-50 px-4 py-3 text-sm text-green-800'>Готово документов: <strong>{$done}/{$total}</strong> ({$percent}%)</div>"
                                                );
                                            }),

                                        Forms\Components\Grid::make(2)
                                            ->schema([
                                                Forms\Components\Toggle::make('documents.contract_signed')
                                                    ->label('Договор подписан'),
                                                Forms\Components\Toggle::make('documents.parent_passport')
                                                    ->label('Паспорт родителя'),
                                                Forms\Components\Toggle::make('documents.birth_certificate')
                                                    ->label('Свидетельство о рождении'),
                                                Forms\Components\Toggle::make('documents.medical_form')
                                                    ->label('Медкарта 026/у'),
                                                Forms\Components\Toggle::make('documents.vaccination_card')
                                                    ->label('Прививочный сертификат'),
                                                Forms\Components\Toggle::make('documents.personal_data_consent')
                                                    ->label('Согласие на обработку данных'),
                                                Forms\Components\Toggle::make('documents.photo_video_consent')
                                                    ->label('Согласие на фото/видео'),
                                                Forms\Components\Toggle::make('documents.insurance_policy')
                                                    ->label('Полис ОМС'),
                                            ]),
                                    ]),

                                Forms\Components\Tabs\Tab::make('Оплата')
                                    ->icon('heroicon-o-banknotes')
                                    ->schema([
                                        Forms\Components\TextInput::make('actual_price')
                                            ->label('Индивидуальная стоимость в месяц')
                                            ->numeric()
                                            ->prefix('₽')
                                            ->suffix('/ мес')
                                            ->helperText('Из этой суммы будут рассчитываться вычеты за болезнь/отпуск'),
                                    ]),

                                Forms\Components\Tabs\Tab::make('История')
                                    ->icon('heroicon-o-clock')
                                    ->schema([
                                        Forms\Components\Select::make('history_filter')
                                            ->label('Показывать')
                                            ->options([
                                                'all' => 'Все события',
                                                'calls' => 'Только звонки',
                                                'messages' => 'Только письма/сообщения',
                                                'notes' => 'Только заметки',
                                                'status' => 'Только смена статуса',
                                            ])
                                            ->default('all')
                                            ->dehydrated(false)
                                            ->live(),

                                        Forms\Components\Placeholder::make('contact_history')
                                            ->hiddenLabel()
                                            ->content(function ($record, Get $get) {
                                                $filter = (string) ($get('history_filter') ?: 'all');

                                                return new HtmlString(
                                                    view('filament.components.child-contact-history', [
                                                        'child' => $record->child,
                                                        'activities' => $this->getHistoryActivitiesForChild($record->child, $filter),
                                                    ])->render()
                                                );
                                            }),
                                    ]),

                                Forms\Components\Tabs\Tab::make('Заметки')
                                    ->icon('heroicon-o-document-text')
                                    ->schema([
                                        Forms\Components\Textarea::make('notes')
                                            ->label('Заметки')
                                            ->rows(5)
                                            ->columnSpanFull(),
                                    ]),
                            ])->columnSpanFull(),
                    ])
                    ->action(function ($record, array $data) {
                        // Update child data (handle nulls for optional fields)
                        $record->child->update([
                            'first_name' => $data['first_name'],
                            'last_name' => $data['last_name'] ?? '',
                            'birthdate' => $data['birthdate'],
                            'gender' => $data['gender'],
                            'parent_name' => $data['parent_name'] ?? '',
                            'parent_phone' => $data['parent_phone'] ?? '',
                            'parent_email' => $data['parent_email'] ?? '',
                            'address' => $data['address'] ?? '',
                            'emergency_contact_name' => $data['emergency_contact_name'] ?? '',
                            'emergency_contact_phone' => $data['emergency_contact_phone'] ?? '',
                            'notes' => $data['notes'] ?? '',
                            'documents' => array_merge($this->getDefaultDocuments(), (array) ($data['documents'] ?? [])),
                            'status' => $data['child_status'] ?? 'enrolled',
                        ]);

                        // Update enrollment price
                        $record->update([
                            'actual_price' => $data['actual_price'],
                        ]);

                        Notification::make()
                            ->title('Личное дело обновлено')
                            ->success()
                            ->send();
                    })
                    ->modalSubmitActionLabel('Сохранить'),

                Tables\Actions\DeleteAction::make()
                    ->label('Удалить'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    protected function getDefaultDocuments(): array
    {
        return [
            'contract_signed' => false,
            'parent_passport' => false,
            'birth_certificate' => false,
            'medical_form' => false,
            'vaccination_card' => false,
            'personal_data_consent' => false,
            'photo_video_consent' => false,
            'insurance_policy' => false,
        ];
    }

    protected function getPrefilledDocumentsForChild(Child $child): array
    {
        $documents = array_merge(
            $this->getDefaultDocuments(),
            (array) ($child->documents ?? []),
        );

        $lastLead = Lead::query()
            ->where('child_id', $child->id)
            ->latest()
            ->first();

        if ($lastLead) {
            if (filled($lastLead->parent_passport)) {
                $documents['parent_passport'] = true;
            }

            if (filled($lastLead->child_birth_certificate)) {
                $documents['birth_certificate'] = true;
            }
        }

        return $documents;
    }

    protected function getDocumentsCompletionForChild(Child $child): array
    {
        $documents = $this->getPrefilledDocumentsForChild($child);
        $total = count($this->getDefaultDocuments());
        $done = collect($documents)->filter(fn($value) => (bool) $value)->count();
        $percent = $total > 0 ? (int) round(($done / $total) * 100) : 0;

        return [
            'done' => $done,
            'total' => $total,
            'percent' => $percent,
        ];
    }

    protected function getHistoryActivitiesForChild(Child $child, string $filter = 'all'): Collection
    {
        $leadIds = $this->getLeadIdsForChild($child);

        if (empty($leadIds)) {
            return collect();
        }

        $query = LeadActivity::query()
            ->with(['user', 'lead'])
            ->whereIn('lead_id', $leadIds)
            ->latest();

        if ($filter === 'calls') {
            $query->whereIn('type', ['call', 'phone_call', 'incoming_call', 'outgoing_call']);
        } elseif ($filter === 'messages') {
            $query->whereIn('type', ['message', 'email']);
        } elseif ($filter === 'notes') {
            $query->where('type', 'note');
        } elseif ($filter === 'status') {
            $query->where('type', 'status_changed');
        }

        return $query
            ->limit(100)
            ->get();
    }

    protected function getLeadIdsForChild(Child $child): array
    {
        $leadIds = Lead::query()
            ->where('child_id', $child->id)
            ->pluck('id')
            ->all();

        $parentPhone = $this->normalizePhone($child->parent_phone);

        if ($parentPhone !== '') {
            $candidates = Lead::query()
                ->where('organization_id', $child->organization_id)
                ->whereNotNull('phone')
                ->get(['id', 'phone']);

            foreach ($candidates as $lead) {
                $leadPhone = $this->normalizePhone($lead->phone);

                if ($leadPhone === '') {
                    continue;
                }

                if ($leadPhone === $parentPhone) {
                    $leadIds[] = $lead->id;
                    continue;
                }

                if (strlen($leadPhone) >= 10 && strlen($parentPhone) >= 10) {
                    if (substr($leadPhone, -10) === substr($parentPhone, -10)) {
                        $leadIds[] = $lead->id;
                    }
                }
            }
        }

        return array_values(array_unique($leadIds));
    }

    protected function normalizePhone(?string $phone): string
    {
        if (!$phone) {
            return '';
        }

        return preg_replace('/\D+/', '', $phone) ?? '';
    }
}
