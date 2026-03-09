<x-filament-panels::page>
    <div class="flex flex-col gap-6">
        <!-- Filter Section -->
        <div
            class="flex flex-wrap items-end gap-4 px-4 py-3 bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm">
            <label class="flex flex-col min-w-40 flex-1 max-w-[300px]">
                <p class="text-gray-900 dark:text-gray-300 text-sm font-medium leading-normal pb-2">Выберите группу</p>
                <div class="relative">
                    <select wire:model.live="groupId"
                        class="form-input flex w-full min-w-0 flex-1 resize-none overflow-hidden rounded-lg text-gray-900 dark:text-white focus:outline-0 focus:ring-2 focus:ring-primary-500/50 border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 h-12 pl-4 pr-10 text-base font-normal leading-normal appearance-none">
                        @foreach($this->groups as $group)
                            <option value="{{ $group->id }}">{{ $group->name }}</option>
                        @endforeach
                    </select>
                </div>
            </label>

            <label class="flex flex-col min-w-40 flex-1 max-w-[240px]">
                <p class="text-gray-900 dark:text-gray-300 text-sm font-medium leading-normal pb-2">Неделя</p>
                <div class="flex items-center gap-2">
                    <button wire:click="previousWeek" class="p-2 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg">
                        <x-heroicon-o-chevron-left class="w-5 h-5" />
                    </button>
                    <div
                        class="form-input flex w-full justify-center items-center rounded-lg border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 h-12 px-4 text-base font-normal">
                        {{ \Carbon\Carbon::parse($weekStart)->locale('ru')->isoFormat('D MMMM YYYY') }}
                    </div>
                    <button wire:click="nextWeek" class="p-2 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg">
                        <x-heroicon-o-chevron-right class="w-5 h-5" />
                    </button>
                </div>
            </label>

            <div class="flex-1"></div>

            <div class="flex items-center gap-3 pb-1">
                <span class="text-xs font-medium text-gray-500 dark:text-gray-400">Обозначения:</span>
                <div class="flex items-center gap-1">
                    <span
                        class="size-6 rounded-full bg-green-100 border border-green-300 flex items-center justify-center">
                        <x-heroicon-s-check class="w-4 h-4 text-green-600" />
                    </span>
                    <span class="text-xs text-gray-600 dark:text-gray-400">Был</span>
                </div>
                <div class="flex items-center gap-1">
                    <span class="size-6 rounded-full bg-red-100 border border-red-300 flex items-center justify-center">
                        <x-heroicon-s-x-mark class="w-4 h-4 text-red-600" />
                    </span>
                    <span class="text-xs text-gray-600 dark:text-gray-400">Нет</span>
                </div>
                <div class="flex items-center gap-1">
                    <span
                        class="size-6 rounded-full bg-orange-100 border border-orange-300 flex items-center justify-center">
                        <x-heroicon-s-heart class="w-4 h-4 text-orange-600" />
                    </span>
                    <span class="text-xs text-gray-600 dark:text-gray-400">Болеет</span>
                </div>
                <div class="flex items-center gap-1">
                    <span
                        class="size-6 rounded-full bg-blue-100 border border-blue-300 flex items-center justify-center">
                        <x-heroicon-s-sun class="w-4 h-4 text-blue-600" />
                    </span>
                    <span class="text-xs text-gray-600 dark:text-gray-400">Отпуск</span>
                </div>
            </div>
        </div>

        <!-- Table -->
        <div
            class="overflow-x-auto rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 shadow-sm">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700">
                        <th
                            class="px-4 py-4 text-left text-gray-900 dark:text-white w-[250px] text-sm font-semibold sticky left-0 z-10 bg-gray-50 dark:bg-gray-800">
                            Имя ребенка
                        </th>
                        @foreach($this->days as $day)
                            <th
                                class="px-4 py-4 text-center w-36 text-sm font-medium {{ $day->isToday() ? 'bg-primary-50 dark:bg-primary-900/10' : '' }}">
                                <div class="flex flex-col">
                                    <span
                                        class="text-xs uppercase tracking-wide text-primary-600 dark:text-primary-400">{{ $day->locale('ru')->isoFormat('dd') }}</span>
                                    <span
                                        class="text-lg font-bold text-gray-900 dark:text-white">{{ $day->format('d') }}</span>
                                </div>
                            </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach($this->children as $child)
                        <tr
                            class="border-t border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors">
                            <td
                                class="px-4 py-3 w-[250px] sticky left-0 z-10 bg-white dark:bg-gray-900 border-r border-gray-200 dark:border-gray-700">
                                <div class="flex items-center gap-3">
                                    <div class="flex flex-col">
                                        <span
                                            class="text-gray-900 dark:text-white text-sm font-semibold">{{ $child->first_name }}
                                            {{ $child->last_name }}</span>
                                    </div>
                                </div>
                            </td>
                            @foreach($this->days as $day)
                                @php
                                    $status = $this->getAttendanceStatus($child->id, $day->format('Y-m-d'));
                                    $cellStyle = match ($status) {
                                        'present' => 'background-color: #f0fdf4;',
                                        'absent' => 'background-color: #fef2f2;',
                                        'sick' => 'background-color: #fff7ed;',
                                        'vacation' => 'background-color: #eff6ff;',
                                        default => '',
                                    };
                                @endphp
                                <td class="px-2 py-2 w-36 text-center"
                                    style="{{ $cellStyle }} {{ $day->isToday() ? 'box-shadow: inset 0 0 0 2px #93c5fd;' : '' }}">
                                    <div class="flex justify-center gap-1">
                                        {{-- Присутствует --}}
                                        <button
                                            wire:click="toggleStatus({{ $child->id }}, '{{ $day->format('Y-m-d') }}', 'present')"
                                            title="Присутствует" class="size-7 rounded-full flex items-center justify-center"
                                            style="{{ $status === 'present' ? 'background-color: #22c55e; color: white; box-shadow: 0 4px 6px -1px rgba(0,0,0,.1); transform: scale(1.1); border: 2px solid #16a34a;' : 'background-color: #f3f4f6; color: #9ca3af;' }}">
                                            <x-heroicon-s-check class="w-4 h-4" />
                                        </button>
                                        {{-- Нет --}}
                                        <button
                                            wire:click="toggleStatus({{ $child->id }}, '{{ $day->format('Y-m-d') }}', 'absent')"
                                            title="Отсутствует" class="size-7 rounded-full flex items-center justify-center"
                                            style="{{ $status === 'absent' ? 'background-color: #ef4444; color: white; box-shadow: 0 4px 6px -1px rgba(0,0,0,.1); transform: scale(1.1); border: 2px solid #dc2626;' : 'background-color: #f3f4f6; color: #9ca3af;' }}">
                                            <x-heroicon-s-x-mark class="w-4 h-4" />
                                        </button>
                                        {{-- Болеет --}}
                                        <button
                                            wire:click="toggleStatus({{ $child->id }}, '{{ $day->format('Y-m-d') }}', 'sick')"
                                            title="Болеет" class="size-7 rounded-full flex items-center justify-center"
                                            style="{{ $status === 'sick' ? 'background-color: #f97316; color: white; box-shadow: 0 4px 6px -1px rgba(0,0,0,.1); transform: scale(1.1); border: 2px solid #ea580c;' : 'background-color: #f3f4f6; color: #9ca3af;' }}">
                                            <x-heroicon-s-heart class="w-4 h-4" />
                                        </button>
                                        {{-- Отпуск --}}
                                        <button
                                            wire:click="toggleStatus({{ $child->id }}, '{{ $day->format('Y-m-d') }}', 'vacation')"
                                            title="Отпуск" class="size-7 rounded-full flex items-center justify-center"
                                            style="{{ $status === 'vacation' ? 'background-color: #3b82f6; color: white; box-shadow: 0 4px 6px -1px rgba(0,0,0,.1); transform: scale(1.1); border: 2px solid #2563eb;' : 'background-color: #f3f4f6; color: #9ca3af;' }}">
                                            <x-heroicon-s-sun class="w-4 h-4" />
                                        </button>
                                    </div>
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-filament-panels::page>