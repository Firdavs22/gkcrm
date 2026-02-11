@props(['status'])

@php
    // Get colors from status (now dynamic from DB)
    $borderColor = $status['color'] ?? '#94a3b8';
    $bgColor = $status['bg_color'] ?? '#f1f5f9';
    $recordCount = count($status['records'] ?? []);
@endphp

<div class="flex-shrink-0 flex flex-col h-full" style="width: 360px; min-width: 360px;">
    {{-- Header with colored dot --}}
    <div class="mb-2 px-3 py-2.5 flex items-center justify-between bg-white rounded-lg shadow-sm"
        style="border: 2px solid {{ $borderColor }};">
        <div class="flex items-center gap-2">
            <span class="w-3 h-3 rounded-full" style="background-color: {{ $borderColor }};"></span>
            <span class="font-semibold text-gray-800 text-sm">{{ $status['title'] }}</span>
        </div>
        <span class="px-2 py-0.5 text-xs font-bold rounded-full bg-gray-100 text-gray-600">
            {{ $recordCount }}
        </span>
    </div>

    {{-- Cards container with colored background and border --}}
    <div data-status-id="{{ $status['id'] }}" class="flex flex-col flex-1 gap-3 p-3 rounded-xl overflow-y-auto"
        style="background-color: {{ $bgColor }}; border: 2px solid {{ $borderColor }}; min-height: 500px;">
        @foreach($status['records'] as $record)
            @include(static::$recordView)
        @endforeach

        @if($status['id'] === 'new')
            <button type="button" wire:click="mountAction('create')"
                class="w-full py-2.5 px-4 border-2 border-dashed border-green-500 rounded-lg text-green-600 hover:bg-green-50 transition flex items-center justify-center gap-2 text-sm font-medium bg-white">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Добавить лида
            </button>
        @endif
    </div>
</div>