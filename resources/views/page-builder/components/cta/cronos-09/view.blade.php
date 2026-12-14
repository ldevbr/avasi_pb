<div class="overflow-x-clip">
    <div class="pb-container">
        @if ($elements['badge'] && filled($data['badge']))
        <div class="flex justify-center mb-6">
            <div class="pb-eyebrow bg-(--b-accent)/10 py-1 px-2 inline-block">{{ $data['badge'] }}</div>
        </div>
        @endif
        <h1 class="pb-title pb-container text-center max-w-2xl mb-4 text-(--b-heading)">{{ $data['title'] }}</h1>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="pb-lead text-(--b-text) text-center max-w-xl mx-auto mb-6">{{ $data['subtitle'] }}</p>
        @endif
        <div class="flex flex-wrap justify-center gap-4 mb-16">
            @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn w-full sm:w-auto'])
            @if ($elements['secondary_button'])
            @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn w-full sm:w-auto'])
            @endif
        </div>
        @if ($elements['image'])
        <div class="relative">
            @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'relative w-full h-full'])
        </div>
        @endif
    </div>
</div>
