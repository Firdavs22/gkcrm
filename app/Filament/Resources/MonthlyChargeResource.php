<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MonthlyChargeResource\Pages;
use App\Models\BillingPeriod;
use App\Models\Child;
use App\Models\Enrollment;
use App\Models\MonthlyCharge;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Notifications\Notification;

class MonthlyChargeResource extends Resource
{
    protected static ?string $model = MonthlyCharge::class;

    protected static ?string $modelLabel = 'Платеж';
    protected static ?string $navigationIcon = 'heroicon-o-banknotes';
    protected static ?string $pluralModelLabel = 'Платежи';
    protected static ?string $navigationLabel = 'Платежи';
    protected static bool $shouldRegisterNavigation = false;
    protected static ?int $navigationSort = 4;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Hidden::make('organization_id')
                    ->default(fn() => auth()->user()->organization_id ?? 1),
                Forms\Components\Select::make('child_id')
                    ->label('Ребёнок')
                    ->options(
                        Child::whereHas('enrollments', fn($q) => $q->where('status', 'active'))
                            ->get()
                            ->mapWithKeys(fn($c) => [$c->id => "{$c->first_name} {$c->last_name}"])
                    )
                    ->required()
                    ->reactive()
                    ->afterStateUpdated(function ($state, Forms\Set $set) {
                        if ($state) {
                            $child = Child::with(['enrollments.group', 'extraServices' => fn($q) => $q->where('status', 'active')])->find($state);
                            if ($child) {
                                $enrollment = $child->enrollments->where('status', 'active')->first();
                                $basePrice = $enrollment?->actual_price ?? $enrollment?->group?->monthly_price ?? 0;
                                $extraTotal = $child->extraServices->sum('price');

                                $set('base_amount', $basePrice);
                                $set('extra_services_amount', $extraTotal);

                                $descriptions = [];
                                if ($enrollment?->group) {
                                    $descriptions[] = "Группа: {$enrollment->group->name} — {$basePrice}₽";
                                }
                                foreach ($child->extraServices as $svc) {
                                    $descriptions[] = "{$svc->product->name} — {$svc->price}₽";
                                }
                                $set('description', implode("\n", $descriptions));
                            }
                        }
                    }),
                Forms\Components\Select::make('billing_period_id')
                    ->label('Период')
                    ->relationship('billingPeriod', 'month')
                    ->required(),
                Forms\Components\TextInput::make('base_amount')
                    ->label('Базовая сумма')
                    ->numeric()
                    ->suffix('₽')
                    ->required(),
                Forms\Components\TextInput::make('extra_services_amount')
                    ->label('Доп. услуги')
                    ->numeric()
                    ->suffix('₽')
                    ->default(0),
                Forms\Components\Textarea::make('description')
                    ->label('Детализация')
                    ->rows(3)
                    ->columnSpanFull(),
                Forms\Components\Select::make('status')
                    ->label('Статус')
                    ->options([
                        'pending' => 'Ожидает',
                        'paid' => 'Оплачено',
                        'overdue' => 'Просрочено',
                    ])
                    ->required()
                    ->default('pending'),
                Forms\Components\DatePicker::make('due_date')
                    ->label('Срок оплаты')
                    ->required(),
                Forms\Components\DateTimePicker::make('paid_at')
                    ->label('Дата оплаты'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('№')
                    ->formatStateUsing(fn($state) => 'INV-' . str_pad($state, 5, '0', STR_PAD_LEFT))
                    ->sortable(),
                Tables\Columns\TextColumn::make('child.first_name')
                    ->label('Ребёнок')
                    ->formatStateUsing(function ($record) {
                        return trim(($record->child?->first_name ?? '') . ' ' . ($record->child?->last_name ?? ''));
                    })
                    ->searchable(['children.first_name', 'children.last_name']),
                Tables\Columns\TextColumn::make('child.parent_name')
                    ->label('Родитель')
                    ->searchable(),
                Tables\Columns\TextColumn::make('base_amount')
                    ->label('Основная')
                    ->money('RUB')
                    ->sortable(),
                Tables\Columns\TextColumn::make('extra_services_amount')
                    ->label('Доп. услуги')
                    ->money('RUB')
                    ->color('warning'),
                Tables\Columns\TextColumn::make('total_amount')
                    ->label('Итого')
                    ->getStateUsing(fn($record) => $record->total_amount)
                    ->money('RUB')
                    ->weight('bold')
                    ->color('success'),
                Tables\Columns\TextColumn::make('due_date')
                    ->label('Срок')
                    ->date('d.m.Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->label('Статус')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'paid' => 'success',
                        'pending' => 'warning',
                        'overdue' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'pending' => 'Ожидает',
                        'paid' => 'Оплачено',
                        'overdue' => 'Просрочено',
                        default => $state,
                    }),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Статус')
                    ->options([
                        'pending' => 'Ожидает',
                        'paid' => 'Оплачено',
                        'overdue' => 'Просрочено',
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\Action::make('markPaid')
                    ->label('Оплачено')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn($record) => $record->status !== 'paid')
                    ->action(function ($record) {
                        $record->update([
                            'status' => 'paid',
                            'paid_at' => now(),
                        ]);
                        Notification::make()
                            ->title('✅ Платеж отмечен как оплаченный')
                            ->success()
                            ->send();
                    }),
            ])
            ->headerActions([
                Tables\Actions\Action::make('generateCharges')
                    ->label('📋 Сформировать платежи')
                    ->color('primary')
                    ->form([
                        Forms\Components\Select::make('billing_period_id')
                            ->label('Период')
                            ->options(BillingPeriod::pluck('month', 'id'))
                            ->required(),
                        Forms\Components\DatePicker::make('due_date')
                            ->label('Срок оплаты')
                            ->required()
                            ->default(now()->endOfMonth()),
                    ])
                    ->action(function (array $data) {
                        $count = 0;
                        $enrollments = Enrollment::with(['child.extraServices' => fn($q) => $q->where('status', 'active'), 'group'])
                            ->where('status', 'active')
                            ->get();

                        foreach ($enrollments as $enrollment) {
                            $child = $enrollment->child;
                            if (!$child)
                                continue;

                            // Skip if already has a charge for this period
                            $exists = MonthlyCharge::where('child_id', $child->id)
                                ->where('billing_period_id', $data['billing_period_id'])
                                ->exists();
                            if ($exists)
                                continue;

                            $basePrice = $enrollment->actual_price ?? $enrollment->group?->monthly_price ?? 0;
                            $extraTotal = $child->extraServices->sum('price');

                            $descriptions = [];
                            if ($enrollment->group) {
                                $descriptions[] = "Группа: {$enrollment->group->name} — {$basePrice}₽";
                            }
                            foreach ($child->extraServices as $svc) {
                                $descriptions[] = "{$svc->product->name} — {$svc->price}₽";
                            }

                            MonthlyCharge::create([
                                'organization_id' => $enrollment->organization_id,
                                'child_id' => $child->id,
                                'group_id' => $enrollment->group_id,
                                'billing_period_id' => $data['billing_period_id'],
                                'base_amount' => $basePrice,
                                'final_amount' => $basePrice + $extraTotal,
                                'extra_services_amount' => $extraTotal,
                                'description' => implode("\n", $descriptions),
                                'status' => 'pending',
                                'due_date' => $data['due_date'],
                            ]);
                            $count++;
                        }

                        Notification::make()
                            ->title("📋 Сформировано платежей: {$count}")
                            ->success()
                            ->send();
                    }),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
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
