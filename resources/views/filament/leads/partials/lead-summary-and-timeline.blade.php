@php
    /** @var \App\Models\Lead $lead */
    $timelineKeyPrefix = $timelineKeyPrefix ?? 'lead-timeline';
    $leadName = $lead->child_name ?: 'Ребёнок';
    $parentName = $lead->parent_name ?: 'Родитель';
    $birthdate = $lead->child_birthdate ?? $lead->birth_date;
    $statusLabels = [
        'new' => 'Новый',
        'contact' => 'Общение',
        'excursion' => 'Экскурсия',
        'meeting' => 'Встреча',
        'contract' => 'Договор',
        'later' => 'Связаться позже',
        'lost' => 'Отказ',
        'won' => 'Оплачен',
    ];
    $statusClasses = [
        'new' => 'bg-blue-50 text-blue-700 border-blue-200',
        'contact' => 'bg-amber-50 text-amber-700 border-amber-200',
        'excursion' => 'bg-purple-50 text-purple-700 border-purple-200',
        'meeting' => 'bg-orange-50 text-orange-700 border-orange-200',
        'contract' => 'bg-green-50 text-green-700 border-green-200',
        'later' => 'bg-slate-100 text-slate-700 border-slate-200',
        'lost' => 'bg-red-50 text-red-700 border-red-200',
        'won' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
    ];
    $statusLabel = $statusLabels[$lead->status] ?? $lead->status;
    $statusClass = $statusClasses[$lead->status] ?? 'bg-slate-100 text-slate-700 border-slate-200';
    $avatarLetter = \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($leadName, 0, 1));
@endphp

<div class="kg-page kg-lead-view kg-overflow-safe space-y-6">
    <section class="kg-card p-4 sm:p-6">
        <div class="flex flex-col lg:flex-row lg:items-start gap-4">
            <div class="flex items-center gap-4 min-w-0">
                <div
                    class="h-14 w-14 rounded-full bg-[var(--kg-primary-soft)] text-[var(--kg-primary-dark)] flex items-center justify-center font-bold text-lg ring-2 ring-white shadow">
                    {{ $avatarLetter }}
                </div>
                <div class="min-w-0">
                    <h1 class="text-xl font-bold text-gray-900 dark:text-white kg-break-words">{{ $leadName }}</h1>
                    <p class="text-sm text-gray-500 kg-break-words">{{ $parentName }} • ID #{{ $lead->id }}</p>
                </div>
            </div>

            <div class="flex flex-wrap gap-2 lg:ml-auto">
                <span class="inline-flex items-center rounded-full border px-3 py-1 text-xs font-semibold {{ $statusClass }}">
                    {{ $statusLabel }}
                </span>
                @if($lead->desiredProduct)
                    <span
                        class="inline-flex items-center rounded-full border border-violet-200 bg-violet-50 px-3 py-1 text-xs font-semibold text-violet-700">
                        {{ $lead->desiredProduct->name }}
                    </span>
                @endif
                @if($lead->desiredGroup)
                    <span
                        class="inline-flex items-center rounded-full border border-cyan-200 bg-cyan-50 px-3 py-1 text-xs font-semibold text-cyan-700">
                        {{ $lead->desiredGroup->name }}
                    </span>
                @endif
            </div>
        </div>
    </section>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <aside class="lg:col-span-4 space-y-4">
            <section class="kg-card p-4 sm:p-5">
                <h2 class="text-sm font-semibold tracking-wide text-gray-500 uppercase mb-4">Контакты</h2>
                <div class="space-y-3 text-sm">
                    <div class="flex items-start gap-2">
                        <x-heroicon-m-user class="w-4 h-4 text-gray-400 mt-0.5" />
                        <div class="min-w-0">
                            <div class="text-xs text-gray-500">Родитель</div>
                            <div class="font-medium text-gray-900 dark:text-white kg-break-words">{{ $parentName }}</div>
                        </div>
                    </div>

                    <div class="flex items-start gap-2">
                        <x-heroicon-m-phone class="w-4 h-4 text-gray-400 mt-0.5" />
                        <div class="min-w-0">
                            <div class="text-xs text-gray-500">Телефон</div>
                            @if($lead->phone)
                                <a href="tel:{{ preg_replace('/\s+/', '', $lead->phone) }}"
                                    class="font-medium text-[var(--kg-primary-dark)] hover:underline kg-break-words">
                                    {{ $lead->phone }}
                                </a>
                            @else
                                <div class="font-medium text-gray-900 dark:text-white">—</div>
                            @endif
                        </div>
                    </div>

                    <div class="flex items-start gap-2">
                        <x-heroicon-m-envelope class="w-4 h-4 text-gray-400 mt-0.5" />
                        <div class="min-w-0">
                            <div class="text-xs text-gray-500">Email</div>
                            @if($lead->email)
                                <a href="mailto:{{ $lead->email }}"
                                    class="font-medium text-[var(--kg-primary-dark)] hover:underline kg-break-words">
                                    {{ $lead->email }}
                                </a>
                            @else
                                <div class="font-medium text-gray-900 dark:text-white">—</div>
                            @endif
                        </div>
                    </div>
                </div>
            </section>

            <section class="kg-card p-4 sm:p-5">
                <h2 class="text-sm font-semibold tracking-wide text-gray-500 uppercase mb-4">Данные лида</h2>
                <dl class="space-y-3 text-sm">
                    <div class="flex items-start justify-between gap-3">
                        <dt class="text-gray-500">Ребёнок</dt>
                        <dd class="font-medium text-gray-900 dark:text-white text-right kg-break-words">{{ $leadName }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-3">
                        <dt class="text-gray-500">Возраст</dt>
                        <dd class="font-medium text-gray-900 dark:text-white text-right">{{ $lead->child_age ?: '—' }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-3">
                        <dt class="text-gray-500">Дата рождения</dt>
                        <dd class="font-medium text-gray-900 dark:text-white text-right">{{ $birthdate ? $birthdate->format('d.m.Y') : '—' }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-3">
                        <dt class="text-gray-500">Источник</dt>
                        <dd class="font-medium text-gray-900 dark:text-white text-right kg-break-words">{{ $lead->source ?: 'Не указан' }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-3">
                        <dt class="text-gray-500">Ответственный</dt>
                        <dd class="font-medium text-gray-900 dark:text-white text-right kg-break-words">
                            {{ $lead->assignee?->name ?: 'Не назначен' }}
                        </dd>
                    </div>
                    <div class="flex items-start justify-between gap-3">
                        <dt class="text-gray-500">Следующий контакт</dt>
                        <dd class="font-medium text-gray-900 dark:text-white text-right">
                            {{ $lead->next_task_at?->format('d.m.Y H:i') ?: 'Не назначен' }}
                        </dd>
                    </div>
                    <div class="flex items-start justify-between gap-3">
                        <dt class="text-gray-500">Создан</dt>
                        <dd class="font-medium text-gray-900 dark:text-white text-right">{{ $lead->created_at?->format('d.m.Y H:i') }}</dd>
                    </div>
                </dl>
            </section>
        </aside>

        <section class="lg:col-span-8 min-w-0">
            <livewire:lead-timeline :lead="$lead" :wire:key="$timelineKeyPrefix . '-' . $lead->id" />
        </section>
    </div>
</div>
