<div class="overflow-x-clip">
    <div class="pb-container">
        <h2 class="pb-title mb-10 text-center text-(--b-heading)">{{ $data['title'] }}</h2>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="pb-lead mb-20 text-(--b-text) text-center">{{ $data['subtitle'] }}</p>
        @endif
        <div class="flex flex-wrap -m-5">
            @foreach ($data['benefits'] as $item)
            <div class="w-full md:w-1/2 lg:w-1/3 p-5">
                <div class="pb-card px-10 py-16 h-full text-center bg-(--b-background)">
                    <div class="pb-card flex items-center justify-center mb-6 w-14 h-14 mx-auto bg-(--b-accent)">
                        @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'h-6 w-full'])
                    </div>
                    <h3 class="pb-heading mb-16 text-(--b-heading)">{{ $item['title'] }}</h3>
                    <p class="text-(--b-text)">{{ $item['text'] }}</p>
                </div>
            </div>
            @endforeach
            </div>
    </div>
</div>
