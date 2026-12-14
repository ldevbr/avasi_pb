<div class="px-8 md:px-40 overflow-hidden overflow-x-clip">
    <div class="flex flex-wrap -m-4">
        <div class="w-full lg:w-1/2 p-4">
            <div class="flex flex-col items-start justify-between h-full gap-8">
                @if ($elements['image'])
                @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'h-16 w-full'])
                @endif
                <div>
                    <h1 class="pb-title text-(--b-heading) mb-6">{{ $data['title'] }}</h1>
                    @if ($elements['subtitle'] && filled($data['subtitle']))
                    <p class="pb-lead text-(--b-heading) max-w-lg">{{ $data['subtitle'] }}</p>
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
                            @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'mb-14 mr-6 w-full aspect-[4/3] max-h-[40rem]'])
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
