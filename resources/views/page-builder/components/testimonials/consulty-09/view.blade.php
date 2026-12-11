<div class="px-8 md:px-40 overflow-hidden overflow-x-clip">
    <div class="flex flex-wrap -m-4">
        <div class="w-full lg:w-1/2 p-4">
            <div class="flex flex-col items-start justify-between h-full gap-8">
                @if ($elements['image'])
                @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'h-16', 'placeholderClass' => 'h-16 w-full'])
                @endif
                <div>
                    <h1 class="font-heading tracking-tight text-(--b-heading) text-4xl font-medium mb-6">{{ $data['title'] }}</h1>
                    @if ($elements['subtitle'] && filled($data['subtitle']))
                    <p class="tracking-tight text-(--b-heading) text-xl max-w-lg">{{ $data['subtitle'] }}</p>
                    @endif
                </div>
            </div>
        </div>
        @if ($elements['images'] && filled($data['images']))
        <div class="w-full lg:w-1/2 p-4">
            <div class="relative">
                <div class="absolute left-0">
                    <div class="flex">
                        @foreach ($data['images'] as $item)
                        <div class="shrink-0">
                            @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'mb-14 mr-6 w-full', 'placeholderClass' => 'mb-14 mr-6 w-full aspect-[4/3]'])
                            <div class="bg-(--b-accent) h-px w-full"></div>
                        </div>
                        @endforeach
                        </div>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
