@if ($elements['background'])
    @include('page-builder.partials.image', ['image' => $data['background'], 'role' => 'photo', 'frame' => 'absolute inset-0 size-full'])
    <div class="absolute inset-0 bg-(--b-background)/70" aria-hidden="true"></div>
@endif
<div class="pb-container relative py-6 md:py-10">
    @include('page-builder.partials.heading', ['width' => 'max-w-3xl'])
    @include('page-builder.partials.actions', ['align' => 'center', 'class' => 'mt-8'])
    @if ($elements['note'] && filled($data['note']))
        <p class="mt-4 text-center text-sm opacity-90">{{ $data['note'] }}</p>
    @endif
</div>
