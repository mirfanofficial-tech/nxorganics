<x-filament-panels::page>
    <form wire:submit="save" class="nx-settings-form">
        {{ $this->form }}

        <div class="nx-savebar">
            <span class="nx-savebar__hint">Changes go live on the website as soon as you save.</span>
            <x-filament::button type="submit" icon="heroicon-m-check" size="lg">
                Save changes
            </x-filament::button>
        </div>
    </form>
</x-filament-panels::page>
