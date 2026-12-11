<div class="bg-no-repeat bg-cover bg-center overflow-x-clip">
    <div class="container mx-auto px-4">
        @if ($elements['badge'] && filled($data['badge']))
        <div class="flex justify-center mb-6">
            <div class="bg-(--b-accent) py-1 px-2 text-xs text-(--b-button-text) font-bold inline-block">{{ $data['badge'] }}</div>
        </div>
        @endif
        <h1 class="font-heading text-(--b-heading) text-center text-4xl lg:text-5xl font-bold max-w-2xl lg:max-w-5xl mx-auto mb-4">{{ $data['title'] }}</h1>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="text-(--b-accent) text-center max-w-xl mx-auto mb-6">{{ $data['subtitle'] }}</p>
        @endif
        <div class="flex flex-wrap justify-center gap-4">
            @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn px-6 py-3 block text-center w-full sm:w-auto text-sm font-bold'])
            @if ($elements['secondary_button'])
            @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn px-6 py-3 block text-center w-full sm:w-auto text-sm font-bold'])
            @endif
        </div>
    </div>
</div>
