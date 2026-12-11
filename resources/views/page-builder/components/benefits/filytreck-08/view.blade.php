<div class="overflow-x-clip relative">
    @if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
    <img src="{{ $backgroundUrl }}" alt="" class="absolute inset-0 size-full object-cover" aria-hidden="true">
    <div class="absolute inset-0 bg-(--b-background)/60" aria-hidden="true"></div>
    @endif
    <div class="container mx-auto px-4 relative">
        <h2 class="mb-10 font-heading text-4xl md:text-5xl text-(--b-heading) text-center font-bold">{{ $data['title'] }}</h2>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="mb-20 text-xl text-(--b-heading) font-medium text-center">{{ $data['subtitle'] }}</p>
        @endif
        <div class="flex flex-wrap -m-2.5">
            <div class="w-full md:w-1/2 lg:w-2/3 p-2.5">
                <div class="py-20 px-10 md:px-16 h-full bg-(--b-heading)/20 border border-(--b-background)/20 rounded-3xl">
                    @if ($elements['extra_text'] && filled($data['extra_text']))
                    <h3 class="font-heading mb-6 text-3xl text-(--b-background)/50 font-bold">{{ $data['extra_text'] }}</h3>
                    @endif
                    @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                    <p class="mb-10 text-xl font-medium text-(--b-background)/50 leading-relaxed max-w-lg">{{ $data['extra_text_2'] }}</p>
                    @endif
                    <ul>
                        @foreach ($data['benefits'] as $item)
                        <li class="mb-5 flex items-center">
                            @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'mr-3 w-full', 'placeholderClass' => 'mr-3 w-full aspect-[4/3]'])
                            <span class="text-lg font-medium text-(--b-background)/50">{{ $item['title'] }}</span>
                        </li>
                        @endforeach
                        </ul>
                </div>
            </div>
            @if ($elements['items'] && filled($data['items']))
            <div class="w-full md:w-1/2 lg:w-1/3 p-2.5">
                <div class="flex flex-col h-full">
                    @foreach ($data['items'] as $item)
                    <div class="py-12 px-10 mb-5 flex-1 bg-(--b-heading)/20 border border-(--b-background)/20 rounded-3xl">
                        <h3 class="mb-7 font-heading text-2xl text-(--b-background)/50 font-bold">{{ $item['title'] }}</h3>
                        <p class="text-(--b-background)/50 font-medium leading-relaxed">{{ $item['text'] }}</p>
                    </div>
                    @endforeach
                    </div>
            </div>
            @endif
        </div>
        <div class="flex justify-center mt-20">
            @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-flex justify-center items-center text-center h-18 p-8 px-10 font-semibold'])
        </div>
    </div>
</div>
