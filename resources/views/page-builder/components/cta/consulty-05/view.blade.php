<div class="px-8 md:px-24 overflow-x-clip">
    <div class="flex flex-wrap -m-4">
        <div class="w-full lg:w-2/3 p-4">
            <h1 class="pb-title text-(--b-heading) max-w-lg md:max-w-3xl mb-6">{{ $data['title'] }}</h1>
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <p class="pb-lead text-(--b-text) mb-10">{{ $data['subtitle'] }}</p>
            @endif
            @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary'])
        </div>
        @if ($elements['image'])
        <div class="w-full lg:w-1/3 p-4">
            @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'w-full aspect-[4/3] max-h-[40rem]'])
        </div>
        @endif
    </div>
</div>
