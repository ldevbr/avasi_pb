<div class="overflow-x-clip">
    <div class="pb-container">
        <div class="p-8 rounded-2xl relative">
            @if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
            <img src="{{ $backgroundUrl }}" alt="" class="absolute inset-0 size-full object-cover" aria-hidden="true">
            <div class="absolute inset-0 bg-(--b-background)/70" aria-hidden="true"></div>
            @endif
            <div class="pb-card py-11 px-9 max-w-xl bg-(--b-background) relative">
                <div class="flex items-center flex-wrap gap-6 mb-4">
                    <div class="w-16 h-px bg-(--b-heading) text-(--b-background)"></div>
                    @if ($elements['logos'] && filled($data['logos']))
                    @foreach ($data['logos'] as $item)
                    <span>
                        @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'h-6 w-32'])
                    </span>
                    @endforeach
                    @endif
                    </div>
                <h1 class="pb-title mb-6 uppercase text-(--b-heading)">{{ $data['title'] }}</h1>
                @if ($elements['subtitle'] && filled($data['subtitle']))
                <p class="pb-lead mb-12 text-(--b-text)">{{ $data['subtitle'] }}</p>
                @endif
                <div class="flex flex-wrap gap-4">
                    @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn'])
                    @if ($elements['secondary_button'])
                    @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary'])
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
