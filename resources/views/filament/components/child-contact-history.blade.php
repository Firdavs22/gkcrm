<div class="space-y-3">
    @forelse($activities as $activity)
        @php
            $iconBg = match ($activity->type) {
                'call', 'incoming_call', 'outgoing_call', 'phone_call' => 'bg-green-100 text-green-700',
                'message', 'email' => 'bg-blue-100 text-blue-700',
                'meeting' => 'bg-orange-100 text-orange-700',
                'status_changed' => 'bg-slate-100 text-slate-700',
                default => 'bg-indigo-100 text-indigo-700',
            };

            $iconName = match ($activity->type) {
                'call', 'incoming_call', 'outgoing_call', 'phone_call' => 'heroicon-m-phone',
                'message', 'email' => 'heroicon-m-envelope',
                'meeting' => 'heroicon-m-calendar-days',
                'status_changed' => 'heroicon-m-arrow-path',
                default => 'heroicon-m-information-circle',
            };
        @endphp

        <article class="rounded-xl border border-slate-200 bg-white p-3 sm:p-4">
            <div class="flex items-start gap-3">
                <div class="h-9 w-9 rounded-full {{ $iconBg }} flex items-center justify-center flex-shrink-0">
                    <x-dynamic-component :component="$iconName" class="w-4 h-4" />
                </div>

                <div class="min-w-0 flex-1">
                    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-2">
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-slate-900 break-words">
                                {{ $activity->user?->name ?? 'Система' }}
                                <span class="font-normal text-slate-500 ml-1">{{ $activity->description ?: 'Событие' }}</span>
                            </p>
                            @if($activity->lead)
                                <p class="text-xs text-slate-400">Лид #{{ $activity->lead_id }} • {{ $activity->lead->parent_name ?: 'Без имени' }}</p>
                            @endif
                        </div>
                        <span class="text-xs text-slate-400 whitespace-nowrap">
                            {{ $activity->created_at?->locale('ru')->isoFormat('D MMM YYYY, HH:mm') }}
                        </span>
                    </div>

                    @if(in_array($activity->type, ['call', 'incoming_call', 'outgoing_call', 'phone_call'], true))
                        <div class="mt-2 flex flex-wrap items-center gap-2 text-xs">
                            @if($activity->call_direction === 1)
                                <span class="inline-flex items-center rounded-full bg-blue-50 text-blue-700 border border-blue-100 px-2 py-0.5 font-semibold">Входящий</span>
                            @elseif($activity->call_direction === 2)
                                <span class="inline-flex items-center rounded-full bg-indigo-50 text-indigo-700 border border-indigo-100 px-2 py-0.5 font-semibold">Исходящий</span>
                            @endif

                            @if($activity->call_duration)
                                <span class="text-slate-500">
                                    {{ gmdate('i\м s\с', (int) $activity->call_duration) }}
                                </span>
                            @endif

                            @if($activity->caller_number || $activity->called_number)
                                <span class="text-slate-500 break-words">
                                    {{ $activity->caller_number ?: '—' }} → {{ $activity->called_number ?: '—' }}
                                </span>
                            @endif
                        </div>

                        @if($activity->recording_id)
                            <div class="mt-2 rounded-lg border border-slate-200 bg-slate-50 p-2">
                                <audio controls preload="none" class="w-full h-8" src="{{ route('mango.recording', $activity->id) }}"></audio>
                            </div>
                        @else
                            <p class="mt-2 text-xs text-slate-400">Запись звонка пока не прикреплена.</p>
                        @endif
                    @endif

                    @if($activity->type === 'note' && ($activity->payload['content'] ?? null))
                        <p class="mt-2 text-sm text-slate-600 break-words">
                            {{ $activity->payload['content'] }}
                        </p>
                    @endif
                </div>
            </div>
        </article>
    @empty
        <div class="rounded-xl border border-dashed border-slate-300 bg-slate-50 p-6 text-sm text-slate-500 text-center">
            По этому ребёнку пока нет истории взаимодействий из CRM/лидов.
        </div>
    @endforelse
</div>
