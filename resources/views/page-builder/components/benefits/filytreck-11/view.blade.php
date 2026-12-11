<div class="overflow-x-clip">
    <div class="container mx-auto px-4">
        <h2 class="mb-10 font-heading text-4xl md:text-5xl text-center font-bold text-(--b-heading)">{{ $data['title'] }}</h2>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="mb-20 text-xl text-(--b-text) font-medium text-center">{{ $data['subtitle'] }}</p>
        @endif
        <div class="flex flex-wrap -m-5">
            @foreach ($data['benefits'] as $item)
            <div class="w-full md:w-1/2 lg:w-1/3 p-5">
                <div class="px-10 py-16 h-full text-center bg-(--b-background) rounded-3xl">
                    <div class="flex items-center justify-center mb-6 w-14 h-14 mx-auto bg-(--b-accent) rounded-xl">
                        @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'h-6', 'placeholderClass' => 'h-6 w-full'])
                    </div>
                    <h3 class="font-heading mb-16 text-3xl font-bold leading-snug text-(--b-heading)">{{ $item['title'] }}</h3>
                    <p class="text-lg text-(--b-text) font-medium leading-relaxed">{{ $item['text'] }}</p>
                </div>
            </div>
            @endforeach
            </div>
    </div>
</div>
