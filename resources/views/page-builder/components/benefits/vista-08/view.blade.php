<div class="overflow-x-clip">
    <div class="container max-w-8xl mx-auto px-4">
        <h1 class="font-heading text-(--b-heading) text-4xl md:text-5xl font-bold mb-20 text-center">{{ $data['title'] }}</h1>
        <div class="rounded-xl w-full border border-(--b-text)/10 bg-(--b-accent) mb-8 overflow-hidden">
            <div class="flex flex-wrap -m-4">
                <div class="w-full md:w-1/2 p-4">
                    <div class="p-12 flex flex-col justify-center h-full">
                        @if ($elements['subtitle'] && filled($data['subtitle']))
                        <h2 class="font-heading text-(--b-heading) text-4xl font-bold mb-4">{{ $data['subtitle'] }}</h2>
                        @endif
                        @if ($elements['extra_text'] && filled($data['extra_text']))
                        <p class="text-(--b-heading)/70 text-lg max-w-sm">{{ $data['extra_text'] }}</p>
                        @endif
                    </div>
                </div>
                @if ($elements['image'])
                <div class="w-full md:w-1/2 p-4">
                    @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'object-cover ml-auto w-full', 'placeholderClass' => 'object-cover ml-auto w-full aspect-[4/3]'])
                </div>
                @endif
            </div>
        </div>
        <div class="flex flex-wrap -m-4 mb-8">
            @foreach ($data['benefits'] as $item)
            <div class="w-full md:w-1/2 p-4">
                <div class="rounded-xl border border-(--b-text)/10 bg-(--b-accent) overflow-hidden h-full">
                    @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'object-cover w-full', 'placeholderClass' => 'object-cover w-full aspect-[4/3]'])
                    <div class="p-12">
                        <h2 class="font-heading text-(--b-heading) font-bold text-4xl mb-4">{{ $item['title'] }}</h2>
                        <p class="text-(--b-heading)/70 text-lg max-w-sm">{{ $item['text'] }}</p>
                    </div>
                </div>
            </div>
            @endforeach
            </div>
        <div class="rounded-xl w-full border border-(--b-text)/10 bg-(--b-accent) overflow-hidden">
            <div class="flex flex-wrap -m-4">
                @if ($elements['image_2'])
                <div class="w-full md:w-1/2 p-4">
                    @include('page-builder.partials.image', ['image' => $data['image_2'], 'class' => 'object-cover ml-auto w-full', 'placeholderClass' => 'object-cover ml-auto w-full aspect-[4/3]'])
                </div>
                @endif
                <div class="w-full md:w-1/2 p-4">
                    <div class="p-12 flex flex-col justify-center items-start h-full">
                        @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                        <h2 class="font-heading text-(--b-heading) text-4xl font-bold mb-4">{{ $data['extra_text_2'] }}</h2>
                        @endif
                        @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
                        <p class="text-(--b-heading)/70 text-lg max-w-sm mb-8">{{ $data['extra_text_3'] }}</p>
                        @endif
                        <span class="group relative inline-block p-0.5 font-semibold overflow-hidden rounded-full">
                            <div class="relative z-50 flex items-center py-2 px-4 bg-(--b-heading) rounded-full transition duration-200 text-(--b-background)">
                                @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
                                <p class="mr-2 text-(--b-accent)">{{ $data['extra_text_4'] }}</p>
                                @endif
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewbox="0 0 16 16" fill="none">
                                    <path d="M5.5 3L10.5 8L5.5 13" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                </svg>
                            </div>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
