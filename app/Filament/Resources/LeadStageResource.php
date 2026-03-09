<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LeadStageResource\Pages;
use App\Models\LeadStage;
use App\Support\OrganizationContext;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Hidden;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Columns\ColorColumn;

class LeadStageResource extends Resource
{
    protected static ?string $model = LeadStage::class;

    protected static ?string $navigationIcon = 'heroicon-o-view-columns';
    protected static ?string $navigationLabel = 'Стадии лидов';
    protected static ?string $modelLabel = 'Стадия';
    protected static ?string $pluralModelLabel = 'Стадии лидов';
    protected static ?string $navigationGroup = 'Администрирование';
    protected static ?int $navigationSort = 10;

    public static function canAccess(): bool
    {
        return auth()->user()?->role === 'admin';
    }

    public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
    {
        $query = parent::getEloquentQuery();
        if ($organizationId = OrganizationContext::currentId()) {
            $query->where('organization_id', $organizationId);
        }
        return $query;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Grid::make(2)
                    ->schema([
                        TextInput::make('name')
                            ->label('Название')
                            ->required()
                            ->placeholder('Новый лид')
                            ->maxLength(255),

                        TextInput::make('slug')
                            ->label('Код (slug)')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->placeholder('new')
                            ->helperText('Уникальный ID: new, contact, meeting')
                            ->maxLength(50),

                        ColorPicker::make('color')
                            ->label('Цвет обводки')
                            ->required()
                            ->default('#64748b'),

                        ColorPicker::make('bg_color')
                            ->label('Цвет фона колонки')
                            ->required()
                            ->default('#f1f5f9'),

                        TextInput::make('sort_order')
                            ->label('Порядок')
                            ->numeric()
                            ->default(0),

                        Toggle::make('is_active')
                            ->label('Активна')
                            ->default(true)
                            ->helperText('Показывать на канбан-доске'),

                        Hidden::make('organization_id')
                            ->default(fn() => OrganizationContext::currentId()),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('sort_order')
                    ->label('#')
                    ->sortable()
                    ->alignCenter()
                    ->width('60px'),

                TextColumn::make('name')
                    ->label('Название')
                    ->searchable()
                    ->weight('bold'),

                TextColumn::make('slug')
                    ->label('Код')
                    ->badge()
                    ->color('gray'),

                ColorColumn::make('color')
                    ->label('Обводка')
                    ->copyable()
                    ->copyMessage('Цвет скопирован'),

                ColorColumn::make('bg_color')
                    ->label('Фон')
                    ->copyable()
                    ->copyMessage('Цвет скопирован'),

                ToggleColumn::make('is_active')
                    ->label('Активна'),

                TextColumn::make('leads_count')
                    ->label('Лиды')
                    ->counts('leads')
                    ->badge()
                    ->color('success'),
            ])
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->label('Изменить'),
                Tables\Actions\DeleteAction::make()
                    ->label('Удалить'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageLeadStages::route('/'),
        ];
    }
}
