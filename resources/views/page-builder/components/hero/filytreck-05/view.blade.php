<div class="overflow-x-clip relative">
    @if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
    <img src="{{ $backgroundUrl }}" alt="" class="absolute inset-0 size-full object-cover" aria-hidden="true">
    <div class="absolute inset-0 bg-(--b-background)/60" aria-hidden="true"></div>
    @endif
    <div class="relative">
        <div class="flex flex-wrap">
            <div class="w-full md:w-1/2">
                <div class="py-20 xl:pt-40 xl:pb-64 px-12 md:pr-0">
                    <div class="relative z-10 max-w-3xl mx-auto">
                        <h1 class="pb-display mb-12 text-(--b-heading)">{{ $data['title'] }}</h1>
                        @if ($elements['subtitle'] && filled($data['subtitle']))
                        <p class="pb-lead mb-16 text-(--b-heading)">{{ $data['subtitle'] }}</p>
                        @endif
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
        <div class="px-12 md:px-0 pb-20 md:pb-0 md:max-w-5xl md:absolute md:right-0 md:top-1/2 md:transform md:-translate-y-1/2">
            @if ($elements['images'] && filled($data['images']))
            <div class="flex flex-wrap items-end xl:justify-end -m-2 mb-2">
                @foreach ($data['images'] as $item)
                <div class="hidden 2xl:block w-full 2xl:w-auto p-2">
                    @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'mx-auto pb-media w-full aspect-[4/3] max-h-[40rem]'])
                </div>
                @endforeach
                </div>
            @endif
            <div class="hidden xl:flex flex-wrap xl:justify-end xl:pr-6 -m-2">
                @if ($elements['image'])
                <div class="w-full xl:w-auto p-2">
                    @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'mx-auto pb-media w-full aspect-[4/3] max-h-[40rem]'])
                </div>
                @endif
                @if ($elements['image_2'])
                <div class="w-full xl:w-auto p-2">
                    <div class="overflow-hidden rounded-3xl">
                        @include('page-builder.partials.image', ['image' => $data['image_2'], 'role' => 'photo', 'frame' => 'mx-auto transform hover:scale-105 duration-500 pb-media w-full aspect-[4/3] max-h-[40rem]'])
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
