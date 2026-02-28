<x-filament-panels::page>

    <div class="flex items-center justify-between mb-4">
        <a href="{{ url('/') }}"
           target="_blank"
           class="inline-flex items-center gap-2 text-sm text-primary-600 hover:underline">
            <x-heroicon-o-arrow-top-right-on-square class="w-4 h-4"/>
            Preview Landing Page
        </a>
    </div>

    <form wire:submit.prevent="save">

        {{ $this->form }}

        <div class="mt-6 flex justify-end">
            <x-filament::button type="submit" size="lg" icon="heroicon-o-check">
                Save Landing Page
            </x-filament::button>
        </div>

    </form>

    <x-filament-actions::modals/>

</x-filament-panels::page>
