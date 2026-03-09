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

    // Call-specific info for the card
    $lastCall = $record->activities()->where('type', 'call')->latest()->first();
    $hasRecording = $lastCall && $lastCall->recording_id;
    $callCount = $record->activities()->where('type', 'call')->count();

    // Activity type icons (Material Symbols)
    $activityIcons = [
        'call' => 'call',
        'message' => 'chat',
        'meeting' => 'handshake',
        'visit' => 'home',
        'note' => 'edit_note',
        'created' => 'add_circle',
        'status_changed' => 'sync',
        'product_selected' => 'shopping_bag',
        'enrolled' => 'school',
    ];
    $activityIcon = $lastActivity ? ($activityIcons[$lastActivity->type] ?? 'push_pin') : 'add_circle';

    // Status colors
    $statusColors = [
        'new' => ['bg' => 'rgba(59,130,246,0.1)', 'color' => '#2563eb', 'label' => 'Новый'],
        'contact' => ['bg' => 'rgba(245,158,11,0.1)', 'color' => '#d97706', 'label' => 'Общение'],
        'excursion' => ['bg' => 'rgba(168,85,247,0.1)', 'color' => '#9333ea', 'label' => 'Экскурсия'],
        'meeting' => ['bg' => 'rgba(236,72,153,0.1)', 'color' => '#db2777', 'label' => 'Встреча'],
        'contract' => ['bg' => 'rgba(34,197,94,0.1)', 'color' => '#16a34a', 'label' => 'Договор'],
        'later' => ['bg' => 'rgba(156,163,175,0.1)', 'color' => '#6b7280', 'label' => 'Позже'],
        'lost' => ['bg' => 'rgba(239,68,68,0.1)', 'color' => '#dc2626', 'label' => 'Отказ'],
    ];
    $sc = $statusColors[$record->status] ?? ['bg' => 'rgba(156,163,175,0.1)', 'color' => '#6b7280', 'label' => $record->status];

    // ── Parse structured notes (from improved Tilda webhook) ──
    $notesData = null;
    $messengerType = null;
    $messengerLabel = null;
    $extraFields = [];
    if ($record->notes) {
        $parsed = json_decode($record->notes, true);
        if (is_array($parsed)) {
            $notesData = $parsed;
            $messengerType = $parsed['messenger_type'] ?? null;
            $extraFields = $parsed['extra_fields'] ?? [];

            // Readable messenger label
            $messengerLabels = [
                'phone' => ['icon' => 'call', 'label' => 'Телефон'],
                'whatsapp' => ['icon' => 'chat', 'label' => 'WhatsApp'],
                'telegram' => ['icon' => 'send', 'label' => 'Telegram'],
                'viber' => ['icon' => 'forum', 'label' => 'Viber'],
            ];
            $messengerLabel = $messengerLabels[$messengerType] ?? null;
        }
    }

    // Source label & icon
    $sourceLabels = [
        'tilda' => ['icon' => 'language', 'label' => 'Тильда'],
        'website' => ['icon' => 'language', 'label' => 'Сайт'],
        'instagram' => ['icon' => 'photo_camera', 'label' => 'Instagram'],
        'telegram' => ['icon' => 'send', 'label' => 'Telegram'],
        'phone_call' => ['icon' => 'call', 'label' => 'Звонок'],
        'referral' => ['icon' => 'group', 'label' => 'Рекомендация'],
    ];
    $sourceInfo = $sourceLabels[$record->source ?? ''] ?? null;
@endphp

