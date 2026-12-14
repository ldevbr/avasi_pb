<div class="overflow-x-clip">
    <div class="pb-container">
        <div class="flex flex-wrap items-center justify-center">
            <div class="hidden lg:block">
            </div>
            <div class="mb-10 flex lg:hidden justify-center w-full">
            </div>
            <div class="flex-1 w-full">
                @if ($elements['badge'] && filled($data['badge']))
                <div class="flex justify-center mb-6">
                    <div class="pb-eyebrow bg-(--b-heading)/10 py-1 px-2 text-(--b-heading) inline-block">{{ $data['badge'] }}</div>
                </div>
                @endif
                <div class="overflow-hidden">
                    <h2 class="pb-title mb-12 text-(--b-heading)">{{ $data['title'] }}</h2>
                        @if ($elements['items'] && filled($data['items']))
                        <div class="flex -mx-4 overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                        @foreach ($data['items'] as $item)
                        <div class="shrink-0 px-4 w-full snap-start">
                            <h1 class="pb-heading pb-container text-(--b-heading) text-center max-w-2xl mb-4">{{ $item['title'] }}</h1>
                            <p class="text-(--b-accent) text-center max-w-xl mx-auto mb-6">{{ $item['text'] }}</p>
                        </div>
                        @endforeach
                        </div>
                        @endif
                </div>
                <div class="flex justify-center">
                    @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn w-full sm:w-auto'])
                </div>
            </div>
            <div class="hidden lg:block">
            </div>
        </div>
    </div>
</div>
