<div class="pb-container">
    <div class="flex flex-col gap-6 md:flex-row md:items-start md:justify-between">
        <div class="max-w-md">
            @include('page-builder.partials.brand', ['class' => 'font-heading text-lg font-bold text-(--b-heading)'])
            @if ($elements['subtitle'] && filled($data['subtitle']))
                <p class="mt-2 text-sm leading-relaxed">{{ $data['subtitle'] }}</p>
            @endif
        </div>
        @if ($elements['menu'])
            @include('page-builder.partials.footer-links', ['menuId' => $data['menu'], 'label' => $data['brand']])
        @endif
    </div>
    @if (filled($data['copyright']) || ($elements['note'] && filled($data['note'])))
        <div class="mt-8 flex flex-col gap-2 border-t border-border pt-6 text-sm md:flex-row md:justify-between">
            <p>{{ $data['copyright'] }}</p>
            @if ($elements['note'] && filled($data['note']))
                <p>{{ $data['note'] }}</p>
            @endif
        </div>
    @endif
</div>
