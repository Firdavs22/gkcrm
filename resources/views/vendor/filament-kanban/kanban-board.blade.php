<x-filament-panels::page>
    {{-- Filter Bar --}}
    <div x-data="{ periodFilter: '' }" class="mb-4 flex items-center gap-3 flex-wrap">
        {{-- Search Input --}}
        <div class="relative" style="min-width: 280px;">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none" fill="none"
                stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
            <input type="text" placeholder="Поиск по имени, телефону..."
                style="padding-left: 40px; padding-right: 12px;"
                class="w-full py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary-500 focus:border-primary-500" />
        </div>

        {{-- Stage Filter --}}
        <select style="padding-left: 12px; padding-right: 32px; min-width: 150px;"
            class="py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white appearance-none">
            <option value="">Все стадии</option>
            @foreach($statuses as $status)
                <option value="{{ $status['id'] }}">{{ $status['title'] }}</option>
            @endforeach
        </select>

        {{-- Period Filter --}}
        <select x-model="periodFilter" style="padding-left: 12px; padding-right: 32px; min-width: 160px;"
            class="py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white appearance-none">
            <option value="">Всё время</option>
            <option value="today">Сегодня</option>
            <option value="week">Эта неделя</option>
            <option value="month">Этот месяц</option>
            <option value="custom">Указать период</option>
        </select>

        {{-- Date Range - показывается только при выборе "Указать период" --}}
        <div x-show="periodFilter === 'custom'" x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 transform scale-95"
            x-transition:enter-end="opacity-100 transform scale-100" class="flex items-center gap-2">
            <input type="date" style="padding: 8px 12px;"
                class="text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white" />
            <span class="text-gray-400">—</span>
            <input type="date" style="padding: 8px 12px;"
                class="text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white" />
        </div>
    </div>

    {{-- Kanban Board - Full Height --}}
    <div class="flex-1 min-h-0" style="height: calc(100vh - 220px);">
        <div x-data wire:ignore.self class="h-full flex overflow-x-auto gap-4 pb-4" style="scrollbar-width: thin;">
            @foreach($statuses as $status)
                @include(static::$statusView)
            @endforeach

            <div wire:ignore>
                @include(static::$scriptsView)
            </div>
        </div>
    </div>

    @unless($disableEditModal)
        <x-filament-kanban::edit-record-modal />
    @endunless

    {{-- Product Selection Modal --}}
    <x-filament::modal id="select-product-modal" width="md">
        <x-slot name="heading">
            🛍️ Выберите продукт
        </x-slot>

        <x-slot name="description">
            Каким продуктом интересуется клиент?
        </x-slot>

        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Продукт</label>
                <select wire:model="selectedProductId"
                    class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                    <option value="">-- Выберите --</option>
                    @foreach($this->getProducts() as $product)
                        <option value="{{ $product->id }}">{{ $product->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <x-slot name="footerActions">
            <x-filament::button wire:click="saveProductSelection" color="primary">
                Сохранить
            </x-filament::button>
        </x-slot>
    </x-filament::modal>

    {{-- Enrollment Modal --}}
    <x-filament::modal id="enrollment-modal" width="2xl">
        <x-slot name="heading">
            🎓 Зачисление ребёнка
        </x-slot>

        <x-slot name="description">
            Заполните данные для зачисления и формирования документов
        </x-slot>

        <div class="space-y-6">
            {{-- Group Selection --}}
            <div class="bg-primary-50 dark:bg-primary-900/20 rounded-lg p-4">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    📚 Группа <span class="text-red-500">*</span>
                </label>
                <select wire:model="enrollmentData.group_id"
                    class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                    <option value="">-- Выберите группу --</option>
                    @foreach($this->getGroups() as $group)
                        <option value="{{ $group->id }}">{{ $group->name }}
                            ({{ number_format($group->monthly_price ?? 0, 0, '', ' ') }} ₽/мес)</option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-2 gap-4">
                {{-- Start Date --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        📅 Дата начала
                    </label>
                    <input type="date" wire:model="enrollmentData.start_date"
                        class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
                </div>

                {{-- Price --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        💰 Стоимость (₽/мес)
                    </label>
                    <input type="number" wire:model="enrollmentData.actual_price" placeholder="Из группы"
                        class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
                </div>
            </div>

            {{-- Child Info --}}
            <div class="border-t pt-4">
                <h4 class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-3">👶 Данные ребёнка</h4>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs text-gray-500 mb-1">Фамилия ребёнка</label>
                        <input type="text" wire:model="enrollmentData.child_last_name" placeholder="Иванов"
                            class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white text-sm" />
                    </div>
                    <div>
                        <label class="block text-xs text-gray-500 mb-1">Свидетельство о рождении</label>
                        <input type="text" wire:model="enrollmentData.child_birth_certificate"
                            placeholder="Серия и номер"
                            class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white text-sm" />
                    </div>
                </div>
            </div>

            {{-- Parent Info --}}
            <div class="border-t pt-4">
                <h4 class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-3">👤 Данные родителя</h4>
                <div>
                    <label class="block text-xs text-gray-500 mb-1">Паспортные данные</label>
                    <textarea wire:model="enrollmentData.parent_passport" rows="2"
                        placeholder="Серия, номер, кем выдан..."
                        class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white text-sm"></textarea>
                </div>
            </div>

            {{-- Info Box --}}
            <div
                class="bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded-lg p-3">
                <div class="flex items-start gap-2">
                    <span class="text-yellow-600">💡</span>
                    <p class="text-xs text-yellow-700 dark:text-yellow-300">
                        После зачисления будет сформирован пакет документов: договор, заявление, согласие на обработку
                        данных.
                    </p>
                </div>
            </div>
        </div>

        <x-slot name="footerActions">
            <x-filament::button wire:click="processEnrollment" color="success" icon="heroicon-m-academic-cap">
                Зачислить
            </x-filament::button>
        </x-slot>
    </x-filament::modal>

    {{-- Lead Detail Modal --}}
    <x-filament::modal id="lead-detail-modal" width="4xl" slide-over>
        @if($this->selectedLead)
            <x-slot name="heading">
                <div class="flex items-center gap-3">
                    @php
                        $name = $this->selectedLead->child_name ?: $this->selectedLead->parent_name;
                        $initials = Str::upper(Str::substr($name, 0, 1));
                        $avatarColors = ['bg-purple-500', 'bg-blue-500', 'bg-green-500', 'bg-orange-500', 'bg-pink-500'];
                        $avatarColor = $avatarColors[$this->selectedLead->id % count($avatarColors)];
                    @endphp
                    <div
                        class="h-12 w-12 rounded-full {{ $avatarColor }} text-white flex items-center justify-center font-bold text-lg">
                        {{ $initials }}
                    </div>
                    <div>
                        <div class="text-lg font-semibold">{{ $this->selectedLead->child_name ?: 'Ребёнок' }}</div>
                        <div class="text-sm text-gray-500">{{ $this->selectedLead->parent_name }}</div>
                    </div>
                </div>
            </x-slot>

            <div class="space-y-6">
                {{-- Contact Info --}}
                <div class="bg-gray-50 dark:bg-gray-800 rounded-lg p-4">
                    <h4 class="font-medium text-gray-700 dark:text-gray-300 mb-3">📇 Контактная информация</h4>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <span class="text-xs text-gray-500">Телефон</span>
                            <div class="flex items-center gap-2">
                                <a href="tel:{{ $this->selectedLead->phone }}"
                                    class="text-primary-600 hover:underline font-medium">
                                    {{ $this->selectedLead->phone }}
                                </a>
                                <a href="tel:{{ $this->selectedLead->phone }}"
                                    class="p-1 rounded bg-green-100 text-green-700 hover:bg-green-200">
                                    <x-heroicon-m-phone class="w-4 h-4" />
                                </a>
                            </div>
                        </div>
                        @if($this->selectedLead->email)
                            <div>
                                <span class="text-xs text-gray-500">Email</span>
                                <a href="mailto:{{ $this->selectedLead->email }}"
                                    class="block text-primary-600 hover:underline">
                                    {{ $this->selectedLead->email }}
                                </a>
                            </div>
                        @endif
                        @if($this->selectedLead->child_birthdate || $this->selectedLead->birth_date)
                            <div>
                                <span class="text-xs text-gray-500">Дата рождения</span>
                                <div class="font-medium">
                                    {{ ($this->selectedLead->child_birthdate ?? $this->selectedLead->birth_date)?->format('d.m.Y') }}
                                </div>
                            </div>
                        @endif
                        @if($this->selectedLead->desiredProduct)
                            <div>
                                <span class="text-xs text-gray-500">Интересующий продукт</span>
                                <div class="font-medium text-primary-600">{{ $this->selectedLead->desiredProduct->name }}</div>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Quick Actions --}}
                <div>
                    <h4 class="font-medium text-gray-700 dark:text-gray-300 mb-3">⚡ Быстрые действия</h4>
                    <div class="flex flex-wrap gap-2">
                        <button wire:click="$set('newActivityType', 'call')"
                            class="inline-flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-medium {{ $this->newActivityType === 'call' ? 'bg-green-600 text-white' : 'bg-green-100 text-green-700 hover:bg-green-200' }}">
                            📞 Звонок
                        </button>
                        <button wire:click="$set('newActivityType', 'message')"
                            class="inline-flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-medium {{ $this->newActivityType === 'message' ? 'bg-blue-600 text-white' : 'bg-blue-100 text-blue-700 hover:bg-blue-200' }}">
                            💬 Сообщение
                        </button>
                        <button wire:click="$set('newActivityType', 'visit')"
                            class="inline-flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-medium {{ $this->newActivityType === 'visit' ? 'bg-orange-600 text-white' : 'bg-orange-100 text-orange-700 hover:bg-orange-200' }}">
                            🏠 Экскурсия
                        </button>
                        <button wire:click="$set('newActivityType', 'meeting')"
                            class="inline-flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-medium {{ $this->newActivityType === 'meeting' ? 'bg-purple-600 text-white' : 'bg-purple-100 text-purple-700 hover:bg-purple-200' }}">
                            🤝 Встреча
                        </button>
                        <button wire:click="$set('newActivityType', 'note')"
                            class="inline-flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-medium {{ $this->newActivityType === 'note' ? 'bg-gray-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                            📝 Заметка
                        </button>
                    </div>

                    {{-- Activity Form --}}
                    @if($this->newActivityType)
                        <div class="mt-4 p-4 bg-primary-50 dark:bg-primary-900/20 rounded-lg space-y-3">
                            <textarea wire:model="newActivityNote" rows="2" placeholder="Описание или комментарий..."
                                class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white text-sm"></textarea>

                            <div class="flex items-center gap-3">
                                <div class="flex-1">
                                    <label class="block text-xs text-gray-500 mb-1">Следующий контакт</label>
                                    <input type="datetime-local" wire:model="nextTaskDate"
                                        class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white text-sm" />
                                </div>
                                <button wire:click="addActivity"
                                    class="px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 font-medium">
                                    Сохранить
                                </button>
                            </div>
                        </div>
                    @endif
                </div>

                {{-- Activity History --}}
                <div>
                    <h4 class="font-medium text-gray-700 dark:text-gray-300 mb-3">📋 История взаимодействий</h4>
                    <div class="space-y-2 max-h-64 overflow-y-auto">
                        @forelse($this->selectedLead->activities as $activity)
                            <div class="flex items-start gap-3 p-3 bg-gray-50 dark:bg-gray-800 rounded-lg">
                                @php
                                    $typeIcons = [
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
                                @endphp
                                <span class="text-xl">{{ $typeIcons[$activity->type] ?? '📌' }}</span>
                                <div class="flex-1">
                                    <div class="text-sm text-gray-700 dark:text-gray-300">
                                        {{ $activity->description ?: $activity->type }}
                                    </div>
                                    <div class="text-xs text-gray-400">{{ $activity->created_at->format('d.m.Y H:i') }}</div>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-8 text-gray-400">
                                <div class="text-3xl mb-2">📭</div>
                                <div>Нет записей</div>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <x-slot name="footerActions">
                <div class="flex gap-2">
                    @if(in_array($this->selectedLead->status, ['contract', 'meeting', 'excursion']))
                        <x-filament::button
                            wire:click="$dispatch('openEnrollmentModal', { recordId: {{ $this->selectedLead->id }} })"
                            color="success" icon="heroicon-m-academic-cap">
                            Зачислить
                        </x-filament::button>
                    @endif
                    <x-filament::button wire:click="closeLeadDetail" color="gray">
                        Закрыть
                    </x-filament::button>
                </div>
            </x-slot>
        @endif
    </x-filament::modal>
</x-filament-panels::page>