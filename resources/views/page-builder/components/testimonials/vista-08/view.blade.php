<div class="overflow-x-clip">
    <div class="container mx-auto px-4">
        @foreach ($data['testimonials'] as $item)
        <div class="flex justify-between flex-wrap gap-4 mb-4 lg:mb-24 xl:px-16">
            <div class="w-full lg:w-auto rounded-3xl bg-(--b-accent) p-6 flex gap-4">
                @include('page-builder.partials.image', ['image' => $item['avatar'], 'class' => 'w-12 h-12', 'placeholderClass' => 'w-12 h-12 size-10 rounded-full'])
                <div>
                    <p class="text-(--b-heading) font-semibold mb-1">{{ $item['name'] }}</p>
                    <p class="text-(--b-text) text-sm mb-4">{{ $item['role'] }}</p>
                    <p class="text-(--b-heading) text-sm max-w-xs">{{ $item['quote'] }}</p>
                </div>
            </div>
            <div class="w-full lg:w-auto rounded-3xl bg-(--b-accent) p-6 flex gap-4">
                @include('page-builder.partials.image', ['image' => $item['avatar_2'], 'class' => 'w-12 h-12', 'placeholderClass' => 'w-12 h-12 size-10 rounded-full'])
                <div>
                    <p class="text-(--b-heading) font-semibold mb-1">{{ $item['text'] }}</p>
                    <p class="text-(--b-text) text-sm mb-4">{{ $item['text_2'] }}</p>
                    <p class="text-(--b-heading) text-sm max-w-xs">{{ $item['text_3'] }}</p>
                </div>
            </div>
        </div>
        @endforeach
        <div class="flex justify-between items-center flex-wrap lg:flex-nowrap gap-4 mb-4 lg:mb-24">
            @if ($elements['items'] && filled($data['items']))
            @foreach ($data['items'] as $item)
            <div class="w-full lg:w-auto rounded-3xl bg-(--b-accent) p-6 flex gap-4">
                @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'w-12 h-12', 'placeholderClass' => 'w-12 h-12'])
                <div>
                    <p class="text-(--b-heading) font-semibold mb-1">{{ $item['title'] }}</p>
                    <p class="text-(--b-text) text-sm mb-4">{{ $item['text'] }}</p>
                    <p class="text-(--b-heading) text-sm max-w-xs">{{ $item['extra_text'] }}</p>
                </div>
            </div>
            @endforeach
            @endif
            <h1 class="font-heading text-(--b-heading) text-center text-5xl font-bold my-12">{{ $data['title'] }}</h1>
            </div>
        </div>
</div>
