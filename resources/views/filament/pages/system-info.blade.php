<x-filament-panels::page>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        {{-- Environment --}}
        <div
            class="fi-section rounded-xl bg-white shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10 p-6">
            <h3 class="text-lg font-semibold text-gray-950 dark:text-white mb-4 flex items-center gap-2">
                <x-heroicon-o-server-stack class="w-5 h-5 text-primary-500" />
                Окружение
            </h3>
            <dl class="space-y-3">
                @foreach($environment as $key => $value)
                    <div
                        class="flex justify-between items-center py-2 border-b border-gray-100 dark:border-gray-800 last:border-0">
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 font-mono">{{ $key }}</dt>
                        <dd class="text-sm text-gray-900 dark:text-white font-mono">
                            {{ is_bool($value) ? ($value ? 'true' : 'false') : $value }}</dd>
                    </div>
                @endforeach
            </dl>
        </div>

        {{-- Integrations --}}
        <div
            class="fi-section rounded-xl bg-white shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10 p-6">
            <h3 class="text-lg font-semibold text-gray-950 dark:text-white mb-4 flex items-center gap-2">
                <x-heroicon-o-link class="w-5 h-5 text-primary-500" />
                Интеграции
            </h3>
            <dl class="space-y-3">
                @foreach($integrations as $name => $status)
                    <div
                        class="flex justify-between items-center py-2 border-b border-gray-100 dark:border-gray-800 last:border-0">
                        <dt class="text-sm font-medium text-gray-700 dark:text-gray-300">{{ $name }}</dt>
                        <dd class="text-sm">{{ $status }}</dd>
                    </div>
                @endforeach
            </dl>
        </div>

        {{-- Database Stats --}}
        <div
            class="fi-section rounded-xl bg-white shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10 p-6">
            <h3 class="text-lg font-semibold text-gray-950 dark:text-white mb-4 flex items-center gap-2">
                <x-heroicon-o-circle-stack class="w-5 h-5 text-primary-500" />
                База данных
            </h3>
            <div class="grid grid-cols-2 gap-4">
                @foreach($stats as $label => $count)
                    <div class="text-center p-3 rounded-lg bg-gray-50 dark:bg-gray-800">
                        <div class="text-2xl font-bold text-primary-600 dark:text-primary-400">{{ number_format($count) }}
                        </div>
                        <div class="text-xs text-gray-500 dark:text-gray-400 mt-1">{{ $label }}</div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- API Tokens --}}
        <div
            class="fi-section rounded-xl bg-white shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10 p-6">
            <h3 class="text-lg font-semibold text-gray-950 dark:text-white mb-4 flex items-center gap-2">
                <x-heroicon-o-key class="w-5 h-5 text-primary-500" />
                API Токены
            </h3>
            @if($tokens->isEmpty())
                <p class="text-sm text-gray-500 dark:text-gray-400">Нет активных токенов.</p>
                <p class="text-xs text-gray-400 mt-2">
                    Создайте через tinker:<br>
                    <code class="bg-gray-100 dark:bg-gray-800 px-2 py-1 rounded text-xs">
                            php artisan tinker<br>
                            User::find({{ auth()->id() }})->createToken('api')
                        </code>
                </p>
            @else
                <div class="space-y-2">
                    @foreach($tokens as $token)
                        <div
                            class="flex justify-between items-center py-2 border-b border-gray-100 dark:border-gray-800 last:border-0">
                            <div>
                                <span class="text-sm font-medium text-gray-700 dark:text-gray-300">{{ $token->name }}</span>
                                <span class="text-xs text-gray-400 ml-2">{{ $token->created_at->format('d.m.Y H:i') }}</span>
                            </div>
                            <span class="text-xs text-gray-400">
                                Последнее использование: {{ $token->last_used_at?->format('d.m.Y H:i') ?? 'никогда' }}
                            </span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-filament-panels::page>