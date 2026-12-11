<div class="overflow-x-clip">
    <div class="container mx-auto px-4">
        <div class="flex flex-wrap items-center -m-4">
            <div class="w-full lg:w-1/2 p-4">
                <div class="overflow-hidden">
                    <div class="flex -mx-4 overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                        <div class="shrink-0 px-4 w-full snap-start">
                            <h2 class="font-heading text-4xl font-bold max-w-md mb-10 text-(--b-heading)">{{ $data['title'] }}</h2>
                            @if ($elements['items'] && filled($data['items']))
                            @foreach ($data['items'] as $item)
                            <p class="text-(--b-accent) font-bold text-xl mb-1">{{ $item['text'] }}</p>
                            @endforeach
                            @endif
                            </div>
                        <div class="shrink-0 px-4 w-full snap-start">
                            @if ($elements['subtitle'] && filled($data['subtitle']))
                            <h2 class="font-heading text-4xl font-bold max-w-md mb-10 text-(--b-heading)">{{ $data['subtitle'] }}</h2>
                            @endif
                            @if ($elements['items_2'] && filled($data['items_2']))
                            @foreach ($data['items_2'] as $item)
                            <p class="text-(--b-accent) font-bold text-xl mb-1">{{ $item['text'] }}</p>
                            @endforeach
                            @endif
                            </div>
                        <div class="shrink-0 px-4 w-full snap-start">
                            @if ($elements['extra_text'] && filled($data['extra_text']))
                            <h2 class="font-heading text-4xl font-bold max-w-md mb-10 text-(--b-heading)">{{ $data['extra_text'] }}</h2>
                            @endif
                            @if ($elements['items_3'] && filled($data['items_3']))
                            @foreach ($data['items_3'] as $item)
                            <p class="text-(--b-accent) font-bold text-xl mb-1">{{ $item['text'] }}</p>
                            @endforeach
                            @endif
                            </div>
                    </div>
                </div>
                <div class="flex">
                </div>
            </div>
            <div class="w-full lg:w-1/2 relative p-4 lg:p-0">
                @if ($elements['image'])
                <div class="relative">
                    @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'w-full object-cover', 'placeholderClass' => 'w-full object-cover aspect-[4/3]'])
                </div>
                @endif
                @if ($elements['image_2'])
                @include('page-builder.partials.image', ['image' => $data['image_2'], 'class' => 'absolute hidden lg:block object-cover top-0 right-0 w-full opacity-60', 'placeholderClass' => 'absolute hidden lg:block object-cover top-0 right-0 w-full opacity-60 aspect-[4/3]'])
                @endif
            </div>
        </div>
    </div>
</div>
