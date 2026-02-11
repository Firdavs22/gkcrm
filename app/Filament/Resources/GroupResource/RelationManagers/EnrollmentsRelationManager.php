<?php

namespace App\Filament\Resources\GroupResource\RelationManagers;

use App\Models\Child;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Notifications\Notification;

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
                    ->modalHeading(fn($record) => "Личное дело: {$record->child->first_name} {$record->child->last_name}")
                    ->modalWidth('2xl')
                    ->fillForm(fn($record) => [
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
                        // Enrollment data
                        'actual_price' => $record->actual_price,
                    ])
                    ->form([
                        Forms\Components\Tabs::make('Личное дело')
                            ->tabs([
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
}
