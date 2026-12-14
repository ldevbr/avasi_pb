<div class="p-6 overflow-x-clip">
    <div class="relative overflow-hidden rounded-2xl">
        <div class="flex flex-wrap">
            <div class="w-full lg:w-1/2">
                <div class="py-10 px-11">
                    <h3 class="pb-title mb-3 text-(--b-heading)">{{ $data['title'] }}</h3>
                    @if ($elements['subtitle'] && filled($data['subtitle']))
                    <h3 class="pb-lead mb-14 text-(--b-heading)">{{ $data['subtitle'] }}</h3>
                    @endif
                    <div class="flex flex-wrap gap-4">
                        @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary'])
                        @if ($elements['secondary_button'])
                        @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary'])
                        @endif
                    </div>
                </div>
            </div>
            @if ($elements['image'])
            <div class="w-full lg:w-1/2">
                @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'mx-auto lg:absolute lg:right-0 lg:bottom-0 lg:w-1/2 lg:h-full w-full aspect-[4/3] max-h-[40rem]'])
            </div>
            @endif
        </div>
    </div>
</div>
