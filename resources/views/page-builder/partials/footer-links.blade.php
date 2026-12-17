{{--
    Links of a site menu in a footer (items and their children, flat).

    - `menuId`: the menu;
    - `label`: accessible name of the nav;
    - `class`: classes of the nav (default: wrapping row).
--}}
@php($footerItems = $pb->menu($menuId))
<nav class="{{ $class ?? 'flex flex-wrap gap-x-6 gap-y-2' }}" aria-label="{{ $label }}">
    @foreach ($footerItems as $item)
        <a href="{{ $item['href'] ?? '#' }}" @if ($item['new_tab']) target="_blank" rel="noopener" @endif @class(['text-sm hover:text-(--b-accent)', 'max-md:hidden' => ! $item['show_mobile'], 'md:hidden' => ! $item['show_desktop']])>{{ $item['label'] }}</a>
        @foreach ($item['children'] as $child)
            <a href="{{ $child['href'] ?? '#' }}" @if ($child['new_tab']) target="_blank" rel="noopener" @endif class="text-sm hover:text-(--b-accent)">{{ $child['label'] }}</a>
        @endforeach
    @endforeach
</nav>
