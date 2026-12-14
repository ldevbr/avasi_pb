<div class="overflow-x-clip">
    <div class="pb-container">
        @if ($elements['badge'] && filled($data['badge']))
        <div class="flex justify-center mb-6">
            <div class="pb-eyebrow bg-(--b-accent)/10 px-2 py-1 inline-block">{{ $data['badge'] }}</div>
        </div>
        @endif
        <h1 class="pb-title text-center mb-6 max-w-3xl mx-auto text-(--b-heading)">{{ $data['title'] }}</h1>
        <div class="flex flex-wrap items-center justify-center mb-6">
            <div class="hidden lg:block">
            </div>
            <div class="mb-10 flex lg:hidden justify-center w-full">
            </div>
            <div class="flex-1 w-full">
                <div class="bg-(--b-surface) p-12">
                    <div class="overflow-hidden">
                        <div class="flex -mx-4 overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                            @foreach ($data['testimonials'] as $item)
                            <div class="shrink-0 px-4 w-full snap-start">
                                <p class="pb-quote text-(--b-text) text-center mb-6 max-w-2xl mx-auto">{{ $item['quote'] }}</p>
                                @include('page-builder.partials.image', ['image' => $item['avatar'], 'role' => 'avatar', 'frame' => 'mx-auto mb-4 rounded-full w-20 h-20'])
                                <p class="pb-heading text-(--b-accent) text-center mb-1">{{ $item['name'] }}</p>
                                <p class="text-center">{{ $item['role'] }}</p>
                            </div>
                            @endforeach
                            </div>
                    </div>
                </div>
            </div>
            <div class="hidden lg:block">
            </div>
        </div>
        <div class="flex justify-center gap-2">
        </div>
    </div>
</div>
