<div class="relative overflow-hidden overflow-x-clip">
    <div class="pb-container relative">
        <div class="relative z-10 py-24 md:pb-36">
            <div class="flex flex-wrap items-center -m-8">
                @if ($elements['images'] && filled($data['images']))
                <div class="w-full md:w-1/2 p-8">
                    <div class="flex flex-wrap justify-center md:justify-start">
                        <div class="relative w-auto">
                            @foreach ($data['images'] as $item)
                            @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'lg:mt-9 transform hover:scale-105 transition duration-500 w-full aspect-[4/3] max-h-[40rem]'])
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
                                        @include('page-builder.partials.image', ['image' => $item['avatar'], 'role' => 'avatar', 'frame' => 'h-10 aspect-square w-auto'])
                                    </div>
                                    @endforeach
                                    </div>
                            </div>
                            @endif
                            @if ($elements['badge'] && filled($data['badge']))
                            <div class="w-auto p-2">
                                <span class="pb-eyebrow text-(--b-heading)">{{ $data['badge'] }}</span>
                            </div>
                            @endif
                        </div>
                        <h1 class="pb-display mb-12 text-(--b-heading)">{{ $data['title'] }}</h1>
                        <div class="flex flex-wrap items-center -m-4">
                            <div class="w-auto p-4">
                                @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn'])
                            </div>
                            @if ($elements['secondary_button'])
                            <div class="w-auto p-4">
                                @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-link'])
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
