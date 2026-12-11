<div class="overflow-hidden overflow-x-clip">
    <div class="container mx-auto px-4">
        <h2 class="mb-20 font-heading text-4xl md:text-5xl font-bold text-(--b-heading) text-center">{{ $data['title'] }}</h2>
    </div>
    <div class="relative max-w-5xl mx-auto px-4">
        <div class="flex items-center justify-center absolute z-20 bottom-0 left-0 w-full h-44 md:h-72 px-4">
            @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-flex justify-center items-center text-center h-18 py-8 px-10 font-semibold'])
        </div>
        @foreach ($data['testimonials'] as $item)
        <div class="mb-10 p-px bg-gradient-white overflow-hidden rounded-3xl">
            <div class="relative h-full">
                <div class="relative z-10 p-10 lg:p-18 h-full">
                    <div class="flex flex-wrap -m-5">
                        <div class="w-full md:w-1/3 p-5">
                            @include('page-builder.partials.image', ['image' => $item['avatar'], 'class' => 'object-cover transform hover:scale-105 rounded-3xl transition duration-200', 'placeholderClass' => 'object-cover transform hover:scale-105 rounded-3xl transition duration-200 size-10 rounded-full'])
                        </div>
                        <div class="w-full md:w-2/3 p-5">
                            <div class="flex flex-wrap justify-between -m-2 mb-8 pt-8">
                                <div class="w-full md:flex-1 p-2">
                                    <h3 class="font-heading text-2xl text-(--b-heading) font-bold">{{ $item['name'] }}</h3>
                                    <p class="text-sm text-(--b-accent) font-medium">{{ $item['role'] }}</p>
                                </div>
                                <div class="w-full md:w-auto p-2">
                                    <div class="inline-flex items-center px-2.5 h-8 bg-(--b-heading)/10 rounded-xl gap-1">
                                        <span class="font-medium mr-1.5 text-(--b-background)/50">{{ $item['text'] }}</span>
                                        @include('page-builder.partials.image', ['image' => $item['avatar_2'], 'class' => 'h-5', 'placeholderClass' => 'h-5 size-10 rounded-full'])
                                        @include('page-builder.partials.image', ['image' => $item['avatar_3'], 'class' => 'h-5', 'placeholderClass' => 'h-5 size-10 rounded-full'])
                                        @include('page-builder.partials.image', ['image' => $item['avatar_4'], 'class' => 'h-5', 'placeholderClass' => 'h-5 size-10 rounded-full'])
                                        @include('page-builder.partials.image', ['image' => $item['avatar_5'], 'class' => 'h-5', 'placeholderClass' => 'h-5 size-10 rounded-full'])
                                        @include('page-builder.partials.image', ['image' => $item['avatar_6'], 'class' => 'h-5', 'placeholderClass' => 'h-5 size-10 rounded-full'])
                                    </div>
                                </div>
                            </div>
                            <p class="text-xl text-(--b-text) leading-normal">{{ $item['quote'] }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
        </div>
</div>
