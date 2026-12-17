{{--
    Desktop links of a site menu, with dropdowns for items with children.

    - `items`: menu items from `$pb->menu()`;
    - `label`: accessible name of the nav;
    - `class`: classes of the nav (default: hidden on mobile, centered row).
--}}
<nav class="{{ $class ?? 'hidden flex-1 items-center justify-center gap-7 md:flex' }}" aria-label="{{ $label }}">
    @foreach ($items as $item)
        @continue (! $item['show_desktop'])
        @if ($item['children'] !== [])
            <div class="group relative">
                <span class="flex cursor-default items-center gap-1 text-sm font-medium text-(--b-heading)">
                    {{ $item['label'] }}
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-4 opacity-60" aria-hidden="true"><path fill-rule="evenodd" d="M5.22 8.22a.75.75 0 0 1 1.06 0L10 11.94l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 9.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" /></svg>
                </span>
                <div class="invisible absolute top-full left-1/2 z-20 min-w-48 -translate-x-1/2 pt-3 opacity-0 transition group-focus-within:visible group-focus-within:opacity-100 group-hover:visible group-hover:opacity-100">
                    <div class="pb-card bg-(--b-surface) p-2 shadow-lg ring-1 ring-(--b-text)/10">
                        @foreach ($item['children'] as $child)
                            @continue (! $child['show_desktop'])
                            <a href="{{ $child['href'] ?? '#' }}" @if ($child['new_tab']) target="_blank" rel="noopener" @endif class="block rounded-md px-3 py-2 text-sm text-(--b-heading) hover:bg-(--b-accent)/10">{{ $child['label'] }}</a>
                        @endforeach
                    </div>
                </div>
            </div>
        @elseif ($item['style'] === 'button')
            <a href="{{ $item['href'] ?? '#' }}" @if ($item['new_tab']) target="_blank" rel="noopener" @endif class="pb-btn pb-btn-sm">{{ $item['label'] }}</a>
        @else
            <a href="{{ $item['href'] ?? '#' }}" @if ($item['new_tab']) target="_blank" rel="noopener" @endif class="pb-nav-link">{{ $item['label'] }}</a>
        @endif
    @endforeach
</nav>
