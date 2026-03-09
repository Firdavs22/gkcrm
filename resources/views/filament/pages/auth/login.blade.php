<x-filament-panels::page.simple>
    @if (filament()->hasRegistration())
        <x-slot name="subheading">
            {{ __('filament-panels::pages/auth/login.actions.register.before') }}

            {{ $this->registerAction }}
        </x-slot>
    @endif

    {{ \Filament\Support\Facades\FilamentView::renderHook(\Filament\View\PanelsRenderHook::AUTH_LOGIN_FORM_BEFORE, scopes: $this->getRenderHookScopes()) }}

    {{-- Messenger Auth Section --}}
    <div x-data="{
        authMethod: 'none',
        step: 'phone',
        phone: '',
        code: '',
        loading: false,
        message: '',
        messageType: '',
        async sendCode() {
            this.loading = true;
            this.message = '';
            try {
                const res = await fetch('{{ route("auth.max.send-code") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    },
                    body: JSON.stringify({ phone: this.phone }),
                });
                const data = await res.json();
                if (data.success) {
                    this.step = 'code';
                    this.message = data.message;
                    this.messageType = 'success';
                } else {
                    this.message = data.message;
                    this.messageType = 'error';
                }
            } catch (e) {
                this.message = 'Ошибка соединения. Попробуйте позже.';
                this.messageType = 'error';
            }
            this.loading = false;
        },
        async verifyCode() {
            this.loading = true;
            this.message = '';
            try {
                const res = await fetch('{{ route("auth.max.verify-code") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    },
                    body: JSON.stringify({ phone: this.phone, code: this.code }),
                });
                const data = await res.json();
                if (data.success) {
                    window.location.href = data.redirect;
                } else {
                    this.message = data.message;
                    this.messageType = 'error';
                }
            } catch (e) {
                this.message = 'Ошибка соединения. Попробуйте позже.';
                this.messageType = 'error';
            }
            this.loading = false;
        },
        reset() {
            this.step = 'phone';
            this.code = '';
            this.message = '';
        }
    }" class="space-y-4">

        {{-- Auth Method Selector --}}
        <div class="flex gap-2 justify-center">
            @if(config('services.telegram.bot_token'))
                <button type="button" @click="authMethod = authMethod === 'telegram' ? 'none' : 'telegram'; reset()" :class="authMethod === 'telegram'
                            ? 'bg-[#0088cc] text-white shadow-md'
                            : 'bg-gray-100 text-gray-700 hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-300'"
                    class="flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-medium transition-all duration-200">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor">
                        <path
                            d="M12 0C5.373 0 0 5.373 0 12s5.373 12 12 12 12-5.373 12-12S18.627 0 12 0zm5.562 8.161c-.18 1.897-.962 6.502-1.359 8.627-.168.9-.5 1.201-.82 1.23-.697.064-1.226-.461-1.901-.903-1.056-.693-1.653-1.124-2.678-1.8-1.185-.782-.417-1.212.258-1.914.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.062 3.345-.479.329-.913.489-1.302.481-.428-.009-1.252-.242-1.865-.442-.752-.244-1.349-.374-1.297-.789.027-.216.325-.437.893-.663 3.498-1.524 5.831-2.529 6.998-3.014 3.333-1.386 4.025-1.627 4.476-1.635.099-.002.321.023.465.141.12.098.153.228.169.357.016.129.036.411.02.636z" />
                    </svg>
                    Telegram
                </button>
            @endif

            @if(config('services.max.bot_token'))
                <button type="button" @click="authMethod = authMethod === 'max' ? 'none' : 'max'; reset()" :class="authMethod === 'max'
                            ? 'bg-[#6C3CE1] text-white shadow-md'
                            : 'bg-gray-100 text-gray-700 hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-300'"
                    class="flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-medium transition-all duration-200">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor">
                        <path
                            d="M20 2H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h14l4 4V4c0-1.1-.9-2-2-2zm-2 12H6v-2h12v2zm0-3H6V9h12v2zm0-3H6V6h12v2z" />
                    </svg>
                    MAX
                </button>
            @endif
        </div>

        {{-- Telegram Widget --}}
        <div x-show="authMethod === 'telegram'" x-transition class="text-center space-y-2">
            @if(env('TELEGRAM_BOT_USERNAME'))
                <div class="flex justify-center">
                    <script async src="https://telegram.org/js/telegram-widget.js?22"
                        data-telegram-login="{{ env('TELEGRAM_BOT_USERNAME') }}" data-size="large"
                        data-auth-url="{{ url('/auth/telegram/callback') }}" data-request-access="write"></script>
                </div>
                <p class="text-xs text-gray-500">Требуется HTTPS (например, ngrok)</p>
            @else
                <div class="text-sm text-yellow-600 bg-yellow-50 dark:bg-yellow-900/20 dark:text-yellow-400 p-3 rounded-lg">
                    Telegram Login не настроен.<br>Укажите TELEGRAM_BOT_USERNAME в .env
                </div>
            @endif
        </div>

        {{-- MAX OTP Auth --}}
        <div x-show="authMethod === 'max'" x-transition class="space-y-3">
            {{-- Message --}}
            <div x-show="message" x-transition :class="messageType === 'success'
                    ? 'bg-green-50 text-green-700 dark:bg-green-900/20 dark:text-green-400'
                    : 'bg-red-50 text-red-700 dark:bg-red-900/20 dark:text-red-400'"
                class="text-sm p-3 rounded-lg text-center" x-text="message">
            </div>

            {{-- Step 1: Phone --}}
            <div x-show="step === 'phone'" class="space-y-3">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Номер
                        телефона</label>
                    <input type="tel" x-model="phone" placeholder="+7 999 123 45 67"
                        class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 px-4 py-2.5 text-sm focus:ring-2 focus:ring-[#6C3CE1] focus:border-transparent dark:text-white"
                        @keydown.enter.prevent="sendCode()">
                </div>
                <button type="button" @click="sendCode()" :disabled="loading || phone.length < 7"
                    class="w-full bg-[#6C3CE1] hover:bg-[#5A2DC7] disabled:opacity-50 text-white font-medium py-2.5 px-4 rounded-lg transition-colors duration-200 flex items-center justify-center gap-2">
                    <svg x-show="loading" class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4">
                        </circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z">
                        </path>
                    </svg>
                    <span x-text="loading ? 'Отправка...' : 'Получить код в MAX'"></span>
                </button>
            </div>

            {{-- Step 2: Code --}}
            <div x-show="step === 'code'" class="space-y-3">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Код из MAX</label>
                    <input type="text" x-model="code" placeholder="000000" maxlength="6" inputmode="numeric"
                        pattern="[0-9]*"
                        class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 px-4 py-2.5 text-sm text-center text-2xl tracking-[0.5em] font-mono focus:ring-2 focus:ring-[#6C3CE1] focus:border-transparent dark:text-white"
                        @keydown.enter.prevent="verifyCode()">
                </div>
                <button type="button" @click="verifyCode()" :disabled="loading || code.length !== 6"
                    class="w-full bg-[#6C3CE1] hover:bg-[#5A2DC7] disabled:opacity-50 text-white font-medium py-2.5 px-4 rounded-lg transition-colors duration-200 flex items-center justify-center gap-2">
                    <svg x-show="loading" class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4">
                        </circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z">
                        </path>
                    </svg>
                    <span x-text="loading ? 'Проверка...' : 'Войти'"></span>
                </button>
                <button type="button" @click="reset()"
                    class="w-full text-sm text-gray-500 hover:text-gray-700 dark:hover:text-gray-300 transition-colors">
                    ← Другой номер
                </button>
            </div>
        </div>

        {{-- No messenger configured --}}
        @if(!config('services.telegram.bot_token') && !config('services.max.bot_token'))
            <div
                class="text-sm text-yellow-600 bg-yellow-50 dark:bg-yellow-900/20 dark:text-yellow-400 p-3 rounded-lg text-center">
                Мессенджеры не настроены.<br>Укажите TELEGRAM_BOT_TOKEN или MAX_BOT_TOKEN в .env
            </div>
        @endif
    </div>

    <div class="flex items-center gap-4">
        <div class="flex-1 border-t border-gray-200 dark:border-gray-700"></div>
        <span class="text-xs text-gray-400 uppercase">или email</span>
        <div class="flex-1 border-t border-gray-200 dark:border-gray-700"></div>
    </div>

    <x-filament-panels::form wire:submit="authenticate">
        {{ $this->form }}

        <x-filament-panels::form.actions :actions="$this->getCachedFormActions()"
            :full-width="$this->hasFullWidthFormActions()" />
    </x-filament-panels::form>

    {{ \Filament\Support\Facades\FilamentView::renderHook(\Filament\View\PanelsRenderHook::AUTH_LOGIN_FORM_AFTER, scopes: $this->getRenderHookScopes()) }}
</x-filament-panels::page.simple>