<div class="px-4 md:px-24 overflow-x-clip">
    <div>
        <div class="flex flex-wrap items-end -m-4 mb-48">
            <div class="w-full lg:w-1/2 p-4">
                <h1 class="font-heading tracking-tight text-(--b-heading) text-5xl md:text-7xl font-medium max-w-md md:max-w-2xl">{{ $data['title'] }}</h1>
            </div>
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <div class="w-full lg:w-1/2 p-4">
                <p class="text-(--b-heading) text-xl max-w-xl">{{ $data['subtitle'] }}</p>
            </div>
            @endif
        </div>
        @if ($elements['image'])
        <div class="relative">
            @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'w-full object-cover rounded-tl-2xl rounded-tr-2xl', 'placeholderClass' => 'w-full object-cover rounded-tl-2xl rounded-tr-2xl aspect-[4/3]'])
        </div>
        @endif
    </div>
</div>
