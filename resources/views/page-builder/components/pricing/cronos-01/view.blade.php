<div class="overflow-x-clip">
    <div class="container mx-auto px-4">
        @if ($elements['badge'] && filled($data['badge']))
        <div class="flex justify-center mb-6">
            <div class="bg-(--b-accent)/10 px-2 py-1 text-xs font-bold inline-block">{{ $data['badge'] }}</div>
        </div>
        @endif
        <h1 class="font-heading text-center text-4xl lg:text-5xl font-bold max-w-md lg:max-w-xl mx-auto mb-4 text-(--b-heading)">{{ $data['title'] }}</h1>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="text-(--b-text) text-center max-w-xl mx-auto mb-6">{{ $data['subtitle'] }}</p>
        @endif
        <div class="flex flex-wrap justify-center mb-12">
            @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'w-full md:w-auto py-4 text-center px-14 font-bold text-sm hover:underline'])
            @if ($elements['secondary_button'])
            @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'w-full md:w-auto py-4 text-center px-14 font-bold text-sm hover:underline'])
            @endif
        </div>
        <div class="flex flex-wrap items-center -m-4">
            @foreach ($data['plans'] as $item)
            <div class="w-full lg:w-1/3 p-4">
                <div class="bg-(--b-surface) p-6">
                    <p class="text-center text-xl font-bold mb-4">{{ $item['name'] }}</p>
                    <h2 class="font-heading text-(--b-accent) text-center text-5xl font-bold mb-6">{{ $item['price'] }}</h2>
                    <h2 class="font-heading text-(--b-accent) text-center text-5xl font-bold mb-6">{{ $item['text'] }}</h2>
                    <ul class="mb-6">
                        @foreach ($pb->lines($item['features']) as $line)
                        <li class="flex gap-2 items-center mb-3">
                            <span>
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewbox="0 0 24 24" fill="none">
                                    <path d="M12 21C16.9706 21 21 16.9706 21 12C21 7.02944 16.9706 3 12 3C7.02944 3 3 7.02944 3 12C3 16.9706 7.02944 21 12 21Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                    <path d="M8 11.5L11 14.5L17 8.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                </svg>
                            </span>
                            <p class="text-(--b-text)">{{ $line }}</p>
                        </li>
                        @endforeach
                        </ul>
                    @include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn px-6 py-3 block text-center w-full sm:w-auto text-sm font-bold'])
                </div>
            </div>
            @endforeach
            <div class="w-full lg:w-1/3 p-4">
                <div class="bg-(--b-accent) p-6">
                    @if ($elements['note'] && filled($data['note']))
                    <p class="text-center text-(--b-button-text) text-xl font-bold mb-4">{{ $data['note'] }}</p>
                    @endif
                    @if ($elements['items'] && filled($data['items']))
                    @foreach ($data['items'] as $item)
                    <h2 class="font-heading text-(--b-button-text) text-center text-5xl font-bold mb-6">{{ $item['text'] }}</h2>
                    @endforeach
                    @endif
                    @if ($elements['items_2'] && filled($data['items_2']))
                    <ul class="mb-6">
                        @foreach ($data['items_2'] as $item)
                        <li class="flex gap-2 items-center mb-3">
                            <span>
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewbox="0 0 24 24" fill="none">
                                    <path d="M12 21C16.9706 21 21 16.9706 21 12C21 7.02944 16.9706 3 12 3C7.02944 3 3 7.02944 3 12C3 16.9706 7.02944 21 12 21Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                    <path d="M8 11.5L11 14.5L17 8.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                </svg>
                            </span>
                            <p class="text-(--b-button-text)">{{ $item['text'] }}</p>
                        </li>
                        @endforeach
                        </ul>
                    @endif
                    @if ($elements['link'])
                    @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'pb-btn-secondary px-6 py-3 block text-center w-full sm:w-auto text-sm font-bold'])
                    @endif
                </div>
            </div>
            </div>
    </div>
</div>
