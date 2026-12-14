<div class="pb-container max-w-3xl text-center">
    <h2 class="pb-title">{{ $data['title'] }}</h2>
    @if ($elements['text'] && filled($data['text']))
        <p class="mt-4 text-lg leading-relaxed opacity-90">{{ $data['text'] }}</p>
    @endif
    <div class="mt-8">
        @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn'])
    </div>
</div>
