<x-filament-panels::page.simple>
    @if (filament()->hasRegistration())
        <x-slot name="subheading">
            {{ __('filament-panels::pages/auth/login.actions.register.before') }}

            {{ $this->registerAction }}
        </x-slot>
    @endif

    {{ \Filament\Support\Facades\FilamentView::renderHook(\Filament\View\PanelsRenderHook::AUTH_LOGIN_FORM_BEFORE, scopes: $this->getRenderHookScopes()) }}

    <div class="flex flex-col gap-4 text-center">
        <p class="text-sm text-gray-600 dark:text-gray-400">--- OR ---</p>
        @if(env('TELEGRAM_BOT_USERNAME'))
            <div class="flex justify-center">
                <script async src="https://telegram.org/js/telegram-widget.js?22"
                    data-telegram-login="{{ env('TELEGRAM_BOT_USERNAME') }}" data-size="large"
                    data-auth-url="{{ url('/auth/telegram/callback') }}" data-request-access="write"></script>
            </div>
            <p class="text-xs text-gray-500">Note: Telegram Login requires HTTPS (e.g. ngrok)</p>
        @else
            <div class="text-sm text-yellow-600 bg-yellow-50 p-2 rounded">
                Telegram Login not configured. <br> Set TELEGRAM_BOT_USERNAME in .env
            </div>
        @endif
    </div>

    <x-filament-panels::form wire:submit="authenticate">
        {{ $this->form }}

        <x-filament-panels::form.actions :actions="$this->getCachedFormActions()"
            :full-width="$this->hasFullWidthFormActions()" />
    </x-filament-panels::form>

    {{ \Filament\Support\Facades\FilamentView::renderHook(\Filament\View\PanelsRenderHook::AUTH_LOGIN_FORM_AFTER, scopes: $this->getRenderHookScopes()) }}
</x-filament-panels::page.simple>