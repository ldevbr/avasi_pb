<div class="overflow-x-clip">
    <div class="container max-w-8xl mx-auto px-4">
        @foreach ($data['benefits'] as $item)
        <p class="uppercase text-center text-(--b-accent) text-xs tracking-widest mb-6">{{ $item['title'] }}</p>
        @endforeach
        <h1 class="font-heading text-(--b-heading) text-center text-4xl md:text-5xl font-semibold mb-6">{{ $data['title'] }}</h1>
        @if ($elements['items'] && filled($data['items']))
        @foreach ($data['items'] as $item)
        <div class="flex flex-wrap -m-4 mb-8">
            <div class="w-full md:w-1/2 lg:w-7/12 p-4">
                <div class="rounded-2xl bg-(--b-accent) py-10 px-5 lg:px-20">
                    @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'object-cover w-full mb-8', 'placeholderClass' => 'object-cover w-full mb-8 aspect-[4/3]'])
                    <p class="text-(--b-heading) text-center text-xl font-medium">{{ $item['title'] }}</p>
                </div>
            </div>
            <div class="w-full md:w-1/2 lg:w-5/12 p-4">
                <div class="rounded-2xl bg-(--b-accent) py-10 px-5 lg:px-10">
                    @include('page-builder.partials.image', ['image' => $item['image_2'], 'class' => 'object-cover w-full mb-8', 'placeholderClass' => 'object-cover w-full mb-8 aspect-[4/3]'])
                    <p class="text-(--b-heading) text-center text-xl font-medium">{{ $item['text'] }}</p>
                </div>
            </div>
        </div>
        @endforeach
        @endif
        <div class="text-center">
            <span class="group relative inline-block p-0.5 font-semibold overflow-hidden rounded-full">
                <div class="relative z-50 flex items-center py-2 px-4 bg-(--b-heading) rounded-full transition duration-200 text-(--b-background)">
                    @if ($elements['subtitle'] && filled($data['subtitle']))
                    <p class="mr-2 text-(--b-accent)">{{ $data['subtitle'] }}</p>
                    @endif
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewbox="0 0 16 16" fill="none">
                        <path d="M5.5 3L10.5 8L5.5 13" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </div>
            </span>
        </div>
    </div>
</div>
