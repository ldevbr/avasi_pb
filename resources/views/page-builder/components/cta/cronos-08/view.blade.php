<div class="bg-no-repeat bg-cover bg-center overflow-x-clip">
    <div class="pb-container">
        @if ($elements['badge'] && filled($data['badge']))
        <div class="flex justify-center mb-6">
            <div class="pb-eyebrow bg-(--b-heading)/10 py-1 px-2 text-(--b-heading) inline-block">{{ $data['badge'] }}</div>
        </div>
        @endif
        <h1 class="pb-title pb-container text-(--b-heading) text-center max-w-2xl mb-4">{{ $data['title'] }}</h1>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="pb-lead text-(--b-accent) text-center max-w-xl mx-auto mb-6">{{ $data['subtitle'] }}</p>
        @endif
        <div class="flex flex-wrap justify-center gap-4">
            @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn w-full sm:w-auto'])
            @if ($elements['secondary_button'])
            @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn w-full sm:w-auto'])
            @endif
        </div>
    </div>
</div>
