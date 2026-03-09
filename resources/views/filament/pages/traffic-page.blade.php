<x-filament-panels::page>
    @include('filament.partials.kindergarten-theme')

    <div class="kg-page kg-overflow-safe flex flex-col gap-6">
        <header class="kg-overflow-safe flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4">
            <div class="min-w-0">
                <h2 class="text-2xl font-black tracking-tight text-[var(--kg-text-main)] dark:text-white">Аналитика трафика</h2>
                <p class="kg-muted text-sm mt-1 kg-break-words">Источники, рекламные кампании и конверсия лидов по периодам.</p>
            </div>

            <div class="inline-flex flex-wrap gap-1 p-1 rounded-xl bg-gray-100 dark:bg-gray-800 border border-gray-200 dark:border-gray-700">
                <button wire:click="$set('period', 'all')"
                    class="px-3 py-1.5 rounded-lg text-sm font-semibold transition {{ $period === 'all' ? 'bg-white dark:bg-gray-700 text-[var(--kg-primary-dark)] shadow-sm' : 'text-gray-500 hover:text-gray-700 dark:hover:text-gray-300' }}">
                    Всё время
                </button>
                <button wire:click="$set('period', 'month')"
                    class="px-3 py-1.5 rounded-lg text-sm font-semibold transition {{ $period === 'month' ? 'bg-white dark:bg-gray-700 text-[var(--kg-primary-dark)] shadow-sm' : 'text-gray-500 hover:text-gray-700 dark:hover:text-gray-300' }}">
                    Этот месяц
                </button>
                <button wire:click="$set('period', 'week')"
                    class="px-3 py-1.5 rounded-lg text-sm font-semibold transition {{ $period === 'week' ? 'bg-white dark:bg-gray-700 text-[var(--kg-primary-dark)] shadow-sm' : 'text-gray-500 hover:text-gray-700 dark:hover:text-gray-300' }}">
                    Эта неделя
                </button>
            </div>
        </header>

        <section>
            <h3 class="text-lg font-bold text-[var(--kg-text-main)] dark:text-white mb-3">Источники трафика</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
                @forelse($this->sources as $source)
                    @php
                        $convRate = $source->lead_count > 0 ? round(($source->won_count / $source->lead_count) * 100) : 0;
                    @endphp
                    <article class="kg-card p-4">
                        <div class="flex items-start justify-between mb-3 gap-2">
                            <span class="text-sm font-semibold text-[var(--kg-text-main)] dark:text-white kg-break-words">{{ $source->source_name }}</span>
                            <span class="text-2xl font-bold text-[var(--kg-text-main)] dark:text-white flex-shrink-0">{{ $source->lead_count }}</span>
                        </div>

                        <div class="flex items-center justify-between text-xs kg-muted">
                            <span>Лидов</span>
                            <span class="text-green-600 dark:text-green-400">{{ $source->won_count }} выиграно</span>
                        </div>

                        <div class="mt-2 h-1.5 rounded-full bg-gray-200 dark:bg-gray-700 overflow-hidden">
                            <div class="h-full rounded-full bg-[var(--kg-primary-dark)]" style="width: {{ $convRate }}%"></div>
                        </div>

                        <div class="mt-2 text-xs font-semibold text-gray-500 dark:text-gray-400">Конверсия {{ $convRate }}%</div>
                    </article>
                @empty
                    <div class="kg-card p-8 text-center text-gray-400 sm:col-span-2 xl:col-span-4">
                        Нет данных о трафике.
                    </div>
                @endforelse
            </div>
        </section>

        <section class="kg-card p-4 flex items-center justify-between gap-4">
            <span class="font-medium text-[var(--kg-text-main)] dark:text-white">Всего лидов</span>
            <span class="text-2xl font-bold text-[var(--kg-primary-dark)]">{{ $this->totalLeads }}</span>
        </section>

        <section class="kg-card overflow-hidden">
            <div class="px-5 sm:px-6 py-4 border-b border-gray-100 dark:border-gray-800">
                <h3 class="text-lg font-bold text-[var(--kg-text-main)] dark:text-white">Рекламные кампании</h3>
            </div>

            <div class="md:hidden flex flex-col gap-3 p-4">
                @forelse($this->campaigns as $campaign)
                    @php
                        $convRate = $campaign->lead_count > 0 ? round(($campaign->won_count / $campaign->lead_count) * 100) : 0;
                    @endphp
                    <article class="rounded-xl border border-gray-100 dark:border-gray-800 p-4 bg-white/70 dark:bg-gray-900/30">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <p class="text-xs text-gray-400 uppercase tracking-wide">Источник</p>
                                <p class="text-sm font-semibold text-[var(--kg-text-main)] dark:text-white kg-break-words">{{ $campaign->source }}</p>
                            </div>
                            <span class="text-sm font-bold text-[var(--kg-text-main)] dark:text-white">{{ $campaign->lead_count }} лидов</span>
                        </div>

                        <div class="mt-3 grid grid-cols-1 gap-1.5 text-sm text-gray-600 dark:text-gray-300">
                            <p class="kg-break-words"><span class="text-gray-400">Кампания:</span> {{ $campaign->campaign }}</p>
                            <p class="kg-break-words"><span class="text-gray-400">Канал:</span> {{ $campaign->medium }}</p>
                            <p><span class="text-gray-400">Выиграно:</span> <span class="text-green-600 dark:text-green-400 font-medium">{{ $campaign->won_count }}</span></p>
                            <p><span class="text-gray-400">Потеряно:</span> <span class="text-red-500 dark:text-red-400 font-medium">{{ $campaign->lost_count }}</span></p>
                        </div>

                        <div class="mt-3 flex items-center gap-2">
                            <div class="h-1.5 flex-1 rounded-full bg-gray-200 dark:bg-gray-700 overflow-hidden">
                                <div class="h-full rounded-full {{ $convRate > 30 ? 'bg-green-500' : ($convRate > 10 ? 'bg-yellow-500' : 'bg-red-400') }}"
                                    style="width: {{ $convRate }}%"></div>
                            </div>
                            <span class="text-xs font-semibold text-gray-600 dark:text-gray-300">{{ $convRate }}%</span>
                        </div>
                    </article>
                @empty
                    <div class="px-4 py-8 text-center text-gray-400">Нет данных о кампаниях.</div>
                @endforelse
            </div>

            <div class="hidden md:block kg-table-wrap kg-scroll">
                <table class="w-full text-left text-sm table-auto">
                    <thead class="border-b border-gray-100 dark:border-gray-800">
                        <tr>
                            <th class="px-6 py-3 kg-table-head">Источник</th>
                            <th class="px-6 py-3 kg-table-head">Кампания</th>
                            <th class="px-6 py-3 kg-table-head">Канал</th>
                            <th class="px-6 py-3 kg-table-head text-center">Лидов</th>
                            <th class="px-6 py-3 kg-table-head text-center">Выиграно</th>
                            <th class="px-6 py-3 kg-table-head text-center">Потеряно</th>
                            <th class="px-6 py-3 kg-table-head">Конверсия</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($this->campaigns as $campaign)
                            @php
                                $convRate = $campaign->lead_count > 0 ? round(($campaign->won_count / $campaign->lead_count) * 100) : 0;
                            @endphp
                            <tr class="border-b border-gray-100 dark:border-gray-800 hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors">
                                <td class="px-6 py-3">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold {{ $campaign->source === 'Неизвестно' ? 'bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-300' : 'bg-green-50 text-green-700 dark:bg-green-900/25 dark:text-green-300' }}">
                                        {{ $campaign->source }}
                                    </span>
                                </td>
                                <td class="px-6 py-3 font-medium text-[var(--kg-text-main)] dark:text-white kg-break-words">{{ $campaign->campaign }}</td>
                                <td class="px-6 py-3 text-gray-600 dark:text-gray-300 kg-break-words">{{ $campaign->medium }}</td>
                                <td class="px-6 py-3 text-center font-semibold text-[var(--kg-text-main)] dark:text-white">{{ $campaign->lead_count }}</td>
                                <td class="px-6 py-3 text-center text-green-600 dark:text-green-400 font-semibold">{{ $campaign->won_count }}</td>
                                <td class="px-6 py-3 text-center text-red-500 dark:text-red-400 font-semibold">{{ $campaign->lost_count }}</td>
                                <td class="px-6 py-3">
                                    <div class="flex items-center gap-2">
                                        <div class="h-1.5 w-20 rounded-full bg-gray-200 dark:bg-gray-700 overflow-hidden">
                                            <div class="h-full rounded-full {{ $convRate > 30 ? 'bg-green-500' : ($convRate > 10 ? 'bg-yellow-500' : 'bg-red-400') }}"
                                                style="width: {{ $convRate }}%"></div>
                                        </div>
                                        <span class="text-xs font-semibold text-gray-600 dark:text-gray-300">{{ $convRate }}%</span>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-8 text-center text-gray-400">
                                    Нет данных о кампаниях.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</x-filament-panels::page>
