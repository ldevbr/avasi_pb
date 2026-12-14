<div class="overflow-hidden overflow-x-clip">
    <div class="pb-container">
        <h2 class="pb-title mb-20 text-(--b-heading) text-center">{{ $data['title'] }}</h2>
    </div>
    <div class="pb-container relative">
        <div class="flex items-center justify-center absolute z-20 bottom-0 left-0 w-full h-44 md:h-72 px-4">
            @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn'])
        </div>
        @foreach ($data['testimonials'] as $item)
        <div class="mb-10 p-px overflow-hidden rounded-3xl">
            <div class="relative h-full">
                <div class="relative z-10 p-10 lg:p-18 h-full">
                    <div class="flex flex-wrap -m-5">
                        <div class="w-full md:w-1/3 p-5">
                            @include('page-builder.partials.image', ['image' => $item['avatar'], 'role' => 'avatar', 'frame' => 'transform hover:scale-105 transition duration-200 pb-media size-12'])
                        </div>
                        <div class="w-full md:w-2/3 p-5">
                            <div class="flex flex-wrap justify-between -m-2 mb-8 pt-8">
                                <div class="w-full md:flex-1 p-2">
                                    <h3 class="pb-heading text-(--b-heading)">{{ $item['name'] }}</h3>
                                    <p class="text-sm text-(--b-accent)">{{ $item['role'] }}</p>
                                </div>
                                <div class="w-full md:w-auto p-2">
                                    <div class="pb-card inline-flex items-center px-2.5 h-8 bg-(--b-heading)/10 gap-1">
                                        <span class="mr-1.5 text-(--b-heading)">{{ $item['text'] }}</span>
                                        @include('page-builder.partials.image', ['image' => $item['avatar_2'], 'role' => 'avatar', 'frame' => 'h-5 aspect-square w-auto'])
                                        @include('page-builder.partials.image', ['image' => $item['avatar_3'], 'role' => 'avatar', 'frame' => 'h-5 aspect-square w-auto'])
                                        @include('page-builder.partials.image', ['image' => $item['avatar_4'], 'role' => 'avatar', 'frame' => 'h-5 aspect-square w-auto'])
                                        @include('page-builder.partials.image', ['image' => $item['avatar_5'], 'role' => 'avatar', 'frame' => 'h-5 aspect-square w-auto'])
                                        @include('page-builder.partials.image', ['image' => $item['avatar_6'], 'role' => 'avatar', 'frame' => 'h-5 aspect-square w-auto'])
                                    </div>
                                </div>
                            </div>
                            <p class="pb-quote text-(--b-text)">{{ $item['quote'] }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
        </div>
</div>
