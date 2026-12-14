<div class="px-4 md:px-24 overflow-x-clip">
    <div>
        <div class="flex flex-wrap items-end -m-4 mb-48">
            <div class="w-full lg:w-1/2 p-4">
                <h1 class="pb-display text-(--b-heading) max-w-md md:max-w-2xl">{{ $data['title'] }}</h1>
            </div>
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <div class="w-full lg:w-1/2 p-4">
                <p class="pb-lead text-(--b-heading) max-w-xl">{{ $data['subtitle'] }}</p>
            </div>
            @endif
        </div>
        @if ($elements['image'])
        <div class="relative">
            @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'w-full rounded-tl-2xl rounded-tr-2xl aspect-[4/3] max-h-[40rem]'])
        </div>
        @endif
    </div>
</div>
