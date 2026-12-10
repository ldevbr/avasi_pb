<x-filament-panels::page>
    <x-filament::section>
        <div wire:key="library-{{ md5(json_encode($this->catalog()['saved'])) }}">
            @include('filament.page-builder.component-store', ['catalog' => $this->catalog(), 'canAdd' => false])
        </div>
    </x-filament::section>
</x-filament-panels::page>
