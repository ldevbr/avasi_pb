<div class="pb-container">
    @include('page-builder.partials.heading', ['tag' => 'h1', 'width' => 'max-w-3xl'])
    @include('page-builder.partials.actions', ['align' => 'center', 'class' => 'mt-9'])
    @if ($elements['note'] && filled($data['note']))
        <p class="mt-4 text-center text-sm">{{ $data['note'] }}</p>
    @endif
</div>
