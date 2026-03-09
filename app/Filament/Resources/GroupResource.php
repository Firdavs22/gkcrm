<?php

namespace App\Filament\Resources;

use App\Filament\Resources\GroupResource\Pages;
use App\Filament\Resources\GroupResource\RelationManagers;
use App\Models\Group;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\Layout\Split;
use Filament\Infolists\Infolist;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\Grid;
use Filament\Infolists\Components\Split as InfolistSplit;

class GroupResource extends Resource
{
    protected static ?string $model = Group::class;

    protected static ?string $modelLabel = 'Группа';
    protected static ?string $pluralModelLabel = 'Группы';
    protected static ?string $navigationIcon = 'heroicon-o-user-group';
    protected static ?string $navigationGroup = 'Направления';
    protected static bool $shouldRegisterNavigation = false;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Hidden::make('organization_id')
                    ->default(fn() => auth()->user()->organization_id ?? 1),
                Forms\Components\Select::make('product_id')
                    ->relationship('product', 'name')
                    ->label('Продукт (Услуга)')
                    ->required(),
                Forms\Components\TextInput::make('name')
                    ->label('Название группы')
                    ->required(),
                Forms\Components\TextInput::make('capacity')
                    ->label('Вместимость')
                    ->required()
                    ->numeric()
                    ->default(10),
                Forms\Components\Select::make('teacher_user_id')
                    ->relationship('teacher', 'name')
                    ->label('Педагог'),
                Forms\Components\TextInput::make('monthly_price')
                    ->label('Стоимость (в месяц)')
                    ->numeric(),
                Forms\Components\Select::make('status')
                    ->label('Статус')
                    ->options(['active' => 'Активна', 'archived' => 'Архив'])
                    ->required(),
                Forms\Components\Textarea::make('schedule')
                    ->label('Расписание')
                    ->columnSpanFull(),
            ]);

    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Section::make('Информация о группе')
                    ->schema([
                        Grid::make(4)
                            ->schema([
                                TextEntry::make('name')
                                    ->label('Группа')
                                    ->weight('bold')
                                    ->size('lg'),
                                TextEntry::make('teacher.name')
                                    ->label('Педагог')
                                    ->icon('heroicon-m-user'),
                                TextEntry::make('capacity_label')
                                    ->label('Количество')
                                    ->state(fn(Group $record) => $record->enrollments()->where('status', 'active')->count() . ' / ' . $record->capacity),
                                TextEntry::make('average_check')
                                    ->label('Ср. Чек')
                                    ->state(function (Group $record) {
                                        $avg = $record->enrollments()
                                            ->where('status', 'active')
                                            ->avg('actual_price');
                                        return number_format($avg ?? 0, 0, '.', ' ') . ' ₽';
                                    })
                                    ->color('success')
                                    ->weight('bold'),
                            ]),

                        TextEntry::make('schedule')
                            ->label('Расписание')
                            ->markdown()
                            ->columnSpanFull()
                            ->visible(fn($state) => !empty($state)),
                    ])
                    ->columns(1),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Stack::make([
                    Tables\Columns\TextColumn::make('name')
                        ->weight('bold')
                        ->size('lg'),
                    Tables\Columns\TextColumn::make('teacher.name')
                        ->icon('heroicon-m-user')
                        ->color('gray'),
                    Tables\Columns\TextColumn::make('capacity_label')
                        ->default('Capacity')
                        ->size('xs')
                        ->color('gray')
                        ->formatStateUsing(fn($record) => "Capacity: " . $record->enrollments()->count() . " / " . $record->capacity),
                    // Progress bar would require a custom view column or ViewColumn, simplifying for now
                ])->space(3),
            ])
            ->contentGrid([
                'md' => 2,
                'xl' => 3,
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('product')
                    ->relationship('product', 'name')
                    ->label('Продукт')
                    ->preload(),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\EnrollmentsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListGroups::route('/'),
            'create' => Pages\CreateGroup::route('/create'),
            'view' => Pages\ViewGroup::route('/{record}'),
            'edit' => Pages\EditGroup::route('/{record}/edit'),
        ];
    }
}
