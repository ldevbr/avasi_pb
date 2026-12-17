{{--
    Logo (when the logo element is on and a picture was uploaded) or the
    brand name in text.

    - `class`: classes of the text brand (default text-xl);
    - `logoClass`: classes of the logo image (default h-9 w-auto).
--}}
@if (($elements['logo'] ?? false) && ($logoUrl = $pb->image($data['logo'])))
    <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="{{ $logoClass ?? 'h-9 w-auto' }}">
@else
    <span class="{{ $class ?? 'font-heading text-xl font-bold text-(--b-heading)' }}">{{ $data['brand'] }}</span>
@endif
