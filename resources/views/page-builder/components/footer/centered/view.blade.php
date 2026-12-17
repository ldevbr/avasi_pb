<div class="pb-container flex flex-col items-center text-center">
    @include('page-builder.partials.brand', ['class' => 'font-heading text-xl font-bold text-(--b-heading)', 'logoClass' => 'h-10 w-auto'])
    @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="mt-3 max-w-md text-sm leading-relaxed">{{ $data['subtitle'] }}</p>
    @endif
    @if ($elements['menu'])
        @include('page-builder.partials.footer-links', ['menuId' => $data['menu'], 'label' => $data['brand'], 'class' => 'mt-6 flex flex-wrap justify-center gap-x-6 gap-y-2'])
    @endif
    @if (filled($data['copyright']))
        <p class="mt-8 text-sm">{{ $data['copyright'] }}</p>
    @endif
</div>
