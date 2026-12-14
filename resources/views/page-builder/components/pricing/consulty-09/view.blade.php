<div class="overflow-x-clip">
    <div class="pb-container">
        @if ($elements['items'] && filled($data['items']))
        @foreach ($data['items'] as $item)
        <p class="text-(--b-text) text-center mb-6">{{ $item['text'] }}</p>
        @endforeach
        @endif
        <h1 class="pb-title text-center mb-6 text-(--b-heading)">{{ $data['title'] }}</h1>
        <div class="flex justify-center mb-6">
            <div class="pb-card border border-(--b-text)/20 p-2 flex flex-wrap items-center">
                @if ($elements['subtitle'] && filled($data['subtitle']))
                <span class="pb-lead pb-card inline-block bg-(--b-accent) py-2 px-5 text-(--b-button-text)">{{ $data['subtitle'] }}</span>
                @endif
                @if ($elements['extra_text'] && filled($data['extra_text']))
                <span class="inline-block rounded-4xl py-2 px-5">{{ $data['extra_text'] }}</span>
                @endif
                @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                <span class="text-sm inline-block bg-(--b-accent)/10 px-3 py-2 rounded-full">{{ $data['extra_text_2'] }}</span>
                @endif
            </div>
        </div>
        <div class="flex justify-center">
            <div class="overflow-x-auto">
                <div class="flex gap-6 overflow-x-auto snap-x snap-mandatory [scrollbar-width:thin]">
                    @foreach ($data['plans'] as $item)
                    <div class="w-96 shrink-0 snap-start">
                        <div class="pb-card border border-(--b-text)/20 p-8">
                            <p class="pb-heading mb-2">{{ $item['name'] }}</p>
                            <p class="text-(--b-text) mb-8">{{ $item['text'] }}</p>
                            <h2 class="pb-price mb-8 text-(--b-heading)">{{ $item['price'] }}</h2>
                            <div class="w-full h-px bg-(--b-surface) mb-8"></div>
                            <ul class="flex flex-col gap-4 mb-6">
                                @foreach ($pb->lines($item['features']) as $line)
                                <li class="flex items-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="19" height="18" viewbox="0 0 19 18" fill="none">
                                        <path d="M4.20508 9.75L7.20508 12.75L14.7051 5.25" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                    </svg>
                                    <span class="tracking-tight font-medium">{{ $line }}</span>
                                </li>
                                @endforeach
                                </ul>
                            @include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn-secondary mb-3'])
                            <p class="text-sm text-(--b-text)">{{ $item['extra_text'] }}</p>
                        </div>
                    </div>
                    @endforeach
                    <div class="w-96 shrink-0 snap-start">
                        <div class="pb-card bg-(--b-heading) p-8 relative overflow-hidden text-(--b-background)">
                            @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
                            <div class="absolute right-3 top-3">
                                <span class="text-sm pb-card inline-block bg-(--b-heading) px-3 py-2 text-(--b-background)">{{ $data['extra_text_3'] }}</span>
                            </div>
                            @endif
                            @if ($elements['items_2'] && filled($data['items_2']))
                            @foreach ($data['items_2'] as $item)
                            <p class="text-(--b-background) mb-2">{{ $item['text'] }}</p>
                            @endforeach
                            @endif
                            @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
                            <h2 class="mb-8 text-(--b-background)">{{ $data['extra_text_4'] }}</h2>
                            @endif
                            <div class="w-full h-px bg-(--b-heading) mb-8 text-(--b-background)"></div>
                            @if ($elements['items_3'] && filled($data['items_3']))
                            <ul class="flex flex-col gap-4 mb-6">
                                @foreach ($data['items_3'] as $item)
                                <li class="flex items-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="19" height="18" viewbox="0 0 19 18" fill="none">
                                        <path d="M4.20508 9.75L7.20508 12.75L14.7051 5.25" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                    </svg>
                                    <span class="text-(--b-background)">{{ $item['text'] }}</span>
                                </li>
                                @endforeach
                                </ul>
                            @endif
                            @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary mb-3 text-(--b-background)'])
                            </div>
                    </div>
                    </div>
            </div>
        </div>
    </div>
</div>
