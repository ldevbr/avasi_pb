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
                        <h1 class="mb-12 font-heading text-4xl md:text-5xl xl:text-6xl text-(--b-heading) font-bold">{{ $data['title'] }}</h1>
                        @if ($elements['subtitle'] && filled($data['subtitle']))
                        <p class="mb-16 text-xl text-(--b-heading) font-medium leading-relaxed">{{ $data['subtitle'] }}</p>
                        @endif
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
        <div class="px-12 md:px-0 pb-20 md:pb-0 md:max-w-5xl md:absolute md:right-0 md:top-1/2 md:transform md:-translate-y-1/2">
            @if ($elements['images'] && filled($data['images']))
            <div class="flex flex-wrap items-end xl:justify-end -m-2 mb-2">
                @foreach ($data['images'] as $item)
                <div class="hidden 2xl:block w-full 2xl:w-auto p-2">
                    @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'object-cover mx-auto rounded-3xl w-full', 'placeholderClass' => 'object-cover mx-auto rounded-3xl w-full aspect-[4/3]'])
                </div>
                @endforeach
                </div>
            @endif
            <div class="hidden xl:flex flex-wrap xl:justify-end xl:pr-6 -m-2">
                @if ($elements['image'])
                <div class="w-full xl:w-auto p-2">
                    @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'object-cover mx-auto rounded-3xl w-full', 'placeholderClass' => 'object-cover mx-auto rounded-3xl w-full aspect-[4/3]'])
                </div>
                @endif
                @if ($elements['image_2'])
                <div class="w-full xl:w-auto p-2">
                    <div class="overflow-hidden rounded-3xl">
                        @include('page-builder.partials.image', ['image' => $data['image_2'], 'class' => 'object-cover mx-auto rounded-3xl transform hover:scale-105 transiiton duration-500 w-full', 'placeholderClass' => 'object-cover mx-auto rounded-3xl transform hover:scale-105 transiiton duration-500 w-full aspect-[4/3]'])
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
