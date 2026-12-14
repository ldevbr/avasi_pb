<div class="overflow-hidden overflow-x-clip">
        <div class="pb-container">
            <div class="py-12 md:pt-20 md:pb-32">
                <div class="flex flex-wrap -mx-4 xl:items-center">
                    <div class="w-full lg:w-1/2 px-4 mb-8 lg:mb-0">
                        <div class="max-w-lg lg:max-w-none mx-auto">
                            <h1 class="pb-display text-(--b-heading)">{{ $data['title'] }}</h1>
                        </div>
                    </div>
                    <div class="w-full lg:w-1/2 px-4">
                        <div class="max-w-lg lg:max-w-none mx-auto">
                            @if ($elements['subtitle'] && filled($data['subtitle']))
                            <p class="pb-lead text-(--b-heading) opacity-80 mb-10">{{ $data['subtitle'] }}</p>
                            @endif
                            @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn'])
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @if ($elements['images'] && filled($data['images']))
        <div class="flex -mx-4">
            @foreach ($data['images'] as $item)
            <div class="w-4/12 pr-2 sm:pr-4">
                @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'block w-full h-full'])
            </div>
            @endforeach
            </div>
        @endif
    </div>
