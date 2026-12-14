<div class="pb-container max-w-3xl text-center">
    @if ($elements['badge'] && filled($data['badge']))
        <span class="mb-5 inline-block rounded-full bg-(--b-accent)/10 px-3 py-1 text-sm font-semibold text-(--b-accent)">{{ $data['badge'] }}</span>
    @endif
    <h1 class="pb-display">{{ $data['title'] }}</h1>
    @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="pb-lead mx-auto mt-6 max-w-2xl">{{ $data['subtitle'] }}</p>
    @endif
    <div class="mt-9 flex flex-wrap justify-center gap-3">
        @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn'])
        @if ($elements['secondary_button'])
            @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary'])
        @endif
    </div>
</div>
