{{--
    Row of logos, each in a logo frame (placeholder while nothing was
    uploaded).

    - `logos`: repeater items with a `logo` image;
    - `frame`: size classes of each frame (default h-10 w-28);
    - `class`: classes of the row.
--}}
<div @class([$class ?? 'flex flex-wrap items-center justify-center gap-x-10 gap-y-6'])>
    @foreach ($logos as $item)
        @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => $frame ?? 'h-10 w-28'])
    @endforeach
</div>
