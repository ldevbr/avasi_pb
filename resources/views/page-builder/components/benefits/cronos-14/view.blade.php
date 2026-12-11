<div class="overflow-x-clip">
    <div class="container mx-auto px-4">
        <div class="flex flex-wrap items-center -m-4">
            @if ($elements['image'])
            <div class="w-full lg:w-1/2 p-4">
                <div class="lg:max-w-md lg:mr-auto relative">
                    @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'w-full object-cover h-full', 'placeholderClass' => 'w-full object-cover h-full'])
                </div>
            </div>
            @endif
            <div class="w-full lg:w-1/2 p-4">
                <h1 class="font-heading font-bold text-4xl mb-16 max-w-md text-(--b-heading)">{{ $data['title'] }}</h1>
                @foreach ($data['benefits'] as $item)
                <div class="flex gap-4 mb-6">
                    <span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewbox="0 0 24 24" fill="none">
                            <path d="M12 21C16.9706 21 21 16.9706 21 12C21 7.02944 16.9706 3 12 3C7.02944 3 3 7.02944 3 12C3 16.9706 7.02944 21 12 21Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                            <path d="M8 11.5L11 14.5L17 8.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                    </span>
                    <div>
                        <h2 class="text-xl font-bold mb-3 text-(--b-heading)">{{ $item['title'] }}</h2>
                        <p class="text-(--b-text) max-w-sm">{{ $item['text'] }}</p>
                    </div>
                </div>
                @endforeach
                </div>
        </div>
    </div>
</div>
