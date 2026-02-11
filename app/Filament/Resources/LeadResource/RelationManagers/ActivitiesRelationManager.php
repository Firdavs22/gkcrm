<?php

namespace App\Filament\Resources\LeadResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ActivitiesRelationManager extends RelationManager
{
    protected static string $relationship = 'activities';

    protected static ?string $title = 'История взаимодействий';

    protected static ?string $modelLabel = 'Запись';
    protected static ?string $pluralModelLabel = 'История';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('type')
                    ->label('Тип')
                    ->options([
                        'note' => 'Заметка',
                        'call' => 'Звонок',
                        'meeting' => 'Встреча',
                        'message' => 'Сообщение',
                        'visit' => 'Визит',
                    ])
                    ->default('note')
                    ->required(),
                Forms\Components\Textarea::make('payload.content')
                    ->label('Описание')
                    ->required()
                    ->rows(3)
                    ->columnSpanFull(),
                Forms\Components\Hidden::make('user_id')
                    ->default(auth()->id()),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('type')
            ->columns([
                Tables\Columns\TextColumn::make('type')
                    ->label('Тип')
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'note' => '🗒 Заметка',
                        'call' => '📞 Звонок',
                        'meeting' => '🤝 Встреча',
                        'message' => '💬 Сообщение',
                        'visit' => '🚶 Визит',
                        'contract' => '📄 Договор',
                        'payment' => '💰 Оплата',
                        default => $state,
                    })
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'note' => 'gray',
                        'call' => 'info',
                        'meeting' => 'primary',
                        'message' => 'success',
                        'visit' => 'warning',
                        'contract' => 'success',
                        'payment' => 'success',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('payload.content')
                    ->label('Описание')
                    ->limit(50)
                    ->wrap(),
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Автор')
                    ->description(fn($record) => $record->created_at->diffForHumans())
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Дата')
                    ->dateTime('d.m.Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('type')
                    ->label('Тип события')
                    ->options([
                        'note' => 'Заметка',
                        'call' => 'Звонок',
                        'meeting' => 'Встреча',
                        'message' => 'Сообщение',
                    ]),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->label('Добавить запись'),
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
