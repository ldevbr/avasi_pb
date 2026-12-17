{{--
    One logo: the uploaded picture in a logo frame, the company name (alt
    text) as a text logo when there is no picture, or the placeholder.

    - `logo`: the image field value;
    - `frame`: size classes of the frame.
--}}
@if (blank($logo['path'] ?? null) && filled($logo['alt'] ?? null))
    <span class="font-heading text-xl font-bold opacity-70">{{ $logo['alt'] }}</span>
@else
    @include('page-builder.partials.image', ['image' => $logo, 'role' => 'logo', 'frame' => $frame])
@endif
