<div class="overflow-x-clip">
    <div class="container mx-auto px-4">
        <h1 class="font-heading tracking-tight text-(--b-heading) text-center text-4xl md:text-6xl font-medium max-w-lg md:max-w-3xl mx-auto mb-6">{{ $data['title'] }}</h1>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="tracking-tight text-(--b-heading) text-center text-lg mb-10">{{ $data['subtitle'] }}</p>
        @endif
        <div class="flex flex-wrap justify-center gap-4 pb-16">
            @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary h-16 px-6 py-4 inline-flex items-center justify-center tracking-tight font-bold'])
            @if ($elements['secondary_button'])
            @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary h-16 border px-6 py-4 inline-flex items-center justify-center tracking-tight font-bold'])
            @endif
        </div>
    </div>
</div>
