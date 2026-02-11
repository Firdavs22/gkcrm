@php
    $statusDots = [
        'new' => 'bg-gray-400',
        'contact' => 'bg-blue-500',
        'excursion' => 'bg-yellow-500',
        'meeting' => 'bg-orange-500',
        'contract' => 'bg-green-500',
        'later' => 'bg-gray-400',
        'lost' => 'bg-red-500',
    ];
    $dotClass = $statusDots[$status['id']] ?? 'bg-gray-400';
    $recordCount = count($status['records'] ?? []);
@endphp

<div class="mb-2 px-3 py-2 flex items-center justify-between bg-white dark:bg-gray-800 rounded-lg shadow-sm">
    <div class="flex items-center gap-2">
        <span class="w-3 h-3 rounded-full {{ $dotClass }}"></span>
        <span class="font-semibold text-gray-800 dark:text-white">{{ $status['title'] }}</span>
    </div>
    <span
        class="px-2 py-0.5 text-xs font-bold rounded-full bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300">
        {{ $recordCount }}
    </span>
</div>