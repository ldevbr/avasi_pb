<div class="overflow-hidden overflow-x-clip">
    <div class="flex flex-wrap p-10 -m-4">
        <div class="w-full lg:w-1/2 p-4">
            <div class="flex flex-col justify-between h-full gap-12">
                <div>
                    <h1 class="font-heading text-(--b-heading) text-5xl md:text-7xl flex flex-wrap items-center gap-4 max-w-2xl mb-14">{{ $data['title'] }}<img class="rounded-full h-14" src="shopky-assets/headers/woman-picture4.png" alt=""><img class="rounded-full h-14" src="shopky-assets/headers/woman-picture5.png" alt=""></h1>
                    <div class="flex flex-wrap gap-4">
                        @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary border text-sm font-semibold px-8 h-12 inline-flex items-center'])
                        @if ($elements['secondary_button'])
                        @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary border text-sm font-semibold px-8 h-12 inline-flex items-center'])
                        @endif
                    </div>
                </div>
                <div>
                    @if ($elements['note'] && filled($data['note']))
                    <p class="text-lg text-(--b-text) font-semibold max-w-lg mb-6">{{ $data['note'] }}</p>
                    @endif
                    @if ($elements['logos'] && filled($data['logos']))
                    <div class="flex items-center flex-wrap -m-4">
                        @foreach ($data['logos'] as $item)
                        <div class="w-auto p-4">
                            @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'shrink-0 h-20', 'placeholderClass' => 'shrink-0 h-20 h-8 w-28'])
                        </div>
                        @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
        <div class="w-full lg:w-1/2 p-4">
            <span class="group">
                <div class="relative overflow-hidden rounded-2xl mb-4">
                    @if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
                    <img src="{{ $backgroundUrl }}" alt="" class="absolute inset-0 rounded-2xl w-full h-full object-cover transform group-hover:scale-105 transition duration-200" aria-hidden="true">
                    <div class="absolute inset-0 bg-(--b-background)/60" aria-hidden="true"></div>
                    @endif
                </div>
            </span>
            <div class="p-6 rounded-2xl bg-(--b-accent)">
                @if ($elements['extra_text'] && filled($data['extra_text']))
                <h2 class="font-heading text-6xl uppercase mb-4 max-w-lg text-(--b-heading)">{{ $data['extra_text'] }}</h2>
                @endif
                @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                <p class="text-lg font-semibold max-w-md">{{ $data['extra_text_2'] }}</p>
                @endif
            </div>
        </div>
    </div>
</div>
