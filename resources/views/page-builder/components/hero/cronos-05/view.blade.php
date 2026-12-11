<div class="relative overflow-x-clip">
    <div class="container mx-auto p-4 mt-8 relative z-10">
        <div class="flex flex-wrap items-center -m-4">
            @if ($elements['image'])
            <div class="w-full lg:w-1/2 p-4">
                @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
            </div>
            @endif
            <div class="w-full lg:w-1/2 p-4">
                <h1 class="font-heading text-(--b-accent) text-4xl md:text-5xl font-bold mb-5 max-w-xs md:max-w-md">{{ $data['title'] }}</h1>
                @if ($elements['subtitle'] && filled($data['subtitle']))
                <p class="text-(--b-heading) mb-6 max-w-lg">{{ $data['subtitle'] }}</p>
                @endif
                <div class="flex flex-wrap -m-2 mb-20">
                    <div class="p-2 w-full sm:w-auto">
                        @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn px-6 py-3 block text-center text-sm font-bold'])
                    </div>
                    @if ($elements['secondary_button'])
                    <div class="p-2 w-full sm:w-auto">
                        @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn px-6 py-3 block text-center text-sm font-bold'])
                    </div>
                    @endif
                </div>
                @if ($elements['logos'] && filled($data['logos']))
                <div class="flex flex-wrap -m-4">
                    @foreach ($data['logos'] as $item)
                    <div class="w-full sm:w-1/3 lg:w-1/6 p-4">
                        @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'h-6 mx-auto', 'placeholderClass' => 'h-6 mx-auto h-8 w-28'])
                    </div>
                    @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
