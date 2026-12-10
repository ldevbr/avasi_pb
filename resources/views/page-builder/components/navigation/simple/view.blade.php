@php($items = $elements['menu'] ? $pb->menu($data['menu']) : [])
<div class="relative mx-auto flex max-w-6xl items-center justify-between gap-6 px-5 md:px-8">
    @if ($elements['logo'] && ($logo = $pb->image($data['logo'])))
        <img src="{{ $logo }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-9 w-auto">
    @else
        <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
    @endif

    @if ($items !== [])
        <nav class="hidden flex-1 items-center justify-center gap-7 md:flex" aria-label="{{ $data['brand'] }}">
            @foreach ($items as $item)
                @continue (! $item['show_desktop'])
                @if ($item['children'] !== [])
                    <div class="group relative">
                        <span class="flex cursor-default items-center gap-1 text-sm font-medium text-(--b-heading)">
                            {{ $item['label'] }}
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-4 opacity-60" aria-hidden="true"><path fill-rule="evenodd" d="M5.22 8.22a.75.75 0 0 1 1.06 0L10 11.94l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 9.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" /></svg>
                        </span>
                        <div class="invisible absolute top-full left-1/2 z-20 min-w-48 -translate-x-1/2 pt-3 opacity-0 transition group-focus-within:visible group-focus-within:opacity-100 group-hover:visible group-hover:opacity-100">
                            <div class="pb-card bg-(--b-surface) p-2 shadow-lg ring-1 ring-border">
                                @foreach ($item['children'] as $child)
                                    @continue (! $child['show_desktop'])
                                    <a href="{{ $child['href'] ?? '#' }}" @if ($child['new_tab']) target="_blank" rel="noopener" @endif class="block rounded-md px-3 py-2 text-sm text-(--b-heading) hover:bg-(--b-accent)/10">{{ $child['label'] }}</a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @elseif ($item['style'] === 'button')
                    <a href="{{ $item['href'] ?? '#' }}" @if ($item['new_tab']) target="_blank" rel="noopener" @endif class="pb-btn px-4 py-2 text-sm">{{ $item['label'] }}</a>
                @else
                    <a href="{{ $item['href'] ?? '#' }}" @if ($item['new_tab']) target="_blank" rel="noopener" @endif class="text-sm font-medium text-(--b-heading) hover:text-(--b-accent)">{{ $item['label'] }}</a>
                @endif
            @endforeach
        </nav>
    @endif

    <div class="flex items-center gap-3">
        @if ($elements['button'])
            @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn px-5 py-2.5 text-sm max-md:hidden'])
        @endif

        @if ($items !== [])
            <details class="group md:hidden">
                <summary class="flex size-10 cursor-pointer list-none items-center justify-center rounded-md text-(--b-heading) ring-1 ring-border" aria-label="{{ $data['brand'] }}">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" class="size-5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" /></svg>
                </summary>
                <div class="absolute inset-x-0 top-full z-20 mt-2 bg-(--b-surface) px-5 py-4 shadow-lg ring-1 ring-border">
                    @foreach ($items as $item)
                        @continue (! $item['show_mobile'])
                        @if ($item['children'] === [])
                            <a href="{{ $item['href'] ?? '#' }}" @if ($item['new_tab']) target="_blank" rel="noopener" @endif @class(['block py-2 font-medium text-(--b-heading)', 'text-(--b-accent)' => $item['style'] === 'button'])>{{ $item['label'] }}</a>
                        @else
                            <p class="pt-2 text-xs font-semibold tracking-wide uppercase opacity-60">{{ $item['label'] }}</p>
                            @foreach ($item['children'] as $child)
                                @continue (! $child['show_mobile'])
                                <a href="{{ $child['href'] ?? '#' }}" @if ($child['new_tab']) target="_blank" rel="noopener" @endif class="block py-2 ps-3 text-(--b-heading)">{{ $child['label'] }}</a>
                            @endforeach
                        @endif
                    @endforeach
                    @if ($elements['button'])
                        <div class="pt-3">
                            @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn w-full'])
                        </div>
                    @endif
                </div>
            </details>
        @elseif ($elements['button'])
            @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn px-4 py-2 text-sm md:hidden'])
        @endif
    </div>
</div>
