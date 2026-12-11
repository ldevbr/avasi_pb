<div class="overflow-x-clip">
    <div class="container mx-auto px-4">
        <div class="border border-(--b-text)/20 rounded-2xl p-8">
            <h6 class="text-(--b-accent) font-semibold mb-2">{{ $data['title'] }}</h6>
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <p class="text-(--b-text) text-sm mb-4">{{ $data['subtitle'] }}</p>
            @endif
            @if ($elements['items'] && filled($data['items']))
            @foreach ($data['items'] as $item)
            <div class="flex items-center justify-between flex-wrap gap-4 py-6 border-b border-(--b-text)/20">
                <div class="flex items-center">
                    @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'object-cover mr-4 w-full', 'placeholderClass' => 'object-cover mr-4 w-full aspect-[4/3]'])
                    <p class="text-(--b-accent) text-sm font-medium">{{ $item['title'] }}</p>
                </div>
                <div class="flex items-center">
                    <p class="text-(--b-accent) text-sm font-medium mr-2">{{ $item['text'] }}</p>
                    <div class="relative bg-(--b-accent)/10 rounded-2xl h-1 w-16">
                    </div>
                </div>
            </div>
            @endforeach
            @endif
            </div>
    </div>
</div>
