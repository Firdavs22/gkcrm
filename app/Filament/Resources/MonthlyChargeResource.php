<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MonthlyChargeResource\Pages;
use App\Models\MonthlyCharge;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class MonthlyChargeResource extends Resource
{
    protected static ?string $model = MonthlyCharge::class;

    protected static ?string $modelLabel = 'Платеж';
    protected static ?string $navigationIcon = 'heroicon-o-banknotes';
    protected static ?string $pluralModelLabel = 'Платежи';
    protected static ?string $navigationLabel = 'Платежи';
    protected static ?int $navigationSort = 4;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('organization_id')
                    ->relationship('organization', 'name')
                    ->required(),
                Forms\Components\Select::make('child_id')
                    ->relationship('child', 'name')
                    ->required(),
                Forms\Components\Select::make('billing_period_id')
                    ->relationship('billingPeriod', 'name')
                    ->required(),
                Forms\Components\TextInput::make('amount')
                    ->required()
                    ->numeric(),
                Forms\Components\Select::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'paid' => 'Paid',
                        'overdue' => 'Overdue',
                    ])
                    ->required(),
                Forms\Components\DatePicker::make('due_date')
                    ->required(),
                Forms\Components\DatePicker::make('paid_at'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id') // Using ID as Invoice ID
                    ->label('Invoice ID')
                    ->formatStateUsing(fn($state) => 'INV-' . str_pad($state, 5, '0', STR_PAD_LEFT))
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('child.parent_name')
                    ->label('Parent')
                    ->searchable(),
                Tables\Columns\TextColumn::make('child.name')
                    ->label('Child')
                    ->searchable(),
                Tables\Columns\TextColumn::make('amount')
                    ->money('RUB')
                    ->sortable(),
                Tables\Columns\TextColumn::make('due_date')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->colors([
                        'danger' => 'overdue',
                        'warning' => 'pending',
                        'success' => 'paid',
                    ]),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'paid' => 'Paid',
                        'overdue' => 'Overdue',
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\Action::make('download')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->url(fn($record) => '#'),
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
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMonthlyCharges::route('/'),
            'create' => Pages\CreateMonthlyCharge::route('/create'),
            'edit' => Pages\EditMonthlyCharge::route('/{record}/edit'),
        ];
    }
}
