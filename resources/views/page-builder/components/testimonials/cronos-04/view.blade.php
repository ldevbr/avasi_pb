<div class="overflow-x-clip">
    <div class="pb-container">
        <div class="flex flex-wrap items-center -m-4">
            <div class="w-full lg:w-1/2 p-4">
                <div class="overflow-hidden">
                    <h2 class="pb-title mb-12 text-(--b-heading)">{{ $data['title'] }}</h2>
                        @if ($elements['items'] && filled($data['items']))
                        <div class="flex -mx-4 overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                        @foreach ($data['items'] as $item)
                        <div class="shrink-0 px-4 w-full snap-start">
                            <h2 class="pb-heading max-w-md mb-10 text-(--b-heading)">{{ $item['title'] }}</h2>
                            <p class="text-(--b-accent) mb-1">{{ $item['text'] }}</p>
                            <p class="mb-10">{{ $item['extra_text'] }}</p>
                        </div>
                        @endforeach
                        </div>
                        @endif
                </div>
                <div class="flex">
                </div>
            </div>
            <div class="w-full lg:w-1/2 relative p-4 lg:p-0">
                @if ($elements['image'])
                <div class="relative">
                    @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'w-full aspect-[4/3] max-h-[40rem]'])
                </div>
                @endif
                @if ($elements['image_2'])
                @include('page-builder.partials.image', ['image' => $data['image_2'], 'role' => 'photo', 'frame' => 'absolute hidden lg:block top-0 right-0 w-full opacity-60 aspect-[4/3] max-h-[40rem]'])
                @endif
            </div>
        </div>
    </div>
</div>
