<div class="overflow-x-clip relative">
    @if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
    <img src="{{ $backgroundUrl }}" alt="" class="absolute inset-0 size-full object-cover" aria-hidden="true">
    <div class="absolute inset-0 bg-(--b-background)/60" aria-hidden="true"></div>
    @endif
    <div class="pb-container relative">
        <h2 class="pb-title mb-10 text-(--b-heading) text-center">{{ $data['title'] }}</h2>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="pb-lead mb-20 text-(--b-heading) text-center">{{ $data['subtitle'] }}</p>
        @endif
        <div class="flex flex-wrap -m-2.5">
            <div class="w-full md:w-1/2 lg:w-2/3 p-2.5">
                <div class="pb-card py-20 px-10 md:px-16 h-full bg-(--b-heading)/20 border border-(--b-background)/20">
                    @if ($elements['extra_text'] && filled($data['extra_text']))
                    <h3 class="mb-6 text-(--b-heading)">{{ $data['extra_text'] }}</h3>
                    @endif
                    @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                    <p class="mb-10 text-(--b-heading) max-w-lg">{{ $data['extra_text_2'] }}</p>
                    @endif
                    <ul>
                        @foreach ($data['benefits'] as $item)
                        <li class="mb-5 flex items-center">
                            @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'mr-3 w-full aspect-[4/3] max-h-[40rem]'])
                            <span class="pb-heading text-(--b-heading)">{{ $item['title'] }}</span>
                        </li>
                        @endforeach
                        </ul>
                </div>
            </div>
            @if ($elements['items'] && filled($data['items']))
            <div class="w-full md:w-1/2 lg:w-1/3 p-2.5">
                <div class="flex flex-col h-full">
                    @foreach ($data['items'] as $item)
                    <div class="pb-card py-12 px-10 mb-5 flex-1 bg-(--b-heading)/20 border border-(--b-background)/20">
                        <h3 class="pb-heading mb-7 text-(--b-heading)">{{ $item['title'] }}</h3>
                        <p class="text-(--b-heading)">{{ $item['text'] }}</p>
                    </div>
                    @endforeach
                    </div>
            </div>
            @endif
        </div>
        <div class="flex justify-center mt-20">
            @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn'])
        </div>
    </div>
</div>
