<div class="overflow-x-clip">
    <div class="pb-container">
        <h2 class="pb-title mb-6 text-(--b-heading)">{{ $data['title'] }}</h2>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="pb-lead mb-16 text-(--b-text)">{{ $data['subtitle'] }}</p>
        @endif
        <div class="flex flex-wrap -m-3">
            @foreach ($data['benefits'] as $item)
            <div class="w-full md:w-1/2 xl:w-1/4 p-3">
                <div class="pb-card py-14 px-10 h-full bg-(--b-heading)/5">
                    <div class="flex flex-wrap -m-2.5 mb-8">
                        <div class="w-auto p-2.5">
                            <div class="pb-card flex items-center justify-center w-14 h-14 bg-(--b-accent)">
                                @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'h-6 w-full'])
                            </div>
                        </div>
                        <div class="flex-1 p-2.5">
                            <h3 class="pb-heading text-(--b-heading)">{{ $item['title'] }}</h3>
                        </div>
                    </div>
                    <p class="text-(--b-heading)">{{ $item['text'] }}</p>
                </div>
            </div>
            @endforeach
            </div>
        @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary mt-16'])
    </div>
</div>
