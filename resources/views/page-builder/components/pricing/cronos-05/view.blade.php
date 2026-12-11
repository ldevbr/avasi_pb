<div class="overflow-x-clip">
    <div class="container mx-auto px-4">
        @if ($elements['badge'] && filled($data['badge']))
        <div class="flex justify-center mb-6">
            <div class="bg-(--b-accent)/10 px-2 py-1 text-xs font-bold inline-block">{{ $data['badge'] }}</div>
        </div>
        @endif
        <h1 class="font-heading text-center text-4xl lg:text-5xl font-bold max-w-2xl lg:max-w-5xl mx-auto mb-4 text-(--b-heading)">{{ $data['title'] }}</h1>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="text-(--b-text) text-center max-w-xl mx-auto mb-12">{{ $data['subtitle'] }}</p>
        @endif
        @foreach ($data['plans'] as $item)
        <div class="bg-(--b-surface) py-7 pr-7 pl-7 md:pl-12 mb-8">
            <div class="flex flex-wrap items-center -m-4">
                <div class="w-full lg:w-2/3 p-4">
                    <h2 class="font-heading text-4xl font-bold mb-4 max-w-xs text-(--b-heading)">{{ $item['name'] }}</h2>
                    <p class="text-(--b-text) mb-6 max-w-md">{{ $item['text'] }}</p>
                    <div class="flex flex-wrap -m-2">
                        @foreach ($pb->lines($item['features']) as $line)
                        <div class="w-full lg:w-1/2 p-2">
                            <div class="flex items-center gap-2">
                                <span>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewbox="0 0 24 24" fill="none">
                                        <path d="M12 21C16.9706 21 21 16.9706 21 12C21 7.02944 16.9706 3 12 3C7.02944 3 3 7.02944 3 12C3 16.9706 7.02944 21 12 21Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                        <path d="M8 11.5L11 14.5L17 8.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                    </svg>
                                </span>
                                <span class="text-(--b-text)">{{ $line }}</span>
                            </div>
                        </div>
                        @endforeach
                        </div>
                </div>
                <div class="w-full lg:w-1/3 p-4">
                    <div class="bg-(--b-background) py-6 px-12">
                        <p class="text-center text-xl font-bold mb-1">{{ $item['extra_text'] }}</p>
                        <p class="text-(--b-text) text-center mb-8">{{ $item['extra_text_2'] }}</p>
                        <h2 class="font-heading text-(--b-accent) font-bold text-center text-5xl mb-8">{{ $item['price'] }}</h2>
                        @include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn px-6 py-3 mb-3 block text-center w-full sm:w-auto text-sm font-bold'])
                        <p class="text-center text-(--b-text)">{{ $item['extra_text_3'] }}</p>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
        </div>
</div>
