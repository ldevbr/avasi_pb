<div class="px-8 md:px-24 overflow-x-clip">
    <div class="flex flex-wrap -m-4">
        <div class="w-full lg:w-2/3 p-4">
            <h1 class="font-heading tracking-tight text-(--b-heading) text-4xl md:text-6xl font-medium max-w-lg md:max-w-3xl mb-6">{{ $data['title'] }}</h1>
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <p class="tracking-tight text-(--b-text) text-lg mb-10">{{ $data['subtitle'] }}</p>
            @endif
            @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary h-16 border px-6 py-4 inline-flex items-center justify-center tracking-tight font-bold'])
        </div>
        @if ($elements['image'])
        <div class="w-full lg:w-1/3 p-4">
            @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'w-full object-cover', 'placeholderClass' => 'w-full object-cover aspect-[4/3]'])
        </div>
        @endif
    </div>
</div>
