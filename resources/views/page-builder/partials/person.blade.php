{{--
    Author of a testimonial: photo (or initial) when the avatars element is
    on, name and role when the roles element is on.

    - `person`: repeater item with name, role and avatar;
    - `size`: size classes of the photo (default size-11);
    - `class`: extra classes of the row.
--}}
<figcaption @class(['flex items-center gap-3', $class ?? null])>
    @if ($elements['avatars'] ?? true)
        @if ($avatarUrl = $pb->image($person['avatar']))
            <img src="{{ $avatarUrl }}" alt="{{ $person['name'] }}" class="{{ $size ?? 'size-11' }} rounded-full object-cover" loading="lazy">
        @else
            <span class="{{ $size ?? 'size-11' }} flex shrink-0 items-center justify-center rounded-full bg-(--b-accent)/10 font-semibold text-(--b-accent)">{{ mb_substr((string) $person['name'], 0, 1) }}</span>
        @endif
    @endif
    <span>
        <span class="block font-semibold text-(--b-heading)">{{ $person['name'] }}</span>
        @if (($elements['roles'] ?? true) && filled($person['role']))
            <span class="block text-sm">{{ $person['role'] }}</span>
        @endif
    </span>
</figcaption>
