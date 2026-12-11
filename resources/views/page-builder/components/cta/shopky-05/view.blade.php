<div class="overflow-x-clip">
    <div class="container mx-auto px-4">
        <div class="p-8 rounded-2xl relative">
            @if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
            <img src="{{ $backgroundUrl }}" alt="" class="absolute inset-0 size-full object-cover" aria-hidden="true">
            <div class="absolute inset-0 bg-(--b-background)/70" aria-hidden="true"></div>
            @endif
            <div class="py-11 px-9 max-w-xl bg-(--b-background) rounded-2xl relative">
                <div class="flex items-center flex-wrap gap-6 mb-4">
                    <div class="w-16 h-px bg-(--b-heading) text-(--b-background)"></div>
                    @if ($elements['logos'] && filled($data['logos']))
                    @foreach ($data['logos'] as $item)
                    <span>
                        @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'h-6', 'placeholderClass' => 'h-6 h-8 w-28'])
                    </span>
                    @endforeach
                    @endif
                    </div>
                <h1 class="mb-6 font-heading uppercase text-6xl md:text-8xl text-(--b-heading)">{{ $data['title'] }}</h1>
                @if ($elements['subtitle'] && filled($data['subtitle']))
                <p class="mb-12 text-(--b-text) text-lg font-semibold">{{ $data['subtitle'] }}</p>
                @endif
                <div class="flex flex-wrap gap-4">
                    @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn text-sm font-semibold px-8 h-12 inline-flex items-center'])
                    @if ($elements['secondary_button'])
                    @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary border text-sm font-semibold px-8 h-12 inline-flex items-center'])
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
