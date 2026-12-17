<div class="pb-container">
    <div class="grid gap-10 md:grid-cols-4">
        <div class="md:pe-6">
            @include('page-builder.partials.brand', ['class' => 'font-heading text-lg font-bold text-(--b-heading)'])
            @if ($elements['subtitle'] && filled($data['subtitle']))
                <p class="mt-3 text-sm leading-relaxed">{{ $data['subtitle'] }}</p>
            @endif
        </div>
        @if ($elements['menu'])
            @foreach (['menu', 'menu_2', 'menu_3'] as $menuField)
                @continue ($menuField !== 'menu' && $data[$menuField] === null)
                @include('page-builder.partials.footer-links', ['menuId' => $data[$menuField], 'label' => $data['brand'], 'class' => 'flex flex-col items-start gap-3'])
            @endforeach
        @endif
    </div>
    <div class="mt-12 flex flex-col gap-2 border-t border-border pt-6 text-sm md:flex-row md:justify-between">
        <p>{{ $data['copyright'] }}</p>
        @if ($elements['note'] && filled($data['note']))
            <p>{{ $data['note'] }}</p>
        @endif
    </div>
</div>
