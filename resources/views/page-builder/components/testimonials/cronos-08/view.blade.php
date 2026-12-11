<div class="overflow-x-clip">
    <div class="container mx-auto px-4">
        @if ($elements['badge'] && filled($data['badge']))
        <div class="flex justify-center mb-6">
            <div class="bg-(--b-accent)/10 px-2 py-1 text-xs font-bold inline-block">{{ $data['badge'] }}</div>
        </div>
        @endif
        <h1 class="font-heading text-center text-4xl lg:text-5xl font-bold mb-12 max-w-3xl mx-auto text-(--b-heading)">{{ $data['title'] }}</h1>
        <div class="flex flex-wrap md:flex-nowrap -m-4">
            @foreach ($data['testimonials'] as $item)
            <div class="shrink-0 w-full md:w-1/2 lg:w-5/12 p-4">
                <div class="border border-(--b-text)/20 p-8">
                    <p class="text-(--b-text) mb-4 max-w-xs">{{ $item['quote'] }}</p>
                    <div class="flex items-center">
                        @include('page-builder.partials.image', ['image' => $item['avatar'], 'class' => 'mr-4 w-12 h-12 object-right rounded-full object-cover', 'placeholderClass' => 'mr-4 w-12 h-12 object-right rounded-full object-cover size-10'])
                        <div>
                            <p class="font-bold text-(--b-accent) mb-1">{{ $item['name'] }}</p>
                            <p class="text-(--b-text) text-xs font-bold">{{ $item['role'] }}</p>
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
                    <p class="text-(--b-text) mb-4 max-w-xs">{{ $item['title'] }}</p>
                    <div class="flex items-center">
                        @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'mr-4 w-12 h-12 object-right rounded-full object-cover', 'placeholderClass' => 'mr-4 w-12 h-12 object-right rounded-full object-cover'])
                        <div>
                            <p class="font-bold text-(--b-accent) mb-1">{{ $item['text'] }}</p>
                            <p class="text-(--b-text) text-xs font-bold">{{ $item['extra_text'] }}</p>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
            </div>
        @endif
    </div>
</div>
