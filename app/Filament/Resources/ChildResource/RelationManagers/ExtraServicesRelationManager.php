<?php

namespace App\Filament\Resources\ChildResource\RelationManagers;

use App\Models\Product;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class ExtraServicesRelationManager extends RelationManager
{
    protected static string $relationship = 'extraServices';
    protected static ?string $title = 'Доп. услуги';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('product_id')
                    ->label('Услуга')
                    ->options(
                        Product::where('category', 'additional')
                            ->where('is_active', true)
                            ->pluck('name', 'id')
                    )
                    ->required()
                    ->reactive()
                    ->afterStateUpdated(function ($state, Forms\Set $set) {
                        $product = Product::find($state);
                        if ($product) {
                            $set('price', $product->base_price);
                        }
                    }),
                Forms\Components\TextInput::make('price')
                    ->label('Цена')
                    ->numeric()
                    ->suffix('₽')
                    ->required(),
                Forms\Components\DatePicker::make('start_date')
                    ->label('Начало')
                    ->default(now()),
                Forms\Components\DatePicker::make('end_date')
                    ->label('Окончание'),
                Forms\Components\Select::make('status')
                    ->label('Статус')
                    ->options([
                        'active' => 'Активна',
                        'paused' => 'Приостановлена',
                        'cancelled' => 'Отменена',
                    ])
                    ->default('active')
                    ->required(),
                Forms\Components\Textarea::make('notes')
                    ->label('Заметки')
                    ->columnSpanFull(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('product.name')
                    ->label('Услуга')
                    ->icon('heroicon-o-sparkles')
                    ->searchable(),
                Tables\Columns\TextColumn::make('price')
                    ->label('Цена')
                    ->money('RUB')
                    ->sortable(),
                Tables\Columns\TextColumn::make('start_date')
                    ->label('Начало')
                    ->date('d.m.Y'),
                Tables\Columns\TextColumn::make('status')
                    ->label('Статус')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'active' => 'success',
                        'paused' => 'warning',
                        'cancelled' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'active' => 'Активна',
                        'paused' => 'Приостановлена',
                        'cancelled' => 'Отменена',
                        default => $state,
                    }),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->label('Добавить услугу'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }
}
