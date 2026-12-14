{{--
    Menu button of navigation blocks, the same for every kit: opens the site
    menu (and the block button) under the bar, without JavaScript. `class`
    says where it shows (`lg:hidden` when the bar already lists the menu on
    large screens, empty when the menu only lives here).
--}}
@php
    $items = $pb->menu($menu ?? null);
    $hasButton = filled($button['text'] ?? null);
@endphp
@if ($items !== [] || $hasButton)
    <details class="group {{ $class ?? '' }}">
        <summary class="flex size-10 cursor-pointer list-none items-center justify-center rounded-md text-(--b-heading) ring-1 ring-(--b-text)/25 [&::-webkit-details-marker]:hidden" aria-label="{{ __('components.navigation.open_menu') }}">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" class="size-5 group-open:hidden" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" /></svg>
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" class="hidden size-5 group-open:block" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" /></svg>
        </summary>
        <div class="absolute inset-x-0 top-full z-30 bg-(--b-surface) py-4 shadow-lg ring-1 ring-(--b-text)/10">
            <div class="pb-container flex flex-col">
                @foreach ($items as $item)
                    @continue (! $item['show_mobile'])
                    @if ($item['children'] === [])
                        <a href="{{ $item['href'] ?? '#' }}" @if ($item['new_tab']) target="_blank" rel="noopener" @endif @class(['pb-nav-link block py-2', 'text-(--b-accent)' => $item['style'] === 'button'])>{{ $item['label'] }}</a>
                    @else
                        <p class="pb-eyebrow pt-3 pb-1 opacity-70">{{ $item['label'] }}</p>
                        @foreach ($item['children'] as $child)
                            @continue (! $child['show_mobile'])
                            <a href="{{ $child['href'] ?? '#' }}" @if ($child['new_tab']) target="_blank" rel="noopener" @endif class="pb-nav-link block py-2 ps-3">{{ $child['label'] }}</a>
                        @endforeach
                    @endif
                @endforeach
                @if ($hasButton)
                    <div class="pt-3">
                        @include('page-builder.partials.button', ['button' => $button, 'class' => 'pb-btn w-full'])
                    </div>
                @endif
            </div>
        </div>
    </details>
@endif
