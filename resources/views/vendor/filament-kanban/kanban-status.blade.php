@props(['status'])

@php
    $borderColor = $status['color'] ?? '#94a3b8';
    $recordCount = count($status['records'] ?? []);
@endphp

<div class="flex-shrink-0 flex flex-col h-full" style="width: 320px; min-width: 320px;">
    {{-- Column Container --}}
    <div
        style="display: flex; flex-direction: column; height: 100%; border-radius: 1rem; background: #f0f7f2; border: 1px solid #e7f3eb; overflow: hidden;">

        {{-- Column Header --}}
        <div style="padding: 1rem; display: flex; justify-content: space-between; align-items: center; flex-shrink: 0;">
            <h3
                style="font-size: 0.9375rem; font-weight: 700; color: #0d1b12; display: flex; align-items: center; gap: 0.5rem; margin: 0;">
                <span
                    style="width: 8px; height: 8px; border-radius: 50%; background: {{ $borderColor }}; flex-shrink: 0;"></span>
                {{ $status['title'] }}
            </h3>
            <span
                style="background: white; color: #0d1b12; font-size: 0.7rem; font-weight: 700; padding: 0.2rem 0.5rem; border-radius: 0.375rem; box-shadow: 0 1px 2px rgba(0,0,0,0.05);">{{ $recordCount }}</span>
        </div>

        {{-- Cards List (scrollable) --}}
        <div data-status-id="{{ $status['id'] }}" class="kanban-column-scroll"
            style="flex: 1; overflow-y: auto; padding: 0 0.75rem 0.75rem; display: flex; flex-direction: column; gap: 0.75rem; min-height: 200px;">
            @foreach($status['records'] as $record)
                @include(static::$recordView)
            @endforeach

            @if($status['id'] === 'new')
                <button type="button" wire:click="mountAction('create')"
                    style="width: 100%; padding: 0.6rem 1rem; border: 2px dashed rgba(76,154,102,0.3); border-radius: 0.5rem; color: #4c9a66; font-size: 0.8rem; font-weight: 500; background: transparent; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 0.35rem; transition: background 0.15s;"
                    onmouseover="this.style.background='#e7f3eb'" onmouseout="this.style.background='transparent'">
                    <span class="material-symbols-outlined" style="font-size: 18px;">add</span> Добавить лида
                </button>
            @endif
        </div>
    </div>
</div>