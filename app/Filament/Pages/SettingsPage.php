<?php

namespace App\Filament\Pages;

use App\Models\Organization;
use Filament\Actions\Action;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Log;

class SettingsPage extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';
    protected static ?string $title = 'Настройки организации';
    protected static ?string $navigationLabel = 'Общие настройки';
    protected static ?string $navigationGroup = 'Администрирование';
    protected static ?int $navigationSort = 1;
    protected static string $view = 'filament.pages.settings-page';

    public static function canAccess(): bool
    {
        return auth()->user()?->role === 'admin';
    }

    public ?array $data = [];

    public function mount(): void
    {
        $organization = Organization::first();
        if ($organization) {
            $billingRules = $organization->settings['billing_rules'] ?? [];

            $this->form->fill([
                'name' => $organization->name,
                'logo' => $organization->branding['logo'] ?? null,
                'description' => $organization->branding['description'] ?? '',
                'email' => $organization->contacts['email'] ?? '',
                'phone' => $organization->contacts['phone'] ?? '',
                'website' => $organization->contacts['website'] ?? '',
                'address' => $organization->contacts['address'] ?? '',
                'integrations' => $organization->settings['integrations'] ?? [],
                // Billing rules
                'billing_enabled' => $billingRules['enabled'] ?? true,
                'sick_deduction_type' => $billingRules['sick_deduction_type'] ?? 'fixed',
                'sick_deduction_amount' => $billingRules['sick_deduction_amount'] ?? 400,
                'vacation_deduction_percent' => $billingRules['vacation_deduction_percent'] ?? 50,
                'applies_to_kindergarten' => $billingRules['applies_to_kindergarten'] ?? true,
                'applies_to_center' => $billingRules['applies_to_center'] ?? false,
            ]);
        }
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Основная информация')
                    ->schema([
                        TextInput::make('name')
                            ->label('Название организации')
                            ->required(),
                        \Filament\Forms\Components\FileUpload::make('logo')
                            ->label('Логотип (в боковом меню)')
                            ->image()
                            ->directory('logos')
                            ->visibility('public'),
                        Textarea::make('description')
                            ->label('Описание')
                            ->columnSpanFull(),
                    ])->columns(2),

                Section::make('Контакты')
                    ->schema([
                        TextInput::make('email')
                            ->email(),
                        TextInput::make('phone')
                            ->tel(),
                        TextInput::make('website')
                            ->url(),
                        Textarea::make('address')
                            ->label('Адрес')
                            ->columnSpanFull(),
                    ])->columns(2),

                Section::make('Правила расчёта оплаты')
                    ->description('Настройки вычетов за больничные и отпуск')
                    ->schema([
                        Toggle::make('billing_enabled')
                            ->label('Включить правила расчёта')
                            ->default(true)
                            ->columnSpanFull(),

                        \Filament\Forms\Components\Grid::make(2)
                            ->schema([
                                Section::make('Болезнь ребёнка')
                                    ->schema([
                                        Select::make('sick_deduction_type')
                                            ->label('Тип вычета')
                                            ->options([
                                                'fixed' => 'Фиксированная сумма за день',
                                                'percent' => 'Процент от стоимости',
                                            ])
                                            ->default('fixed'),
                                        TextInput::make('sick_deduction_amount')
                                            ->label('Сумма вычета за день болезни (₽)')
                                            ->numeric()
                                            ->suffix('₽')
                                            ->default(400)
                                            ->helperText('Например: 400₽ за каждый день болезни'),
                                    ]),

                                Section::make('Отпуск ребёнка')
                                    ->schema([
                                        TextInput::make('vacation_deduction_percent')
                                            ->label('Вычет за отпуск')
                                            ->numeric()
                                            ->suffix('%')
                                            ->default(50)
                                            ->helperText('Процент от дневной стоимости'),
                                    ]),
                            ]),

                        Section::make('Применять правила к:')
                            ->schema([
                                Toggle::make('applies_to_kindergarten')
                                    ->label('🏠 Детский сад')
                                    ->default(true)
                                    ->helperText('Правила вычетов применяются'),
                                Toggle::make('applies_to_center')
                                    ->label('🎯 Глобоцентр')
                                    ->default(false)
                                    ->helperText('Правила вычетов НЕ применяются'),
                            ])->columns(2),
                    ])->collapsible(),

                Section::make('Интеграции')
                    ->description('Ключи API и настройки сторонних сервисов')
                    ->schema([
                        \Filament\Forms\Components\KeyValue::make('integrations')
                            ->label('Настройки интеграций')
                            ->keyLabel('Сервис (напр. Telegram, Tilda)')
                            ->valueLabel('API Ключ / Токен')
                            ->addable()
                            ->deletable(),
                    ])->collapsible()->collapsed(),
            ])
            ->statePath('data');
    }

    public function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('Сохранить изменения')
                ->submit('save'),
        ];
    }

    public function save(): void
    {
        $data = $this->form->getState();
        $organization = Organization::first();

        if ($organization) {
            $organization->update([
                'name' => $data['name'],
                'branding' => array_merge($organization->branding ?? [], [
                    'logo' => $data['logo'],
                    'description' => $data['description'],
                ]),
                'contacts' => array_merge($organization->contacts ?? [], [
                    'email' => $data['email'],
                    'phone' => $data['phone'],
                    'website' => $data['website'],
                    'address' => $data['address'],
                ]),
                'settings' => array_merge($organization->settings ?? [], [
                    'integrations' => $data['integrations'],
                    'billing_rules' => [
                        'enabled' => $data['billing_enabled'],
                        'sick_deduction_type' => $data['sick_deduction_type'],
                        'sick_deduction_amount' => $data['sick_deduction_amount'],
                        'vacation_deduction_percent' => $data['vacation_deduction_percent'],
                        'applies_to_kindergarten' => $data['applies_to_kindergarten'],
                        'applies_to_center' => $data['applies_to_center'],
                    ],
                ]),
            ]);

            Notification::make()
                ->title('Настройки сохранены')
                ->success()
                ->send();

            $this->redirect(static::getUrl());
        }
    }
}
