<div class="relative overflow-x-clip">
    <div class="pb-container p-4 mt-8 relative z-10">
        <div class="flex flex-wrap items-center -m-4">
            @if ($elements['image'])
            <div class="w-full lg:w-1/2 p-4">
                @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'w-full aspect-[4/3] max-h-[40rem]'])
            </div>
            @endif
            <div class="w-full lg:w-1/2 p-4">
                <h1 class="pb-display text-(--b-accent) mb-5 max-w-xs md:max-w-md">{{ $data['title'] }}</h1>
                @if ($elements['subtitle'] && filled($data['subtitle']))
                <p class="pb-lead text-(--b-heading) mb-6 max-w-lg">{{ $data['subtitle'] }}</p>
                @endif
                <div class="flex flex-wrap -m-2 mb-20">
                    <div class="p-2 w-full sm:w-auto">
                        @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn'])
                    </div>
                    @if ($elements['secondary_button'])
                    <div class="p-2 w-full sm:w-auto">
                        @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn'])
                    </div>
                    @endif
                </div>
                @if ($elements['logos'] && filled($data['logos']))
                <div class="flex flex-wrap -m-4">
                    @foreach ($data['logos'] as $item)
                    <div class="w-full sm:w-1/3 lg:w-1/6 p-4">
                        @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'h-6 mx-auto w-32'])
                    </div>
                    @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
