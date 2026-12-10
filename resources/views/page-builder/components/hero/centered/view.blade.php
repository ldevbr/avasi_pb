<div class="mx-auto max-w-3xl px-5 text-center md:px-8">
    @if ($elements['badge'] && filled($data['badge']))
        <span class="mb-5 inline-block rounded-full bg-(--b-accent)/10 px-3 py-1 text-sm font-semibold text-(--b-accent)">{{ $data['badge'] }}</span>
    @endif
    <h1 class="font-heading text-4xl leading-tight font-bold tracking-tight text-(--b-heading) md:text-6xl">{{ $data['title'] }}</h1>
    @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="mx-auto mt-6 max-w-2xl text-lg leading-relaxed md:text-xl">{{ $data['subtitle'] }}</p>
    @endif
    <div class="mt-9 flex flex-wrap justify-center gap-3">
        @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn'])
        @if ($elements['secondary_button'])
            @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary'])
        @endif
    </div>
</div>
