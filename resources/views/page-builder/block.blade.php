<section
    id="pb-{{ $block['id'] }}"
    data-pb-block="{{ $block['id'] }}"
    @if ($pb->editor) data-pb-label="{{ $component->label() }}" @endif
    style="{{ $variables }}"
    @class([
        'relative bg-(--b-background) text-(--b-text)',
        'py-6 md:py-8' => $block['spacing'] === 'sm',
        'py-14 md:py-20' => $block['spacing'] === 'md',
        'py-20 md:py-28' => $block['spacing'] === 'lg',
        'max-md:hidden' => ! $block['visibility']['mobile'],
        'md:hidden' => ! $block['visibility']['desktop'],
    ])
>
    @if (filled($block['anchor'] ?? null))
        <span id="{{ $block['anchor'] }}" class="absolute top-0" aria-hidden="true"></span>
    @endif
    @include($component->view(), ['data' => $block['data'], 'elements' => $block['elements']])
</section>
