{{--
    Main and secondary buttons of a block. The main one shows unless the
    block has a `button` element switched off.

    - `align`: start (default) or center;
    - `class`: extra classes of the row.
--}}
@if (($elements['button'] ?? true) || ($elements['secondary_button'] ?? false))
    <div @class(['flex flex-wrap items-center gap-3', 'justify-center' => ($align ?? 'start') === 'center', $class ?? null])>
        @if ($elements['button'] ?? true)
            @include('page-builder.partials.button', ['button' => $data['button'], 'class' => $buttonClass ?? 'pb-btn'])
        @endif
        @if ($elements['secondary_button'] ?? false)
            @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => $secondaryClass ?? 'pb-btn-secondary'])
        @endif
    </div>
@endif
