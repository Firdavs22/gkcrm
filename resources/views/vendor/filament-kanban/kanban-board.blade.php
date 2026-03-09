<x-filament-panels::page>
    @include('filament.partials.kindergarten-theme')

    {{-- Material Symbols --}}
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap"
        rel="stylesheet" />

    {{-- Custom Scrollbar Styles --}}
    <style>
        .kanban-column-scroll::-webkit-scrollbar {
            width: 6px;
        }

        .kanban-column-scroll::-webkit-scrollbar-track {
            background: transparent;
        }

        .kanban-column-scroll::-webkit-scrollbar-thumb {
            background-color: rgba(76, 154, 102, 0.2);
            border-radius: 20px;
        }

        .kanban-column-scroll:hover::-webkit-scrollbar-thumb {
            background-color: rgba(76, 154, 102, 0.4);
        }
    </style>

    {{-- Filter Bar --}}
    <div x-data="{ periodFilter: '' }"
        style="margin-bottom: 1rem; display: flex; align-items: center; gap: 0.75rem; flex-wrap: wrap;">
        {{-- Search Input --}}
        <div style="position: relative; min-width: 280px;">
            <span class="material-symbols-outlined"
                style="position: absolute; left: 0.75rem; top: 50%; transform: translateY(-50%); font-size: 18px; color: #4c9a66; pointer-events: none;">search</span>
            <input type="text" placeholder="Поиск по имени, телефону..."
                style="width: 100%; padding: 0.5rem 0.75rem 0.5rem 2.5rem; font-size: 0.875rem; border: 1px solid #e7f3eb; border-radius: 0.5rem; background: white; color: #0d1b12;" />
        </div>

        {{-- Stage Filter --}}
        <select
            style="padding: 0.5rem 2rem 0.5rem 0.75rem; min-width: 150px; font-size: 0.875rem; border: 1px solid #e7f3eb; border-radius: 0.5rem; background: white; color: #0d1b12; appearance: none; cursor: pointer;">
            <option value="">Все стадии</option>
            @foreach($statuses as $status)
                <option value="{{ $status['id'] }}">{{ $status['title'] }}</option>
            @endforeach
        </select>

        {{-- Period Filter --}}
        <select x-model="periodFilter"
            style="padding: 0.5rem 2rem 0.5rem 0.75rem; min-width: 160px; font-size: 0.875rem; border: 1px solid #e7f3eb; border-radius: 0.5rem; background: white; color: #0d1b12; appearance: none; cursor: pointer;">
            <option value="">Всё время</option>
            <option value="today">Сегодня</option>
            <option value="week">Эта неделя</option>
            <option value="month">Этот месяц</option>
            <option value="custom">Указать период</option>
        </select>

        {{-- Date Range --}}
        <div x-show="periodFilter === 'custom'" x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 transform scale-95"
            x-transition:enter-end="opacity-100 transform scale-100"
            style="display: flex; align-items: center; gap: 0.5rem;">
            <input type="date"
                style="padding: 0.5rem 0.75rem; font-size: 0.875rem; border: 1px solid #e7f3eb; border-radius: 0.5rem; background: white; color: #0d1b12;" />
            <span style="color: #9abfac;">—</span>
            <input type="date"
                style="padding: 0.5rem 0.75rem; font-size: 0.875rem; border: 1px solid #e7f3eb; border-radius: 0.5rem; background: white; color: #0d1b12;" />
        </div>
    </div>

    {{-- Kanban Board - Full Height --}}
    <div class="flex-1 min-h-0" style="height: calc(100vh - 220px);">
        <div x-data wire:ignore.self class="h-full flex overflow-x-auto pb-4"
            style="scrollbar-width: thin; gap: 1.25rem;">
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
                Карточка лида
            </x-slot>

            <div class="max-h-[82vh] overflow-y-auto pr-1">
                @include('filament.leads.partials.lead-summary-and-timeline', [
                    'lead' => $this->selectedLead,
                    'timelineKeyPrefix' => 'kanban-lead-timeline',
                ])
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
