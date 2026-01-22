<x-filament-panels::page.simple>
    @if (filament()->hasRegistration())
        <x-slot name="subheading">
            {{ __('filament-panels::pages/auth/login.actions.register.before') }}

            {{ $this->registerAction }}
        </x-slot>
    @endif

    {{ \Filament\Support\Facades\FilamentView::renderHook(\Filament\View\PanelsRenderHook::AUTH_LOGIN_FORM_BEFORE, scopes: $this->getRenderHookScopes()) }}

    <x-filament-panels::form id="form" wire:submit="authenticate">
        {{ $this->form }}

        <x-filament-panels::form.actions :actions="$this->getCachedFormActions()" :full-width="$this->hasFullWidthFormActions()" />
        @if (session('error'))
            <div class="mb-4 text-sm text-red-600">
                {{ session('error') }}
            </div>
        @endif

    </x-filament-panels::form>

    {{-- Tambahin tombol login dengan Google --}}
    <div class="mt-4">
        <x-filament::button color="danger" tag="a" href="{{ route('auth.redirect') }}" class="w-full">
            <x-slot name="icon">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                    <path
                        d="M21.35 11.1h-9.18v2.95h5.67c-.25 1.49-1.53 4.36-5.67 4.36-3.42 0-6.23-2.83-6.23-6.34s2.81-6.34 6.23-6.34c1.94 0 3.23.83 3.97 1.54l2.72-2.63C17.56 3.4 15.16 2.34 12 2.34c-5.18 0-9.39 4.28-9.39 9.56s4.21 9.56 9.39 9.56c5.43 0 9.04-3.83 9.04-9.21 0-.62-.07-1.08-.16-1.55z" />
                </svg>
            </x-slot>
            Login with Google
        </x-filament::button>
    </div>

    {{ \Filament\Support\Facades\FilamentView::renderHook(\Filament\View\PanelsRenderHook::AUTH_LOGIN_FORM_AFTER, scopes: $this->getRenderHookScopes()) }}
</x-filament-panels::page.simple>
