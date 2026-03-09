@php
    $statusLabel = match ($child->status) {
        'enrolled' => 'Зачислен',
        'paused' => 'Пауза',
        'left' => 'Выбыл',
        'lead_child' => 'Лид',
        default => $child->status,
    };

    $statusClass = match ($child->status) {
        'enrolled' => 'bg-green-50 text-green-700 border-green-200',
        'paused' => 'bg-amber-50 text-amber-700 border-amber-200',
        'left' => 'bg-red-50 text-red-700 border-red-200',
        default => 'bg-slate-100 text-slate-700 border-slate-200',
    };

    $age = $child->birthdate ? \Carbon\Carbon::parse($child->birthdate)->age . ' лет' : '—';
@endphp

<div class="space-y-4">
    <div class="rounded-xl border border-slate-200 bg-white p-4">
        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">
            <div class="min-w-0">
                <h3 class="text-lg font-semibold text-slate-900 truncate">
                    {{ $child->first_name }} {{ $child->last_name }}
                </h3>
                <p class="text-sm text-slate-500">
                    Возраст: {{ $age }} • Дата рождения: {{ $child->birthdate?->format('d.m.Y') ?: '—' }}
                </p>
            </div>
            <span class="inline-flex items-center rounded-full border px-3 py-1 text-xs font-semibold {{ $statusClass }}">
                {{ $statusLabel }}
            </span>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="rounded-xl border border-slate-200 bg-white p-4">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500 mb-2">Родитель</p>
            <p class="text-base font-semibold text-slate-900">{{ $child->parent_name ?: 'Не указано' }}</p>
            <div class="mt-2 space-y-1 text-sm text-slate-600">
                <p>{{ $child->parent_phone ?: 'Телефон не указан' }}</p>
                <p>{{ $child->parent_email ?: 'Email не указан' }}</p>
            </div>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-4">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500 mb-2">Экстренный контакт</p>
            <p class="text-base font-semibold text-slate-900">{{ $child->emergency_contact_name ?: 'Не указан' }}</p>
            <div class="mt-2 space-y-1 text-sm text-slate-600">
                <p>{{ $child->emergency_contact_phone ?: 'Телефон не указан' }}</p>
                <p>{{ $child->address ?: 'Адрес не указан' }}</p>
            </div>
        </div>
    </div>

    <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm">
            <div>
                <span class="text-slate-500">Текущая стоимость:</span>
                <span class="font-semibold text-slate-900">
                    {{ $enrollment->actual_price ? number_format($enrollment->actual_price, 0, ',', ' ') . ' ₽' : '—' }}
                </span>
            </div>
            <div>
                <span class="text-slate-500">Дата зачисления:</span>
                <span class="font-semibold text-slate-900">
                    {{ $enrollment->start_date?->format('d.m.Y') ?: '—' }}
                </span>
            </div>
        </div>
    </div>
</div>
