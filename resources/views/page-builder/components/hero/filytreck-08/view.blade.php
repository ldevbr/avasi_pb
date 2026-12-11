<div class="relative overflow-hidden overflow-x-clip">
    <div class="container mx-auto px-4 relative">
        <div class="relative z-10 py-24 md:pb-36">
            <div class="flex flex-wrap items-center -m-8">
                @if ($elements['images'] && filled($data['images']))
                <div class="w-full md:w-1/2 p-8">
                    <div class="flex flex-wrap justify-center md:justify-start">
                        <div class="relative w-auto">
                            @foreach ($data['images'] as $item)
                            @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'lg:mt-9 object-cover transform hover:scale-105 transition duration-500 w-full', 'placeholderClass' => 'lg:mt-9 object-cover transform hover:scale-105 transition duration-500 w-full aspect-[4/3]'])
                            @endforeach
                            </div>
                    </div>
                </div>
                @endif
                <div class="w-full md:w-1/2 p-8">
                    <div class="md:max-w-3xl">
                        <div class="flex flex-wrap items-center -m-2 mb-10">
                            @if ($elements['avatars'] && filled($data['avatars']))
                            <div class="w-auto p-2">
                                <div class="flex flex-wrap">
                                    @foreach ($data['avatars'] as $item)
                                    <div class="w-auto">
                                        @include('page-builder.partials.image', ['image' => $item['avatar'], 'class' => 'h-10', 'placeholderClass' => 'h-10 size-10 rounded-full'])
                                    </div>
                                    @endforeach
                                    </div>
                            </div>
                            @endif
                            @if ($elements['badge'] && filled($data['badge']))
                            <div class="w-auto p-2">
                                <span class="text-sm font-medium text-(--b-heading)">{{ $data['badge'] }}</span>
                            </div>
                            @endif
                        </div>
                        <h1 class="mb-12 font-heading text-4xl md:text-5xl xl:text-6xl text-(--b-heading) font-bold">{{ $data['title'] }}</h1>
                        <div class="flex flex-wrap items-center -m-4">
                            <div class="w-auto p-4">
                                @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-flex justify-center items-center text-center h-16 p-8 px-10 font-semibold'])
                            </div>
                            @if ($elements['secondary_button'])
                            <div class="w-auto p-4">
                                @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'text-(--b-heading) font-medium'])
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
    <img src="{{ $backgroundUrl }}" alt="" class="absolute inset-0 w-full h-full object-cover select-none" aria-hidden="true">
    <div class="absolute inset-0 bg-(--b-background)/60" aria-hidden="true"></div>
    @endif
</div>
