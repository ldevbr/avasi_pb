{{--
    Block image inside a frame that keeps the same size with or without an
    uploaded picture, so any picture (wide, tall, square) fits the layout:
    photos and avatars are cropped to the frame, logos are contained.

    - `image`: the field value;
    - `role`: photo (default), avatar or logo; picks the placeholder drawn in
      the block colors while nothing was uploaded;
    - `frame`: classes that size and place the frame (width, aspect ratio,
      radius, position). Views written before the frame pass
      `placeholderClass` instead.
--}}
@php
    $role ??= 'photo';
    $frame ??= $placeholderClass ?? 'w-full aspect-[4/3]';
    $url = $pb->image($image);
@endphp
<span class="pb-frame {{ $frame }}" data-pb-image="{{ $role }}">
    @if ($url)
        <img src="{{ $url }}" alt="{{ $image['alt'] ?? '' }}" loading="lazy">
    @else
        @include('page-builder.partials.placeholder', ['role' => $role])
    @endif
</span>
