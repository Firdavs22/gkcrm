<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ChildResource\Pages;
use App\Filament\Resources\ChildResource\RelationManagers;
use App\Models\Child;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ChildResource extends Resource
{
    protected static ?string $model = Child::class;

    protected static ?string $navigationIcon = 'heroicon-o-user';
    protected static ?string $navigationGroup = 'Направления';
    protected static ?string $modelLabel = 'Ребенок';
    protected static ?string $pluralModelLabel = 'Дети';
    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Hidden::make('organization_id')
                    ->default(fn() => auth()->user()->organization_id ?? 1),

                Forms\Components\Section::make('Личные данные')
                    ->schema([
                        Forms\Components\TextInput::make('first_name')
                            ->label('Имя')
                            ->required(),
                        Forms\Components\TextInput::make('last_name')
                            ->label('Фамилия')
                            ->required(),
                        Forms\Components\DatePicker::make('birthdate')
                            ->label('Дата рождения'),
                        Forms\Components\Select::make('gender')
                            ->label('Пол')
                            ->options([
                                'male' => 'Мальчик',
                                'female' => 'Девочка',
                            ]),
                    ])->columns(2),

                Forms\Components\Section::make('Контакты родителей')
                    ->schema([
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
                    ])->columns(2),

                Forms\Components\Section::make('Экстренный контакт')
                    ->schema([
                        Forms\Components\TextInput::make('emergency_contact_name')
                            ->label('Имя контакта'),
                        Forms\Components\TextInput::make('emergency_contact_phone')
                            ->label('Телефон')
                            ->tel(),
                    ])->columns(2)->collapsed(),

                Forms\Components\Section::make('Дополнительно')
                    ->schema([
                        Forms\Components\Select::make('status')
                            ->label('Статус')
                            ->options([
                                'lead_child' => 'Лид',
                                'enrolled' => 'Зачислен',
                                'paused' => 'Приостановлен',
                                'left' => 'Выбыл',
                            ])
                            ->required()
                            ->default('enrolled'),
                        Forms\Components\Textarea::make('notes')
                            ->label('Заметки')
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('first_name')
                    ->label('Имя')
                    ->searchable(),
                Tables\Columns\TextColumn::make('last_name')
                    ->label('Фамилия')
                    ->searchable(),
                Tables\Columns\TextColumn::make('birthdate')
                    ->label('Д.р.')
                    ->date('d.m.Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('parent_name')
                    ->label('Родитель')
                    ->searchable(),
                Tables\Columns\TextColumn::make('parent_phone')
                    ->label('Телефон')
                    ->searchable(),
                Tables\Columns\TextColumn::make('status')
                    ->label('Статус')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'enrolled' => 'success',
                        'paused' => 'warning',
                        'left' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'lead_child' => 'Лид',
                        'enrolled' => 'Зачислен',
                        'paused' => 'Приостановлен',
                        'left' => 'Выбыл',
                        default => $state,
                    }),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\ViewAction::make()
                    ->label('Дело')
                    ->icon('heroicon-o-document-text')
                    ->modalHeading(fn(Child $record) => "Личное дело: {$record->first_name} {$record->last_name}"),
                Tables\Actions\EditAction::make()
                    ->label('Редактировать'),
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
            RelationManagers\ExtraServicesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListChildren::route('/'),
            'create' => Pages\CreateChild::route('/create'),
            'edit' => Pages\EditChild::route('/{record}/edit'),
        ];
    }
}
