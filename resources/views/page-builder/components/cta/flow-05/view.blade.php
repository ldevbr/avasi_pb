<div class="overflow-hidden overflow-x-clip">
        <div class="pb-container">
            <div class="pb-container mb-24 text-center">
                <h1 class="pb-title text-(--b-heading) mb-16">{{ $data['title'] }}</h1>
                @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn'])
            </div>
            @if ($elements['images'] && filled($data['images']))
            <div class="flex overflow-x-auto snap-x snap-mandatory [scrollbar-width:thin]">
                @foreach ($data['images'] as $item)
                <div class="shrink-0 h-full max-w-xs sm:max-w-md md:max-w-xl mr-4 sm:mr-8 snap-start">
                    @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'block w-full aspect-[4/3] max-h-[40rem]'])
                </div>
                @endforeach
                </div>
            @endif
        </div>
    </div>
