<?php

namespace App\Filament\Resources\ProductResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class GroupsRelationManager extends RelationManager
{
    protected static string $relationship = 'groups';
    protected static ?string $title = 'Группы (Классы)';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Hidden::make('organization_id')
                    ->default(fn() => auth()->user()->organization_id ?? 1),
                Forms\Components\TextInput::make('name')
                    ->label('Название группы')
                    ->required()
                    ->maxLength(255),
                Forms\Components\Select::make('teacher_user_id')
                    ->relationship('teacher', 'name')
                    ->label('Педагог'),
                Forms\Components\TextInput::make('capacity')
                    ->label('Вместимость')
                    ->numeric()
                    ->default(10)
                    ->required(),
                Forms\Components\TextInput::make('age_range')
                    ->label('Возраст (например, 3-4 года)')
                    ->placeholder('3-5 лет'),
                Forms\Components\Select::make('status')
                    ->label('Статус')
                    ->options(['active' => 'Активна', 'archived' => 'Архив'])
                    ->default('active')
                    ->required(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('name')
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Группа'),
                Tables\Columns\TextColumn::make('teacher.name')
                    ->label('Педагог'),
                Tables\Columns\TextColumn::make('capacity')
                    ->label('Мест'),
                Tables\Columns\TextColumn::make('age_range')
                    ->label('Возраст'),
                Tables\Columns\TextColumn::make('status')
                    ->label('Статус')
                    ->badge()
                    ->colors(['success' => 'active', 'gray' => 'archived']),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->label('Добавить группу'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }
}
