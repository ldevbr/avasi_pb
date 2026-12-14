<div class="overflow-x-clip">
    <div class="pb-container">
        @foreach ($data['testimonials'] as $item)
        <div class="flex justify-between flex-wrap gap-4 mb-4 lg:mb-24 xl:px-16">
            <div class="pb-card w-full lg:w-auto bg-(--b-accent) p-6 flex gap-4">
                @include('page-builder.partials.image', ['image' => $item['avatar'], 'role' => 'avatar', 'frame' => 'w-12 h-12'])
                <div>
                    <p class="pb-heading text-(--b-heading) mb-1">{{ $item['name'] }}</p>
                    <p class="text-sm text-(--b-text) mb-4">{{ $item['role'] }}</p>
                    <p class="pb-quote text-(--b-heading) max-w-xs">{{ $item['quote'] }}</p>
                </div>
            </div>
            <div class="pb-card w-full lg:w-auto bg-(--b-accent) p-6 flex gap-4">
                @include('page-builder.partials.image', ['image' => $item['avatar_2'], 'role' => 'avatar', 'frame' => 'w-12 h-12'])
                <div>
                    <p class="text-(--b-heading) mb-1">{{ $item['text'] }}</p>
                    <p class="text-sm text-(--b-text) mb-4">{{ $item['text_2'] }}</p>
                    <p class="text-sm text-(--b-heading) max-w-xs">{{ $item['text_3'] }}</p>
                </div>
            </div>
        </div>
        @endforeach
        <div class="flex justify-between items-center flex-wrap lg:flex-nowrap gap-4 mb-4 lg:mb-24">
            @if ($elements['items'] && filled($data['items']))
            @foreach ($data['items'] as $item)
            <div class="pb-card w-full lg:w-auto bg-(--b-accent) p-6 flex gap-4">
                @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'w-12 h-12'])
                <div>
                    <p class="pb-heading text-(--b-heading) mb-1">{{ $item['title'] }}</p>
                    <p class="text-sm text-(--b-text) mb-4">{{ $item['text'] }}</p>
                    <p class="text-sm text-(--b-heading) max-w-xs">{{ $item['extra_text'] }}</p>
                </div>
            </div>
            @endforeach
            @endif
            <h1 class="pb-title text-(--b-heading) text-center my-12">{{ $data['title'] }}</h1>
            </div>
        </div>
</div>
