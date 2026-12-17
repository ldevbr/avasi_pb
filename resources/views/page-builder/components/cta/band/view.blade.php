<div class="pb-container">
    @include('page-builder.partials.heading', ['width' => 'max-w-3xl'])
    @include('page-builder.partials.actions', ['align' => 'center', 'class' => 'mt-8'])
    @if ($elements['note'] && filled($data['note']))
        <p class="mt-4 text-center text-sm opacity-90">{{ $data['note'] }}</p>
    @endif
</div>
