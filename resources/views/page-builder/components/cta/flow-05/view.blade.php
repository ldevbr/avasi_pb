<div class="overflow-hidden overflow-x-clip">
        <div class="container mx-auto px-4">
            <div class="max-w-6xl mx-auto mb-24 text-center">
                <h1 class="font-heading text-4xl sm:text-6xl md:text-7xl text-(--b-heading) tracking-sm mb-16">{{ $data['title'] }}</h1>
                @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-flex py-4 px-6 items-center justify-center text-lg font-medium border'])
            </div>
            @if ($elements['images'] && filled($data['images']))
            <div class="flex justify-center">
                @foreach ($data['images'] as $item)
                <div class="shrink-0 h-full max-w-xs sm:max-w-md md:max-w-xl mr-4 sm:mr-8">
                    @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'block w-full', 'placeholderClass' => 'block w-full aspect-[4/3]'])
                </div>
                @endforeach
                </div>
            @endif
        </div>
    </div>
