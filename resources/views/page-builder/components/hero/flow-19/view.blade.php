<div class="overflow-x-clip">
        <div class="relative">
            @if ($elements['images'] && filled($data['images']))
            @foreach ($data['images'] as $item)
            @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'hidden md:block absolute top-0 left-0 mt-28 w-32 lg:w-64 xl:w-auto', 'placeholderClass' => 'hidden md:block absolute top-0 left-0 mt-28 w-32 lg:w-64 xl:w-auto aspect-[4/3]'])
            @endforeach
            @endif
            <div class="container mx-auto px-4 relative">
                <div class="max-w-lg xl:max-w-xl mx-auto mb-12 lg:mb-0 text-center">
                    <div class="flex mb-6 items-center justify-center">
                        <svg width="12" height="12" viewbox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect width="12" height="12" rx="2" fill="currentColor"></rect>
                            <circle cx="6" cy="6" r="4" fill="currentColor"></circle>
                        </svg>
                        @if ($elements['badge'] && filled($data['badge']))
                        <span class="ml-2 text-sm font-medium">{{ $data['badge'] }}</span>
                        @endif
                    </div>
                    <h1 class="font-heading text-5xl sm:text-7xl xl:text-8xl tracking-tight mb-8 text-(--b-heading)">{{ $data['title'] }}</h1>
                    @if ($elements['subtitle'] && filled($data['subtitle']))
                    <p class="text-lg text-(--b-text) mb-10">{{ $data['subtitle'] }}</p>
                    @endif
                    <div class="flex flex-col sm:flex-row justify-center">
                        @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-flex py-4 px-6 mb-3 sm:mb-0 sm:mr-4 items-center justify-center text-lg font-medium border'])
                        @if ($elements['secondary_button'])
                        @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary inline-flex py-4 px-6 items-center justify-center text-lg font-medium border'])
                        @endif
                    </div>
                </div>
                @if ($elements['images_2'] && filled($data['images_2']))
                <div class="flex -mx-4 items-end relative">
                    @foreach ($data['images_2'] as $item)
                    <div class="w-1/3 sm:w-1/2 lg:w-auto px-4">
                        @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'block h-32 lg:h-48', 'placeholderClass' => 'block h-32 lg:h-48 w-full'])
                    </div>
                    @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
