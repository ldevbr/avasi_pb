<div class="p-6 overflow-x-clip">
    <div class="relative overflow-hidden rounded-2xl">
        <div class="flex flex-wrap">
            <div class="w-full lg:w-1/2">
                <div class="py-10 px-11">
                    <h3 class="mb-3 font-heading text-3xl text-(--b-heading)">{{ $data['title'] }}</h3>
                    @if ($elements['subtitle'] && filled($data['subtitle']))
                    <h3 class="mb-14 font-heading text-6xl text-(--b-heading)">{{ $data['subtitle'] }}</h3>
                    @endif
                    <div class="flex flex-wrap gap-4">
                        @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary border text-sm font-semibold px-8 h-12 inline-flex items-center'])
                        @if ($elements['secondary_button'])
                        @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary border text-sm font-semibold px-5 h-12 inline-flex items-center'])
                        @endif
                    </div>
                </div>
            </div>
            @if ($elements['image'])
            <div class="w-full lg:w-1/2">
                @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'mx-auto lg:absolute lg:right-0 lg:bottom-0 object-cover w-full', 'placeholderClass' => 'mx-auto lg:absolute lg:right-0 lg:bottom-0 object-cover w-full aspect-[4/3]'])
            </div>
            @endif
        </div>
    </div>
</div>
