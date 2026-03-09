<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LeadResource\Pages;
use App\Models\Lead;
use App\Support\OrganizationContext;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class LeadResource extends Resource
{
    protected static ?string $model = Lead::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';
    protected static bool $shouldRegisterNavigation = true;

    protected static ?string $modelLabel = 'Лид';
    protected static ?string $pluralModelLabel = 'Все лиды';
    protected static ?string $navigationLabel = 'Все лиды';
    protected static ?int $navigationSort = 2;

    // Filter out won/enrolled leads from the table
    public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
    {
        $query = parent::getEloquentQuery()->where('status', '!=', 'won');
        if ($organizationId = OrganizationContext::currentId()) {
            $query->where('organization_id', $organizationId);
        }
        return $query;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Hidden::make('organization_id')
                    ->default(fn() => OrganizationContext::currentId()),

                Forms\Components\Section::make('Информация о лиде')
                    ->schema([
                        Forms\Components\Select::make('status')
                            ->label('Статус')
                            ->options([
                                'new' => 'Новый',
                                'contact' => 'Контакт',
                                'excursion' => 'Экскурсия',
                                'meeting' => 'Пробный день',
                                'contract' => 'Договор',
                                'won' => 'Оплата',
                                'lost' => 'Отказ',
                            ])
                            ->required()
                            ->default('new'),
                        Forms\Components\Select::make('source')
                            ->label('Источник')
                            ->options([
                                'website' => 'Вебсайт',
                                'instagram' => 'Instagram',
                                'referral' => 'Рекомендация',
                                'walk_in' => 'Прямой визит',
                                'other' => 'Другое',
                            ]),
                        Forms\Components\TextInput::make('parent_name')
                            ->label('Имя родителя')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('phone')
                            ->label('Телефон')
                            ->tel()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('email')
                            ->label('Email')
                            ->email()
                            ->maxLength(255),
                        Forms\Components\Select::make('assignee_user_id')
                            ->relationship(
                                'assignee',
                                'name',
                                modifyQueryUsing: function ($query) {
                                    if ($organizationId = OrganizationContext::currentId()) {
                                        $query->where('organization_id', $organizationId);
                                    }
                                }
                            )
                            ->label('Ответственный'),
                    ])->columns(2),

                Forms\Components\Section::make('Интересы')
                    ->schema([
                        Forms\Components\Select::make('desired_product_id')
                            ->relationship(
                                'desiredProduct',
                                'name',
                                modifyQueryUsing: function ($query) {
                                    if ($organizationId = OrganizationContext::currentId()) {
                                        $query->where('organization_id', $organizationId);
                                    }
                                }
                            )
                            ->label('Интересующий продукт'),
                        Forms\Components\Select::make('desired_group_id')
                            ->relationship(
                                'desiredGroup',
                                'name',
                                modifyQueryUsing: function ($query) {
                                    if ($organizationId = OrganizationContext::currentId()) {
                                        $query->where('organization_id', $organizationId);
                                    }
                                }
                            )
                            ->label('Интересующая группа'),
                    ])->columns(2),

                Forms\Components\Section::make('Планирование')
                    ->schema([
                        Forms\Components\DateTimePicker::make('next_task_at')
                            ->label('Следующий контакт/задача'),
                        Forms\Components\Textarea::make('notes')
                            ->label('Заметки')
                            ->columnSpanFull(),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->recordUrl(fn(Lead $record): string => static::getUrl('view', ['record' => $record]))
            ->columns([
                Tables\Columns\TextColumn::make('status')
                    ->label('Статус')
                    ->badge()
                    ->colors([
                        'danger' => 'lost',
                        'warning' => 'contact',
                        'success' => 'won',
                        'primary' => 'meeting',
                        'info' => 'excursion',
                    ]),
                Tables\Columns\TextColumn::make('parent_name')
                    ->label('Имя родителя')
                    ->searchable(),
                Tables\Columns\TextColumn::make('phone')
                    ->label('Телефон')
                    ->searchable(),
                Tables\Columns\TextColumn::make('assignee.name')
                    ->label('Ответственный')
                    ->sortable(),
                Tables\Columns\TextColumn::make('next_task_at')
                    ->label('След. задача')
                    ->dateTime()
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Создан')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status'),
                Tables\Filters\SelectFilter::make('assignee_user_id')
                    ->relationship('assignee', 'name')
                    ->label('Ответственный'),
            ])
            ->actions([
                Tables\Actions\ViewAction::make()
                    ->label('Карточка'),
                Tables\Actions\EditAction::make()
                    ->label('Редактировать'),
                Tables\Actions\Action::make('convert')
                    ->label('Зачислить')
                    ->icon('heroicon-o-academic-cap')
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('Зачисление в группу')
                    ->modalDescription('Будет создана запись ученика и зачисление в группу.')
                    ->form([
                        Forms\Components\Select::make('group_id')
                            ->label('Группа')
                            ->options(function () {
                                $organizationId = OrganizationContext::currentId();
                                return \App\Models\Group::query()
                                    ->when($organizationId, fn($q) => $q->where('organization_id', $organizationId))
                                    ->pluck('name', 'id');
                            })
                            ->required(),
                        Forms\Components\DatePicker::make('start_date')
                            ->label('Дата начала')
                            ->default(now())
                            ->required(),
                    ])
                    ->action(function (Lead $record, array $data) {
                        $organizationId = OrganizationContext::currentId() ?? $record->organization_id;
                        $group = \App\Models\Group::query()
                            ->when($organizationId, fn($q) => $q->where('organization_id', $organizationId))
                            ->findOrFail($data['group_id']);

                        // Create Child using correct field mappings
                        $child = \App\Models\Child::create([
                            'organization_id' => $organizationId,
                            'first_name' => $record->child_name ?? 'Без имени',
                            'last_name' => '',
                            'parent_name' => $record->parent_name,
                            'parent_phone' => $record->phone,
                            'parent_email' => $record->email,
                            'status' => 'enrolled',
                        ]);

                        // Create Enrollment
                        \App\Models\Enrollment::create([
                            'organization_id' => $organizationId,
                            'child_id' => $child->id,
                            'group_id' => $group->id,
                            'status' => 'active',
                            'start_date' => $data['start_date'],
                        ]);

                        // Update Lead and link created child for further history aggregation
                        $record->update([
                            'status' => 'won',
                            'child_id' => $child->id,
                            'last_activity_at' => now(),
                        ]);

                        \Filament\Notifications\Notification::make()
                            ->title('Лид конвертирован')
                            ->success()
                            ->send();
                    })
                    ->visible(fn(Lead $record) => $record->status !== 'won'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->label('Удалить выбранные'),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            \App\Filament\Resources\LeadResource\RelationManagers\ActivitiesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListLeads::route('/'),
            'create' => Pages\CreateLead::route('/create'),
            'view' => Pages\ViewLead::route('/{record}'),
            'edit' => Pages\EditLead::route('/{record}/edit'),
        ];
    }
}
