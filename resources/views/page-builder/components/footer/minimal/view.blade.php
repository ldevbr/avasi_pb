<div class="pb-container flex flex-col items-center gap-4 text-sm md:flex-row md:justify-between">
    @include('page-builder.partials.brand', ['class' => 'font-heading font-bold text-(--b-heading)', 'logoClass' => 'h-7 w-auto'])
    @if ($elements['menu'])
        @include('page-builder.partials.footer-links', ['menuId' => $data['menu'], 'label' => $data['brand'], 'class' => 'flex flex-wrap justify-center gap-x-5 gap-y-2'])
    @endif
    <p>{{ $data['copyright'] }}</p>
</div>
