<x-filament-panels::page>
    <form wire:submit="save">
        {{ $this->form }}

        @if (\App\Filament\Pages\SiteContent::userCanEdit())
            <div class="mt-6">
                <x-filament::button type="submit">
                    Save changes
                </x-filament::button>
            </div>
        @else
            <p class="mt-6 text-sm text-gray-500 dark:text-gray-400">
                You have read-only access. Ask an administrator to change your role to edit this content.
            </p>
        @endif
    </form>
</x-filament-panels::page>
