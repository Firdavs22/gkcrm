@php
    use Carbon\Carbon;
    
    $parentName = $record->parent_name ?: 'Родитель';
    $childName = $record->child_name ?: $parentName;
    
    // Calculate child age
    $birthdate = $record->child_birthdate ?? $record->birth_date;
    $childAge = null;
    if ($birthdate) {
        $years = Carbon::parse($birthdate)->age;
        $lastDigit = $years % 10;
        $lastTwoDigits = $years % 100;
        if ($lastTwoDigits >= 11 && $lastTwoDigits <= 14) {
            $childAge = "{$years} лет";
        } else {
            $childAge = match ($lastDigit) {
                1 => "{$years} год",
                2, 3, 4 => "{$years} года",
                default => "{$years} лет",
            };
        }
    }
    
    // Get last activity
    $lastActivity = $record->activities()->latest()->first();
    $activityText = $lastActivity ? $lastActivity->description : 'Лид создан';
    $activityTime = $lastActivity ? $lastActivity->created_at : $record->created_at;
    
    // Activity type icons
    $activityIcons = [
        'call' => '📞',
        'message' => '💬',
        'meeting' => '🤝',
        'visit' => '🏠',
        'note' => '📝',
        'created' => '✨',
        'status_changed' => '🔄',
        'product_selected' => '🛍️',
        'enrolled' => '🎓',
    ];
    $activityIcon = $lastActivity ? ($activityIcons[$lastActivity->type] ?? '📌') : '✨';
    
    // Status labels and colors
    $statusLabels = [
        'new' => 'Новый',
        'contact' => 'Общение',
        'excursion' => 'Экскурсия',
        'meeting' => 'Встреча',
        'contract' => 'Договор',
        'later' => 'Позже',
        'lost' => 'Отказ',
    ];
    
    $statusColors = [
        'new' => 'bg-green-500 text-white',
        'contact' => 'bg-blue-500 text-white',
        'excursion' => 'bg-orange-500 text-white',
        'meeting' => 'bg-purple-500 text-white',
        'contract' => 'bg-emerald-500 text-white',
        'later' => 'bg-gray-500 text-white',
        'lost' => 'bg-red-500 text-white',
    ];
@endphp

<div 
    id="{{ $record->getKey() }}" 
    wire:click="recordClicked('{{ $record->getKey() }}', {{ @json_encode($record) }})"
    class="record bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 hover:shadow-lg transition-all duration-200 cursor-pointer p-4"
>
    {{-- Header: Avatar + Name + Status Badge --}}
    <div class="flex items-start gap-3 mb-3">
        {{-- Avatar --}}
        <div class="h-11 w-11 rounded-full bg-gradient-to-br from-green-100 to-green-200 border-2 border-green-400 flex items-center justify-center flex-shrink-0">
            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
            </svg>
        </div>
        
        {{-- Name + Parent --}}
        <div class="flex-1 min-w-0">
            <div class="font-bold text-gray-900 dark:text-white text-base truncate">
                {{ $childName }}
            </div>
            <div class="text-sm text-gray-400 dark:text-gray-500 truncate">
                {{ $parentName }}
            </div>
        </div>
        
        {{-- Status Badge --}}
        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold {{ $statusColors[$record->status] ?? 'bg-gray-500 text-white' }}">
            {{ $statusLabels[$record->status] ?? $record->status }}
        </span>
    </div>
    
    {{-- Info Rows --}}
    <div class="space-y-1.5 mb-3 text-sm">
        {{-- Phone --}}
        @if($record->phone)
            <div class="flex items-center gap-2.5 text-gray-600 dark:text-gray-300">
                <span class="text-gray-400">📞</span>
                <span>{{ $record->phone }}</span>
            </div>
        @endif
        
        {{-- Age --}}
        @if($childAge)
            <div class="flex items-center gap-2.5 text-gray-600 dark:text-gray-300">
                <span class="text-gray-400">👶</span>
                <span>{{ $childAge }}</span>
            </div>
        @endif
        
        {{-- Date --}}
        <div class="flex items-center gap-2.5 text-gray-600 dark:text-gray-300">
            <span class="text-gray-400">📅</span>
            <span>{{ $birthdate ? Carbon::parse($birthdate)->format('d.m.Y') : $record->created_at->format('d.m.Y') }}</span>
        </div>
    </div>
    
    {{-- Last Activity --}}
    <div class="mb-3 p-2 bg-gray-50 dark:bg-gray-700/50 rounded-lg">
        <div class="flex items-center gap-2 text-xs">
            <span>{{ $activityIcon }}</span>
            <span class="text-gray-600 dark:text-gray-300 truncate flex-1">{{ Str::limit($activityText, 30) }}</span>
            <span class="text-gray-400 whitespace-nowrap">{{ $activityTime->diffForHumans(short: true) }}</span>
        </div>
    </div>
    
    {{-- Action Buttons --}}
    <div class="flex items-center gap-1.5 pt-2 border-t border-gray-100 dark:border-gray-700">
        {{-- Далее --}}
        <button 
            wire:click.stop
            class="flex-1 px-3 py-1.5 text-sm font-medium text-gray-700 bg-white border border-gray-200 hover:bg-gray-50 rounded-lg transition dark:bg-gray-700 dark:text-gray-200 dark:border-gray-600"
        >
            Далее
        </button>
        
        {{-- Bell --}}
        <button 
            wire:click.stop
            class="p-1.5 text-gray-500 bg-white border border-gray-200 hover:bg-orange-50 hover:text-orange-500 rounded-lg transition dark:bg-gray-700 dark:border-gray-600"
            title="Напоминание"
        >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
            </svg>
        </button>
        
        {{-- Plus --}}
        <button 
            wire:click.stop
            class="p-1.5 text-gray-500 bg-white border border-gray-200 hover:bg-blue-50 hover:text-blue-500 rounded-lg transition dark:bg-gray-700 dark:border-gray-600"
            title="Добавить активность"
        >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
        </button>
        
        {{-- Delete --}}
        <button 
            wire:click.stop
            class="p-1.5 text-gray-500 bg-white border border-gray-200 hover:bg-red-50 hover:text-red-500 rounded-lg transition dark:bg-gray-700 dark:border-gray-600"
            title="Удалить"
        >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
            </svg>
        </button>
    </div>
</div>