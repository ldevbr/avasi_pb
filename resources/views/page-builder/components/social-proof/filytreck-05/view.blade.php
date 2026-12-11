<div class="overflow-x-clip">
    <div class="container mx-auto px-4">
        <h2 class="mb-16 font-heading text-4xl font-medium text-(--b-heading) text-center">{{ $data['title'] }}</h2>
        @if ($elements['items'] && filled($data['items']))
        <div class="max-w-6xl mx-auto">
            <div class="flex flex-wrap justify-center -m-8">
                @foreach ($data['items'] as $item)
                <div class="w-auto p-8">
                    <div class="flex flex-wrap items-center -m-2">
                        <div class="w-auto p-2">
                            <div class="flex justify-center items-center w-12 h-12 bg-(--b-background) rounded-xl">
                                @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'h-9', 'placeholderClass' => 'h-9 w-full'])
                            </div>
                        </div>
                        <div class="w-auto p-2">
                            <span class="text-lg font-medium">{{ $item['text'] }}</span>
                        </div>
                    </div>
                </div>
                @endforeach
                </div>
        </div>
        @endif
    </div>
</div>
