<div class="overflow-x-clip">
    <div class="flex flex-wrap">
        <div class="w-full md:w-7/12 pb-8 md:pb-0">
            <div class="pt-20 md:pb-20 xl:py-28 px-12">
                <div class="max-w-2xl mx-auto">
                    <h1 class="pb-display mb-14 text-(--b-heading)">{{ $data['title'] }} <span class="text-(--b-accent)">{{ $data['title_highlight'] }}</span> {{ $data['title_end'] }}</h1>
                    <div class="flex flex-wrap items-center -m-4 mb-16">
                        <div class="w-auto p-4">
                            @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary'])
                        </div>
                        @if ($elements['secondary_button'])
                        <div class="w-auto p-4">
                            @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-link'])
                        </div>
                        @endif
                    </div>
                    @if ($elements['extra_text'] && filled($data['extra_text']))
                    <p class="text-(--b-text)">{{ $data['extra_text'] }}</p>
                    @endif
                </div>
            </div>
        </div>
        <div class="w-full md:w-5/12 pt-8 md:pt-0">
            <div class="flex flex-col justify-between pt-20 xl:pt-28 h-full text-center bg-(--b-surface) overflow-hidden">
                <div class="max-w-lg px-6 mx-auto">
                    @if ($elements['note'] && filled($data['note']))
                    <h2 class="mb-6 text-(--b-heading)">{{ $data['note'] }}</h2>
                    @endif
                    @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                    <p class="mb-10 text-(--b-heading) text-(--b-text)">{{ $data['extra_text_2'] }}</p>
                    @endif
                    @if ($elements['images'] && filled($data['images']))
                    <div class="mb-24">
                        <div class="flex flex-wrap justify-center -m-2">
                            @foreach ($data['images'] as $item)
                            <div class="w-auto p-2">
                                <span>
                                    @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'h-14 w-full'])
                                </span>
                            </div>
                            @endforeach
                            </div>
                    </div>
                    @endif
                </div>
                @if ($elements['image'])
                @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'mx-auto transform hover:scale-110 transition duration-500 w-full aspect-[4/3] max-h-[40rem]'])
                @endif
            </div>
        </div>
    </div>
</div>
