<div class="overflow-x-clip">
    <div class="pb-container">
        @if ($elements['badge'] && filled($data['badge']))
        <div class="flex justify-center mb-6">
            <div class="pb-eyebrow bg-(--b-accent)/10 px-2 py-1 inline-block">{{ $data['badge'] }}</div>
        </div>
        @endif
        <h1 class="pb-title text-center mb-12 max-w-3xl mx-auto text-(--b-heading)">{{ $data['title'] }}</h1>
        <div class="flex flex-wrap md:flex-nowrap -m-4">
            @foreach ($data['testimonials'] as $item)
            <div class="shrink-0 w-full md:w-1/2 lg:w-5/12 p-4">
                <div class="border border-(--b-text)/20 p-8">
                    <p class="pb-quote text-(--b-text) mb-4 max-w-xs">{{ $item['quote'] }}</p>
                    <div class="flex items-center">
                        @include('page-builder.partials.image', ['image' => $item['avatar'], 'role' => 'avatar', 'frame' => 'mr-4 w-12 h-12 rounded-full'])
                        <div>
                            <p class="pb-heading text-(--b-accent) mb-1">{{ $item['name'] }}</p>
                            <p class="text-sm text-(--b-text)">{{ $item['role'] }}</p>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
            </div>
        @if ($elements['items'] && filled($data['items']))
        <div class="flex flex-wrap md:flex-nowrap -m-4">
            @foreach ($data['items'] as $item)
            <div class="shrink-0 w-full md:w-1/2 lg:w-5/12 p-4 md:ml-64">
                <div class="border border-(--b-text)/20 p-8">
                    <p class="pb-heading text-(--b-text) mb-4 max-w-xs">{{ $item['title'] }}</p>
                    <div class="flex items-center">
                        @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'mr-4 w-12 h-12 rounded-full'])
                        <div>
                            <p class="text-(--b-accent) mb-1">{{ $item['text'] }}</p>
                            <p class="text-sm text-(--b-text)">{{ $item['extra_text'] }}</p>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
            </div>
        @endif
    </div>
</div>
