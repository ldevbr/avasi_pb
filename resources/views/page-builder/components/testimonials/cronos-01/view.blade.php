<div class="overflow-x-clip">
    <div class="pb-container">
        <div class="flex flex-wrap -m-4">
            <div class="w-full lg:w-1/2 p-4">
                <div class="lg:max-w-md">
                    @if ($elements['image'])
                    <div class="mb-6 relative">
                        @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'w-full h-full'])
                    </div>
                    @endif
                    <div class="flex justify-center gap-2">
                    </div>
                </div>
            </div>
            <div class="w-full lg:w-1/2 p-4">
                <div class="overflow-hidden">
                    <h2 class="pb-title mb-12 text-(--b-heading)">{{ $data['title'] }}</h2>
                        <div class="flex -mx-4 overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                        @foreach ($data['testimonials'] as $item)
                        <div class="shrink-0 px-4 w-full snap-start">
                            <h2 class="pb-heading mb-4 text-(--b-heading)">{{ $item['name'] }}</h2>
                            <p class="pb-quote text-(--b-text) mb-8">{{ $item['quote'] }}</p>
                            <p class="text-(--b-accent) mb-1">{{ $item['role'] }}</p>
                            <p>{{ $item['text'] }}</p>
                        </div>
                        @endforeach
                        </div>
                </div>
            </div>
        </div>
    </div>
</div>
