<div class="overflow-hidden overflow-x-clip relative">
    @if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
    <img src="{{ $backgroundUrl }}" alt="" class="absolute inset-0 size-full object-cover" aria-hidden="true">
    <div class="absolute inset-0 bg-(--b-background)/60" aria-hidden="true"></div>
    @endif
    <div class="flex flex-wrap relative">
        <div class="relative w-full md:w-7/12 pb-16 md:pb-0">
            @if ($elements['background_2'] && ($background2Url = $pb->image($data['background_2'])))
            <img src="{{ $background2Url }}" alt="" class="absolute inset-0 w-full h-full select-none object-cover" aria-hidden="true">
            <div class="absolute inset-0 bg-(--b-background)/60" aria-hidden="true"></div>
            @endif
            <div class="relative pt-20 md:pb-20 xl:py-28 px-12">
                <div class="max-w-2xl mx-auto">
                    <h1 class="mb-14 font-heading text-4xl md:text-5xl xl:text-6xl text-(--b-heading) font-bold">{{ $data['title'] }}</h1>
                    <div class="flex flex-wrap items-center -m-4 mb-16">
                        <div class="w-auto p-4">
                            @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-flex justify-center items-center text-center h-16 p-8 px-10 font-semibold'])
                        </div>
                        @if ($elements['secondary_button'])
                        <div class="w-auto p-4">
                            @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'text-(--b-heading) font-medium'])
                        </div>
                        @endif
                    </div>
                    @if ($elements['extra_text'] && filled($data['extra_text']))
                    <p class="text-3xl text-(--b-heading)/70 font-medium leading-tight">{{ $data['extra_text'] }}</p>
                    @endif
                </div>
            </div>
        </div>
        <div class="relative w-full md:w-5/12">
            <div class="flex flex-col justify-between h-full pt-20 xl:pt-28 text-center overflow-hidden">
                <div class="max-w-lg px-6 mx-auto">
                    @if ($elements['note'] && filled($data['note']))
                    <h2 class="mb-6 font-heading text-4xl text-(--b-heading) font-medium">{{ $data['note'] }}</h2>
                    @endif
                    @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                    <p class="mb-10 text-(--b-heading)/70 text-lg">{{ $data['extra_text_2'] }}</p>
                    @endif
                    @if ($elements['images'] && filled($data['images']))
                    <div class="mb-24">
                        <div class="flex flex-wrap justify-center -m-2">
                            @foreach ($data['images'] as $item)
                            <div class="w-auto p-2">
                                <span>
                                    @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'h-14', 'placeholderClass' => 'h-14 w-full'])
                                </span>
                            </div>
                            @endforeach
                            </div>
                    </div>
                    @endif
                </div>
                @if ($elements['image'])
                @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'mx-auto object-cover transform hover:scale-110 transition duration-500 w-full', 'placeholderClass' => 'mx-auto object-cover transform hover:scale-110 transition duration-500 w-full aspect-[4/3]'])
                @endif
            </div>
        </div>
    </div>
</div>
