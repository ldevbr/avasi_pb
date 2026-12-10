<div class="mx-auto max-w-3xl px-5 text-center md:px-8">
    <h2 class="font-heading text-3xl font-bold tracking-tight text-(--b-heading) md:text-4xl">{{ $data['title'] }}</h2>
    @if ($elements['text'] && filled($data['text']))
        <p class="mt-4 text-lg leading-relaxed opacity-90">{{ $data['text'] }}</p>
    @endif
    <div class="mt-8">
        @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn'])
    </div>
</div>
