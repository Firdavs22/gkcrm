<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Illuminate\Support\Facades\DB;

class SystemInfoPage extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-server-stack';
    protected static ?string $title = 'Система';
    protected static ?string $navigationLabel = 'Система';
    protected static ?string $navigationGroup = 'Администрирование';
    protected static ?int $navigationSort = 3;
    protected static string $view = 'filament.pages.system-info';

    public static function canAccess(): bool
    {
        return auth()->user()?->role === 'admin';
    }

    public function getViewData(): array
    {
        return [
            'environment' => [
                'APP_ENV' => config('app.env'),
                'APP_DEBUG' => config('app.debug') ? '✅ Включен' : '❌ Выключен',
                'PHP' => phpversion(),
                'Laravel' => app()->version(),
                'DB' => config('database.default'),
                'Cache' => config('cache.default'),
                'Queue' => config('queue.default'),
                'Session' => config('session.driver'),
            ],
            'integrations' => [
                'Telegram Bot' => config('services.telegram.bot_token') ? '✅ Настроен' : '❌ Не настроен',
                'MAX Bot' => config('services.max.bot_token') ? '✅ Настроен' : '❌ Не настроен',
                'Mango Office' => config('services.mango.api_key') ? '✅ Настроен' : '❌ Не настроен',
            ],
            'stats' => [
                'Пользователей' => \App\Models\User::count(),
                'Контактов' => \App\Models\Contact::count(),
                'Лидов' => \App\Models\Lead::count(),
                'Детей' => \App\Models\Child::count(),
                'Организаций' => \App\Models\Organization::count(),
            ],
            'tokens' => auth()->user()->tokens ?? collect(),
        ];
    }
}
