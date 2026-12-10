{{--
    Block button with icons around the text (`before` and `after` slots),
    for components that keep the icons of the original. Same link rules as
    partials/button.blade.php: nothing is rendered without text.
--}}
@props(['pb', 'button'])
@if (filled($button['text'] ?? null))
    <a href="{{ $pb->href($button['link'] ?? null) ?? '#' }}" {{ $attributes }} @if ($pb->opensInNewTab($button['link'] ?? null)) target="_blank" rel="noopener" @endif>{{ $before ?? '' }}{{ $button['text'] }}{{ $after ?? '' }}</a>
@endif
