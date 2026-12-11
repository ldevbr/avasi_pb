<div class="overflow-x-clip">
    <div class="container mx-auto px-4">
        <h2 class="mb-10 font-heading text-4xl md:text-5xl text-center font-bold text-(--b-heading)">{{ $data['title'] }}</h2>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="mb-20 text-xl text-(--b-text) font-medium text-center">{{ $data['subtitle'] }}</p>
        @endif
        <div class="flex flex-wrap divide-y md:divide-y-0 md:divide-x divide-(--b-text)/20 -m-10">
            @foreach ($data['benefits'] as $item)
            <div class="w-full md:w-1/3 p-10">
                <div class="flex flex-wrap items-center -m-2.5 mb-8">
                    <div class="w-auto p-2.5">
                        <div class="flex items-center justify-center w-14 h-14 bg-(--b-accent) rounded-xl">
                            @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'h-6', 'placeholderClass' => 'h-6 w-full'])
                        </div>
                    </div>
                    <div class="flex-1 p-2.5">
                        <h3 class="font-heading text-xl font-bold leading-snug text-(--b-heading)">{{ $item['title'] }}</h3>
                    </div>
                </div>
                <p class="text-(--b-text) font-medium leading-relaxed">{{ $item['text'] }}</p>
            </div>
            @endforeach
            </div>
        <div class="flex justify-center mt-14">
            @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary inline-flex justify-center items-center text-center h-18 p-8 px-10 font-semibold border'])
        </div>
    </div>
</div>
