<div class="overflow-x-clip">
    <div class="pb-container">
        @foreach ($data['benefits'] as $item)
        <p class="pb-heading uppercase text-center text-(--b-accent) mb-6">{{ $item['title'] }}</p>
        @endforeach
        <h1 class="pb-title text-(--b-heading) text-center mb-6">{{ $data['title'] }}</h1>
        @if ($elements['items'] && filled($data['items']))
        @foreach ($data['items'] as $item)
        <div class="flex flex-wrap -m-4 mb-8">
            <div class="w-full md:w-1/2 lg:w-7/12 p-4">
                <div class="pb-card bg-(--b-accent) py-10 px-5 lg:px-20">
                    @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'w-full mb-8 aspect-[4/3] max-h-[40rem]'])
                    <p class="pb-heading text-(--b-heading) text-center">{{ $item['title'] }}</p>
                </div>
            </div>
            <div class="w-full md:w-1/2 lg:w-5/12 p-4">
                <div class="pb-card bg-(--b-accent) py-10 px-5 lg:px-10">
                    @include('page-builder.partials.image', ['image' => $item['image_2'], 'role' => 'photo', 'frame' => 'w-full mb-8 aspect-[4/3] max-h-[40rem]'])
                    <p class="text-(--b-heading) text-center">{{ $item['text'] }}</p>
                </div>
            </div>
        </div>
        @endforeach
        @endif
        <div class="text-center">
            <div class="group relative inline-block p-0.5 font-semibold overflow-hidden rounded-full">
                <div class="relative z-50 flex items-center py-2 px-4 bg-(--b-heading) rounded-full transition duration-200 text-(--b-background)">
                    @if ($elements['subtitle'] && filled($data['subtitle']))
                    <p class="pb-lead mr-2 text-(--b-accent)">{{ $data['subtitle'] }}</p>
                    @endif
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewbox="0 0 16 16" fill="none">
                        <path d="M5.5 3L10.5 8L5.5 13" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>
</div>
