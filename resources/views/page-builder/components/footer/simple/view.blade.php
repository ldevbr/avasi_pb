@php($items = $elements['menu'] ? $pb->menu($data['menu']) : [])
<div class="mx-auto max-w-6xl px-5 md:px-8">
    <div class="flex flex-col gap-6 md:flex-row md:items-start md:justify-between">
        <div class="max-w-md">
            <p class="font-heading text-lg font-bold text-(--b-heading)">{{ $data['brand'] }}</p>
            @if ($elements['text'] && filled($data['text']))
                <p class="mt-2 text-sm leading-relaxed">{{ $data['text'] }}</p>
            @endif
        </div>
        @if ($items !== [])
            <nav class="flex flex-wrap gap-x-6 gap-y-2" aria-label="{{ $data['brand'] }}">
                @foreach ($items as $item)
                    @if ($item['href'] !== null)
                        <a href="{{ $item['href'] }}" @if ($item['new_tab']) target="_blank" rel="noopener" @endif @class(['text-sm hover:text-(--b-accent)', 'max-md:hidden' => ! $item['show_mobile'], 'md:hidden' => ! $item['show_desktop']])>{{ $item['label'] }}</a>
                    @endif
                    @foreach ($item['children'] as $child)
                        <a href="{{ $child['href'] ?? '#' }}" @if ($child['new_tab']) target="_blank" rel="noopener" @endif class="text-sm hover:text-(--b-accent)">{{ $child['label'] }}</a>
                    @endforeach
                @endforeach
            </nav>
        @endif
    </div>
    @if (filled($data['copyright']))
        <p class="mt-8 border-t border-border pt-6 text-sm">{{ $data['copyright'] }}</p>
    @endif
</div>
