@php
    $viewer = \Filament\Facades\Filament::auth()->user() ?? auth()->user();
    $viewerName = $viewer?->name ?: 'Пользователь';
    $viewerAvatar = $viewer?->avatar_url ?: 'https://ui-avatars.com/api/?name=' . urlencode($viewerName) . '&background=random';
@endphp

<div class="kg-page kg-overflow-safe flex flex-col gap-5 lh-wrap">
    <style>
        .lh-wrap {
            --lh-bg: #d0e3f4;
            --lh-surface: #ffffff;
            --lh-text: #0f5192;
            --lh-primary: #4a91cd;
            --lh-orange: #e2977f;
            --lh-green: #83c696;
            --lh-line: rgba(74, 145, 205, 0.28);
            --lh-border: rgba(74, 145, 205, 0.18);
        }

        .lh-card {
            border: 1px solid var(--lh-border);
            background: var(--lh-surface);
            border-radius: 0.9rem;
            box-shadow: 0 6px 18px rgba(15, 81, 146, 0.07);
            overflow: hidden;
            min-width: 0;
        }

        .lh-input {
            border: 0;
            background: #f8fbff;
            border-radius: 0.7rem;
            color: #123b63;
            width: 100%;
            min-height: 84px;
            resize: vertical;
            padding: 0.75rem;
        }

        .lh-input:focus {
            outline: none;
            box-shadow: 0 0 0 2px rgba(74, 145, 205, 0.25);
        }

        .lh-tab-active {
            color: var(--lh-primary);
            border-color: var(--lh-primary);
            font-weight: 700;
        }

        .lh-tab {
            border-bottom: 2px solid transparent;
            padding: 0.75rem 0.15rem;
            white-space: nowrap;
            color: #64748b;
            font-size: 0.875rem;
            font-weight: 600;
            transition: color .2s ease, border-color .2s ease;
        }

        .lh-tab:hover {
            color: #1e3a5f;
        }

        .lh-stream {
            position: relative;
            padding-left: 0.3rem;
            padding-top: 0.2rem;
        }

        .lh-stream-line {
            position: absolute;
            left: 1rem;
            top: 0.6rem;
            bottom: 0.6rem;
            width: 1px;
            background: var(--lh-line);
        }

        .lh-item {
            position: relative;
            display: flex;
            gap: 0.9rem;
            align-items: flex-start;
            min-width: 0;
            min-height: 2.5rem;
        }

        .lh-dot {
            width: 2rem;
            height: 2rem;
            border-radius: 9999px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: white;
            flex-shrink: 0;
            margin-top: 0.2rem;
            position: relative;
            z-index: 2;
            box-shadow: 0 0 0 4px var(--lh-bg);
        }

        .lh-dot-note {
            background: var(--lh-primary);
        }

        .lh-dot-call {
            background: var(--lh-green);
        }

        .lh-dot-message {
            background: #3b82f6;
        }

        .lh-dot-meeting {
            background: var(--lh-orange);
        }

        .lh-dot-status {
            background: #94a3b8;
        }

        .lh-body {
            flex: 1;
            min-width: 0;
        }

        .lh-content {
            border: 1px solid rgba(148, 163, 184, 0.2);
            background: var(--lh-surface);
            border-radius: 0.9rem;
            padding: 0.85rem 1rem;
            min-width: 0;
        }

        .lh-title {
            color: #0f172a;
            font-weight: 700;
            font-size: 0.875rem;
        }

        .lh-meta {
            color: #94a3b8;
            font-size: 0.75rem;
        }

        .lh-text {
            color: #475569;
            font-size: 0.875rem;
            line-height: 1.5;
            overflow-wrap: anywhere;
        }

        .lh-event {
            background: #fff6f2;
            border: 1px solid rgba(226, 151, 127, 0.4);
            border-radius: 0.8rem;
            padding: 0.7rem;
        }

        .lh-status-inline {
            padding: 0.75rem 0.9rem;
            color: #64748b;
            font-size: 0.875rem;
            overflow-wrap: anywhere;
            border: 1px solid rgba(148, 163, 184, 0.2);
            border-radius: 0.9rem;
            background: #f8fafc;
        }
    </style>

    <div class="lh-card p-4 sm:p-5">
        <div class="flex flex-col sm:flex-row gap-4 sm:items-start">
            <img src="{{ $viewerAvatar }}"
                alt="Пользователь" class="w-10 h-10 rounded-full flex-shrink-0 ring-1 ring-slate-200">

            <div class="flex-1 min-w-0">
                <textarea wire:model.defer="newNote" wire:keydown.ctrl.enter.prevent="addNote"
                    wire:keydown.meta.enter.prevent="addNote"
                    placeholder="Напишите заметку, зафиксируйте звонок или упомяните коллегу..."
                    class="lh-input text-sm placeholder:text-slate-400"></textarea>
                @error('newNote')
                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                @enderror

                <div class="flex flex-col sm:flex-row sm:items-center gap-3 mt-3">
                    <div class="flex gap-2 text-slate-400">
                        <button type="button" class="p-1.5 rounded hover:bg-slate-50 hover:text-[var(--lh-primary)] transition-colors"
                            aria-label="Прикрепить файл">
                            <x-heroicon-o-paper-clip class="w-5 h-5" />
                        </button>
                        <button type="button" class="p-1.5 rounded hover:bg-slate-50 hover:text-[var(--lh-primary)] transition-colors"
                            aria-label="Добавить фото">
                            <x-heroicon-o-photo class="w-5 h-5" />
                        </button>
                        <button type="button" class="p-1.5 rounded hover:bg-slate-50 hover:text-[var(--lh-primary)] transition-colors"
                            aria-label="Эмодзи">
                            <x-heroicon-o-face-smile class="w-5 h-5" />
                        </button>
                    </div>

                    <button wire:click="addNote" wire:loading.attr="disabled" wire:target="addNote" type="button"
                        class="ml-auto inline-flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 disabled:opacity-60 text-white text-sm font-semibold px-4 py-2 rounded-lg transition-colors sm:self-auto self-end"
                        style="background-color:#4a91cd;color:#ffffff;">
                        Добавить
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="border-b border-[var(--lh-border)]">
        <nav class="-mb-px flex items-center gap-6 overflow-x-auto">
            @foreach(['all' => 'Все действия', 'notes' => 'Заметки', 'emails' => 'Письма', 'calls' => 'Звонки'] as $key => $label)
                <button wire:click="setTab('{{ $key }}')" type="button"
                    class="lh-tab {{ $activeTab === $key ? 'lh-tab-active' : '' }}">
                    {{ $label }}
                </button>
            @endforeach
        </nav>
    </div>

    <div class="lh-stream space-y-6">
        <div class="lh-stream-line"></div>

        @forelse($activities as $activity)
            @php
                $icon = match ($activity->type) {
                    'note' => 'chat_bubble',
                    'call' => 'phone_in_talk',
                    'incoming_call' => 'phone_in_talk',
                    'outgoing_call' => 'phone_in_talk',
                    'phone_call' => 'phone_in_talk',
                    'message' => 'mail',
                    'meeting' => 'event',
                    'created' => 'add_circle',
                    'product_selected' => 'shopping_bag',
                    'enrolled' => 'school',
                    'status_changed' => 'swap_horiz',
                    default => 'info',
                };

                $dotClass = match ($activity->type) {
                    'note' => 'lh-dot-note',
                    'call' => 'lh-dot-call',
                    'incoming_call' => 'lh-dot-call',
                    'outgoing_call' => 'lh-dot-call',
                    'phone_call' => 'lh-dot-call',
                    'message' => 'lh-dot-message',
                    'meeting' => 'lh-dot-meeting',
                    'created' => 'lh-dot-message',
                    'product_selected' => 'lh-dot-message',
                    'enrolled' => 'lh-dot-call',
                    'status_changed' => 'lh-dot-status',
                    default => 'lh-dot-status',
                };

                $actionText = match ($activity->type) {
                    'note' => 'добавил(а) заметку',
                    'call' => 'зафиксировал(а) звонок',
                    'incoming_call' => 'зафиксировал(а) звонок',
                    'outgoing_call' => 'зафиксировал(а) звонок',
                    'phone_call' => 'зафиксировал(а) звонок',
                    'message' => 'отправил(а) письмо',
                    'meeting' => 'запланировал(а) событие',
                    'created' => 'создал(а) лид',
                    'product_selected' => 'выбрал(а) продукт',
                    'enrolled' => 'зачислил(а)',
                    default => 'выполнил(а) действие',
                };
            @endphp

            <article class="lh-item">
                <div class="lh-dot {{ $dotClass }}">
                    <span class="material-symbols-outlined text-sm">{{ $icon }}</span>
                </div>

                <div class="lh-body">
                    @if($activity->type === 'status_changed')
                        <div class="lh-status-inline">
                            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-2">
                                <span class="lh-title">Статус лида изменен</span>
                                <span class="lh-meta whitespace-nowrap">{{ $activity->created_at->locale('ru')->isoFormat('D MMM YYYY') }}</span>
                            </div>
                            <p class="lh-text mt-1">
                                {{ str_replace('Статус изменён: ', '', $activity->description) }}
                            </p>
                        </div>
                    @else
                        <div class="lh-content">
                            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-2 mb-2">
                                <div class="min-w-0">
                                    <span class="lh-title kg-break-words">{{ $activity->user->name ?? 'Система' }}</span>
                                    <span class="text-xs text-slate-500">{{ $actionText }}</span>
                                </div>
                                <span class="lh-meta whitespace-nowrap">{{ $activity->created_at->locale('ru')->isoFormat('D MMM, HH:mm') }}</span>
                            </div>

                            @if($activity->type === 'meeting')
                                <div class="lh-event">
                                    <div class="lh-title kg-break-words">{{ $activity->description }}</div>
                                    <div class="lh-meta mt-1">{{ $activity->created_at->format('H:i') }}</div>
                                </div>
                            @elseif(in_array($activity->type, ['call', 'phone_call', 'incoming_call', 'outgoing_call'], true))
                                <p class="lh-text kg-break-words">{{ $activity->description ?: 'Звонок' }}</p>
                                <div class="flex items-center flex-wrap gap-2 mt-2">
                                    @if($activity->call_direction === 1)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-blue-50 text-blue-700 border border-blue-100">
                                            ВХОДЯЩИЙ
                                        </span>
                                    @elseif($activity->call_direction === 2)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-indigo-50 text-indigo-700 border border-indigo-100">
                                            ИСХОДЯЩИЙ
                                        </span>
                                    @endif

                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-green-50 text-green-700 border border-green-100">
                                        ЗАФИКСИРОВАН
                                    </span>

                                    @if($activity->call_duration)
                                        <span class="lh-meta">
                                            {{ gmdate('i\м s\с', (int) $activity->call_duration) }} длительность
                                        </span>
                                    @endif
                                </div>

                                @if($activity->caller_number || $activity->called_number)
                                    <p class="lh-meta mt-1 kg-break-words">
                                        {{ $activity->caller_number ?: '—' }} → {{ $activity->called_number ?: '—' }}
                                    </p>
                                @endif

                                @if($activity->recording_id)
                                    <div class="mt-2 p-2 rounded-lg border border-slate-200 bg-slate-50">
                                        <audio controls preload="none" class="w-full h-8"
                                            src="{{ route('mango.recording', $activity->id) }}">
                                        </audio>
                                    </div>
                                @endif
                            @elseif($activity->type === 'note')
                                <p class="lh-text kg-break-words">
                                    {{ $activity->payload['content'] ?? $activity->description ?: 'Заметка' }}
                                </p>
                            @else
                                <p class="lh-text kg-break-words">
                                    {{ $activity->description ?: 'Событие' }}
                                </p>
                            @endif
                        </div>
                    @endif
                </div>
            </article>
        @empty
            <div class="py-7 text-center text-slate-400 italic">
                История действий пуста.
            </div>
        @endforelse

        <div class="flex justify-center pt-1">
            <button type="button"
                class="px-4 py-2 text-sm rounded-full border border-[var(--lh-border)] text-slate-500 hover:text-[var(--lh-primary)] hover:bg-white transition-colors">
                Загрузить прошлые действия
            </button>
        </div>
    </div>
</div>
