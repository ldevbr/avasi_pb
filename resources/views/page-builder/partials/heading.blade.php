{{--
    Badge, title (with its highlighted part) and subtitle of a section, read
    from the block data and elements.

    - `align`: center (default) or left;
    - `tag`: h2 (default) or h1 (opening of the page, larger type);
    - `width`: max width of the group (default max-w-2xl);
    - `class`: extra classes of the wrapper.
--}}
@php
    $align ??= 'center';
    $tag = ($tag ?? 'h2') === 'h1' ? 'h1' : 'h2';
@endphp
<div @class([$width ?? 'max-w-2xl', 'mx-auto text-center' => $align === 'center', $class ?? null])>
    @if (($elements['badge'] ?? false) && filled($data['badge'] ?? null))
        <span class="mb-5 inline-block rounded-full bg-(--b-accent)/10 px-3 py-1 text-sm font-semibold text-(--b-accent)">{{ $data['badge'] }}</span>
    @endif
    @if (($elements['title'] ?? true) && filled($data['title'] ?? null))
        <{{ $tag }} @class(['pb-display' => $tag === 'h1', 'pb-title' => $tag === 'h2'])>{{ $data['title'] }}@if (filled($data['title_highlight'] ?? null)) <span class="text-(--b-accent)">{{ $data['title_highlight'] }}</span>@endif</{{ $tag }}>
    @endif
    @if (($elements['subtitle'] ?? false) && filled($data['subtitle'] ?? null))
        <p @class(['mt-5', 'pb-lead' => $tag === 'h1', 'text-lg leading-relaxed' => $tag === 'h2', 'mx-auto' => $align === 'center'])>{{ $data['subtitle'] }}</p>
    @endif
</div>
