<div class="overflow-x-clip">
    <div class="pb-container">
        <h2 class="pb-title mb-10 text-(--b-heading) text-center">{{ $data['title'] }}</h2>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="pb-lead mb-18 text-(--b-text) text-center">{{ $data['subtitle'] }}</p>
        @endif
        <div class="pb-container">
            <div class="flex flex-wrap -m-3">
                @foreach ($data['benefits'] as $item)
                <div class="w-full md:w-1/2 p-3">
                    <div class="relative p-px rounded-3xl overflow-hidden">
                        <div class="relative">
                            <div class="relative py-14 px-10 h-full">
                                <div class="flex flex-wrap items-center -m-2.5 mb-8">
                                    <div class="w-auto p-2.5">
                                        <div class="pb-card flex items-center justify-center w-14 h-14 bg-(--b-accent)">
                                            @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'h-6 w-full'])
                                        </div>
                                    </div>
                                    <div class="flex-1 p-2.5">
                                        <h3 class="pb-heading text-(--b-heading)">{{ $item['title'] }}</h3>
                                    </div>
                                </div>
                                <p class="text-(--b-text)">{{ $item['text'] }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
                </div>
            <div class="flex justify-center mt-16">
                @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary'])
            </div>
        </div>
    </div>
</div>
