<div class="overflow-x-clip">
    <div class="container mx-auto px-4">
        @if ($elements['badge'] && filled($data['badge']))
        <div class="bg-(--b-accent)/10 px-2 py-1 text-xs font-bold inline-block mb-6">{{ $data['badge'] }}</div>
        @endif
        <div class="flex flex-wrap items-center -m-4 mb-12">
            <div class="w-full lg:w-1/2 p-4">
                <h1 class="font-heading font-bold text-4xl lg:text-5xl max-w-md lg:max-w-xl text-(--b-heading)">{{ $data['title'] }}</h1>
            </div>
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <div class="w-full lg:w-1/2 p-4">
                <p class="text-(--b-text) max-w-md">{{ $data['subtitle'] }}</p>
            </div>
            @endif
        </div>
        @foreach ($data['plans'] as $item)
        <div class="bg-(--b-surface) p-12 mb-8">
            <div class="flex flex-wrap items-center -m-4">
                <div class="w-full lg:w-1/4 p-4">
                    <h2 class="font-heading text-4xl font-bold text-(--b-heading)">{{ $item['name'] }}</h2>
                </div>
                <div class="w-full lg:w-1/3 p-4">
                    <ul>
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
                </div>
                <div class="w-full lg:w-1/4 p-4">
                    <div class="text-center">
                        <h2 class="font-heading text-5xl font-bold text-(--b-accent)">{{ $item['price'] }}</h2>
                        <p class="text-(--b-text)">{{ $item['period'] }}</p>
                    </div>
                </div>
                <div class="w-full lg:w-1/6 p-4">
                    @include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn px-6 py-3 block text-center w-full text-sm font-bold'])
                </div>
            </div>
        </div>
        @endforeach
        </div>
</div>
