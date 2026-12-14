<div class="overflow-x-clip">
    <div class="pb-container">
        <h1 class="pb-title text-(--b-heading) text-center max-w-lg md:max-w-3xl mx-auto mb-6">{{ $data['title'] }}</h1>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="pb-lead text-(--b-heading) text-center mb-10">{{ $data['subtitle'] }}</p>
        @endif
        <div class="flex flex-wrap justify-center gap-4 pb-16">
            @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary'])
            @if ($elements['secondary_button'])
            @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary'])
            @endif
        </div>
    </div>
</div>