<div id="{{ $record->getKey() }}" wire:click="recordClicked('{{ $record->getKey() }}', {{ @json_encode($record) }})"
    style="display: flex; flex-direction: column; gap: 0.65rem; border-radius: 0.75rem; background: white; padding: 1rem; box-shadow: 0 1px 3px rgba(0,0,0,0.06); border: 1px solid transparent; cursor: pointer; transition: all 0.2s;"
    onmouseover="this.style.borderColor='rgba(19,236,91,0.5)'; this.style.boxShadow='0 4px 12px rgba(0,0,0,0.08)';"
    onmouseout="this.style.borderColor='transparent'; this.style.boxShadow='0 1px 3px rgba(0,0,0,0.06)';"
    class="record">

    {{-- Top row: Product + Source --}}
    <div style="display: flex; justify-content: space-between; align-items: center;">
        @if($record->desiredProduct)
            <span
                style="padding: 0.2rem 0.5rem; border-radius: 0.375rem; background: rgba(168,85,247,0.1); color: #9333ea; font-size: 0.625rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em;">{{ $record->desiredProduct->name }}</span>
        @else
            <span
                style="padding: 0.2rem 0.5rem; border-radius: 0.375rem; background: rgba(156,163,175,0.1); color: #6b7280; font-size: 0.625rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em;">Лид</span>
        @endif
        @if($sourceInfo)
            <span style="display: inline-flex; align-items: center; gap: 0.2rem; font-size: 0.6rem; color: #9abfac;">
                <span class="material-symbols-outlined" style="font-size: 12px;">{{ $sourceInfo['icon'] }}</span>
                {{ $sourceInfo['label'] }}
            </span>
        @endif
    </div>

    {{-- Name + Parent --}}
    <div>
        <div style="font-size: 0.9375rem; font-weight: 700; color: #0d1b12; line-height: 1.3;">{{ $childName }}</div>
        @if($childName !== $parentName)
            <div style="font-size: 0.75rem; color: #4c9a66;">{{ $parentName }}</div>
        @endif
    </div>

    {{-- Contact Info --}}
    @if($record->phone)
        <div
            style="display: flex; align-items: center; gap: 0.35rem; font-size: 0.75rem; color: #4c9a66; background: #f6f8f6; padding: 0.4rem 0.6rem; border-radius: 0.5rem;">
            <span class="material-symbols-outlined" style="font-size: 14px;">call</span>
            <span>{{ $record->phone }}</span>
            @if($messengerLabel)
                <span
                    style="margin-left: auto; display: inline-flex; align-items: center; gap: 0.15rem; font-size: 0.6rem; color: #9abfac;">
                    <span class="material-symbols-outlined" style="font-size: 11px;">{{ $messengerLabel['icon'] }}</span>
                    {{ $messengerLabel['label'] }}
                </span>
            @endif
        </div>
    @endif

    {{-- Age + Child info row --}}
    @if($childAge)
        <div style="display: flex; align-items: center; gap: 0.35rem; font-size: 0.75rem; color: #4c9a66;">
            <span class="material-symbols-outlined" style="font-size: 14px;">child_care</span>
            <span>{{ $childAge }}</span>
        </div>
    @endif

    {{-- Extra Tilda Fields (dynamic) --}}
    @if(!empty($extraFields))
        <div style="display: flex; flex-wrap: wrap; gap: 0.3rem;">
            @foreach(array_slice($extraFields, 0, 3) as $key => $value)
                <span
                    style="display: inline-flex; align-items: center; gap: 0.2rem; padding: 0.15rem 0.4rem; border-radius: 0.25rem; background: #f0f7f2; font-size: 0.625rem; color: #4c9a66;">
                    <span class="material-symbols-outlined" style="font-size: 11px;">label</span>
                    {{ Str::limit($key, 12) }}: {{ Str::limit($value, 18) }}
                </span>
            @endforeach
            @if(count($extraFields) > 3)
                <span style="font-size: 0.6rem; color: #9abfac; padding: 0.15rem 0.3rem;">+{{ count($extraFields) - 3 }}</span>
            @endif
        </div>
    @endif

    {{-- Call activity badge (Mango Office) --}}
    @if($callCount > 0)
        <div
            style="display: flex; align-items: center; gap: 0.35rem; font-size: 0.7rem; color: #2563eb; background: rgba(59,130,246,0.07); padding: 0.35rem 0.6rem; border-radius: 0.5rem;">
            <span class="material-symbols-outlined" style="font-size: 14px;">call</span>
            <span>{{ $callCount }} {{ $callCount === 1 ? 'звонок' : ($callCount < 5 ? 'звонка' : 'звонков') }}</span>
            @if($hasRecording)
                <span
                    style="margin-left: auto; display: inline-flex; align-items: center; gap: 0.15rem; font-size: 0.6rem; color: #16a34a;">
                    <span class="material-symbols-outlined" style="font-size: 11px;">mic</span>
                    запись
                </span>
            @endif
        </div>
    @endif

    {{-- Last Activity --}}
    <div
        style="display: flex; align-items: center; gap: 0.35rem; font-size: 0.65rem; color: #9abfac; padding-top: 0.35rem; border-top: 1px solid #f3f4f6;">
        <span class="material-symbols-outlined" style="font-size: 13px;">{{ $activityIcon }}</span>
        <span
            style="flex: 1; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">{{ Str::limit($activityText, 28) }}</span>
        <span style="white-space: nowrap;">{{ $activityTime->diffForHumans(short: true) }}</span>
    </div>
</div>