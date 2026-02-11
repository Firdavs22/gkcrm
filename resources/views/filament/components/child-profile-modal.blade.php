<div class="space-y-4 p-4">
    {{-- Personal Info --}}
    <div class="bg-gray-50 dark:bg-gray-800 rounded-lg p-4">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-3">
            <x-heroicon-o-user class="w-5 h-5 inline mr-2" />
            Личные данные
        </h3>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400">Имя</p>
                <p class="font-medium text-gray-900 dark:text-white">{{ $child->first_name }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400">Фамилия</p>
                <p class="font-medium text-gray-900 dark:text-white">{{ $child->last_name ?: '—' }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400">Дата рождения</p>
                <p class="font-medium text-gray-900 dark:text-white">
                    {{ $child->birthdate ? $child->birthdate->format('d.m.Y') : '—' }}
                </p>
            </div>
            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400">Пол</p>
                <p class="font-medium text-gray-900 dark:text-white">
                    @if($child->gender === 'male')
                        Мальчик
                    @elseif($child->gender === 'female')
                        Девочка
                    @else
                        —
                    @endif
                </p>
            </div>
            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400">Статус</p>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                    @if($child->status === 'enrolled') bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200
                    @elseif($child->status === 'paused') bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200
                    @elseif($child->status === 'left') bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200
                    @else bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-200
                    @endif">
                    @if($child->status === 'enrolled') Зачислен
                    @elseif($child->status === 'paused') Приостановлен
                    @elseif($child->status === 'left') Выбыл
                    @elseif($child->status === 'lead_child') Лид
                    @else {{ $child->status }}
                    @endif
                </span>
            </div>
        </div>
    </div>

    {{-- Parent Info --}}
    <div class="bg-blue-50 dark:bg-blue-900/20 rounded-lg p-4">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-3">
            <x-heroicon-o-users class="w-5 h-5 inline mr-2" />
            Контакты родителей
        </h3>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400">ФИО родителя</p>
                <p class="font-medium text-gray-900 dark:text-white">{{ $child->parent_name ?: '—' }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400">Телефон</p>
                <p class="font-medium text-gray-900 dark:text-white">
                    @if($child->parent_phone)
                        <a href="tel:{{ $child->parent_phone }}" class="text-primary-600 hover:underline">
                            {{ $child->parent_phone }}
                        </a>
                    @else
                        —
                    @endif
                </p>
            </div>
            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400">Email</p>
                <p class="font-medium text-gray-900 dark:text-white">
                    @if($child->parent_email)
                        <a href="mailto:{{ $child->parent_email }}" class="text-primary-600 hover:underline">
                            {{ $child->parent_email }}
                        </a>
                    @else
                        —
                    @endif
                </p>
            </div>
            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400">Адрес</p>
                <p class="font-medium text-gray-900 dark:text-white">{{ $child->address ?: '—' }}</p>
            </div>
        </div>
    </div>

    {{-- Emergency Contact --}}
    @if($child->emergency_contact_name || $child->emergency_contact_phone)
        <div class="bg-red-50 dark:bg-red-900/20 rounded-lg p-4">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-3">
                <x-heroicon-o-phone class="w-5 h-5 inline mr-2" />
                Экстренный контакт
            </h3>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Имя</p>
                    <p class="font-medium text-gray-900 dark:text-white">{{ $child->emergency_contact_name ?: '—' }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Телефон</p>
                    <p class="font-medium text-gray-900 dark:text-white">
                        @if($child->emergency_contact_phone)
                            <a href="tel:{{ $child->emergency_contact_phone }}" class="text-primary-600 hover:underline">
                                {{ $child->emergency_contact_phone }}
                            </a>
                        @else
                            —
                        @endif
                    </p>
                </div>
            </div>
        </div>
    @endif

    {{-- Notes --}}
    @if($child->notes)
        <div class="bg-yellow-50 dark:bg-yellow-900/20 rounded-lg p-4">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-3">
                <x-heroicon-o-document-text class="w-5 h-5 inline mr-2" />
                Заметки
            </h3>
            <p class="text-gray-700 dark:text-gray-300 whitespace-pre-wrap">{{ $child->notes }}</p>
        </div>
    @endif
</div>