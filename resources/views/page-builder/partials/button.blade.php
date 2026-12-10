@if (filled($button['text'] ?? null))
    <a
        href="{{ $pb->href($button['link'] ?? null) ?? '#' }}"
        class="{{ $class }}"
        @if ($pb->opensInNewTab($button['link'] ?? null)) target="_blank" rel="noopener" @endif
    >{{ $button['text'] }}</a>
@endif
