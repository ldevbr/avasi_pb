<div class="overflow-x-clip">
    <div class="container mx-auto px-4">
        @if ($elements['items'] && filled($data['items']))
        @foreach ($data['items'] as $item)
        <p class="tracking-tight text-(--b-text) font-medium text-center mb-6">{{ $item['text'] }}</p>
        @endforeach
        @endif
        <h1 class="font-heading tracking-tight text-4xl md:text-6xl font-medium text-center mb-6 text-(--b-heading)">{{ $data['title'] }}</h1>
        <div class="flex justify-center mb-6">
            <div class="rounded-4xl border border-(--b-text)/20 p-2 flex flex-wrap items-center">
                @if ($elements['subtitle'] && filled($data['subtitle']))
                <span class="inline-block rounded-4xl bg-(--b-accent) py-2 px-5 text-(--b-button-text) font-medium tracking-tight">{{ $data['subtitle'] }}</span>
                @endif
                @if ($elements['extra_text'] && filled($data['extra_text']))
                <span class="inline-block rounded-4xl py-2 px-5 font-medium tracking-tight">{{ $data['extra_text'] }}</span>
                @endif
                @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                <span class="inline-block bg-(--b-accent)/10 px-3 py-2 rounded-full text-xs font-semibold tracking-tight">{{ $data['extra_text_2'] }}</span>
                @endif
            </div>
        </div>
        <div class="flex justify-center">
            <div class="overflow-x-auto">
                <div class="flex gap-6">
                    @foreach ($data['plans'] as $item)
                    <div class="w-96 shrink-0">
                        <div class="border border-(--b-text)/20 rounded-2xl p-8">
                            <p class="tracking-tight text-lg font-semibold mb-2">{{ $item['name'] }}</p>
                            <p class="tracking-tight text-(--b-text) mb-8">{{ $item['text'] }}</p>
                            <h2 class="font-heading tracking-tight mb-8 text-(--b-heading)">
                                <span class="text-5xl font-medium">{{ $item['price'] }}</span>
                                <span class="hidden text-5xl font-medium">{{ $item['extra_text'] }}</span>
                                <span>{{ $item['period'] }}</span>
                                <span class="hidden">{{ $item['extra_text_2'] }}</span>
                            </h2>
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
                            @include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn-secondary mb-3 h-16 px-5 py-4 inline-flex items-center justify-center tracking-tight font-bold'])
                            <p class="tracking-tight text-(--b-text) text-sm">{{ $item['extra_text_3'] }}</p>
                        </div>
                    </div>
                    @endforeach
                    <div class="w-96 shrink-0">
                        <div class="bg-(--b-heading) rounded-2xl p-8 relative overflow-hidden text-(--b-background)">
                            @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
                            <div class="absolute right-3 top-3">
                                <span class="inline-block bg-(--b-heading) rounded-lg px-3 py-2 text-sm font-semibold text-(--b-background)">{{ $data['extra_text_3'] }}</span>
                            </div>
                            @endif
                            @if ($elements['items_2'] && filled($data['items_2']))
                            @foreach ($data['items_2'] as $item)
                            <p class="tracking-tight text-lg text-(--b-background) font-semibold mb-2">{{ $item['text'] }}</p>
                            @endforeach
                            @endif
                            <h2 class="font-heading tracking-tight mb-8 text-(--b-background)">
                                @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
                                <span class="text-5xl font-medium">{{ $data['extra_text_4'] }}</span>
                                @endif
                                @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
                                <span class="hidden text-5xl font-medium">{{ $data['extra_text_5'] }}</span>
                                @endif
                                @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
                                <span>{{ $data['extra_text_6'] }}</span>
                                @endif
                                @if ($elements['extra_text_7'] && filled($data['extra_text_7']))
                                <span class="hidden">{{ $data['extra_text_7'] }}</span>
                                @endif
                            </h2>
                            <div class="w-full h-px bg-(--b-heading) mb-8 text-(--b-background)"></div>
                            @if ($elements['items_3'] && filled($data['items_3']))
                            <ul class="flex flex-col gap-4 mb-6">
                                @foreach ($data['items_3'] as $item)
                                <li class="flex items-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="19" height="18" viewbox="0 0 19 18" fill="none">
                                        <path d="M4.20508 9.75L7.20508 12.75L14.7051 5.25" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                    </svg>
                                    <span class="tracking-tight font-medium text-(--b-background)">{{ $item['text'] }}</span>
                                </li>
                                @endforeach
                                </ul>
                            @endif
                            @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary h-16 mb-3 border px-5 py-4 inline-flex items-center justify-center tracking-tight font-bold'])
                            </div>
                    </div>
                    </div>
            </div>
        </div>
    </div>
</div>
