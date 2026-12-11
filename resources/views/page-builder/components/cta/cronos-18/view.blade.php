<div class="mb-48 overflow-x-clip">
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
        <div class="flex flex-wrap justify-center gap-4 mb-20">
            @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn px-6 py-3 block text-center w-full sm:w-auto text-sm font-bold'])
            @if ($elements['secondary_button'])
            @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn px-6 py-3 block text-center w-full sm:w-auto text-sm font-bold'])
            @endif
        </div>
        @if ($elements['items'] && filled($data['items']))
        <div class="flex flex-wrap">
            @foreach ($data['items'] as $item)
            <div class="w-full lg:w-1/3">
                <div class="bg-(--b-heading) py-20 px-8 shadow-lg text-(--b-background)">
                    <span class="mb-6 flex justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewbox="0 0 48 48" fill="none">
                            <path d="M14 40H40" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                            <path d="M8 40V34L34 8L40 14L14 40H8Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                            <path d="M34 20L28 14" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                    </span>
                    <h2 class="text-xl text-center mb-4 text-(--b-heading)">{{ $item['title'] }}</h2>
                    <p class="text-(--b-background) max-w-xs mx-auto text-center">{{ $item['text'] }}</p>
                </div>
            </div>
            @endforeach
            </div>
        @endif
    </div>
</div>
