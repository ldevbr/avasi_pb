<div class="from-(--b-background) via-(--b-accent) to-(--b-accent) overflow-x-clip">
    <div class="container mx-auto px-4">
        <div class="flex flex-wrap -m-4">
            <div class="w-full lg:w-1/2 p-4">
                <h1 class="font-heading text-(--b-heading) text-4xl sm:text-5xl md:text-7xl font-bold max-w-xs md:max-w-lg mb-6">{{ $data['title'] }}</h1>
                @if ($elements['items'] && filled($data['items']))
                @foreach ($data['items'] as $item)
                <p class="text-(--b-heading) text-lg max-w-lg mb-12">{{ $item['text'] }}</p>
                @endforeach
                @endif
                <span class="group relative inline-block mb-6 p-0.5 font-semibold overflow-hidden rounded-full">
                    <div class="relative z-50 flex items-center py-2 px-4 bg-(--b-heading) rounded-full transition duration-200 text-(--b-background)">
                        @if ($elements['subtitle'] && filled($data['subtitle']))
                        <p class="mr-2 text-(--b-accent)">{{ $data['subtitle'] }}</p>
                        @endif
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewbox="0 0 16 16" fill="none">
                            <path d="M9.43032 8.28857L9.4303 8.28856L9.42602 8.29284L6.45312 11.2657V8.20662V4.7275L8.11268 6.38706L9.42602 7.70039C9.59121 7.86558 9.58501 8.13574 9.43032 8.28857Z" fill="black" stroke="currentColor" stroke-width="2"></path>
                        </svg>
                    </div>
                </span>
                </div>
            @if ($elements['image'])
            <div class="w-full lg:w-1/2 p-4">
                @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
            </div>
            @endif
        </div>
    </div>
</div>
