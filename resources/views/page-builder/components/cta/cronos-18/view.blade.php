<div class="mb-48 overflow-x-clip">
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
        <div class="flex flex-wrap justify-center gap-4 mb-20">
            @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn w-full sm:w-auto'])
            @if ($elements['secondary_button'])
            @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn w-full sm:w-auto'])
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
                    <h2 class="pb-heading text-center mb-4 text-(--b-background)">{{ $item['title'] }}</h2>
                    <p class="text-(--b-background) max-w-xs mx-auto text-center">{{ $item['text'] }}</p>
                </div>
            </div>
            @endforeach
            </div>
        @endif
    </div>
</div>
