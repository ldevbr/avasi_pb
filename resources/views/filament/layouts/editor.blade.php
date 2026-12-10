{{-- Full-screen layout: Filament assets, notifications and modals, without sidebar or topbar. --}}
<x-filament-panels::layout.base :livewire="$livewire">
    {{ $slot }}
</x-filament-panels::layout.base>
