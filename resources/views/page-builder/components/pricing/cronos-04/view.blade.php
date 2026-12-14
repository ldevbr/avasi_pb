<div class="overflow-x-clip">
    <div class="pb-container">
        <div class="flex flex-wrap items-center -m-4">
            <div class="w-full lg:w-1/3 p-4">
                @if ($elements['badge'] && filled($data['badge']))
                <div class="pb-eyebrow bg-(--b-accent) px-2 py-1 mb-6 inline-block">{{ $data['badge'] }}</div>
                @endif
                <h1 class="pb-title mb-6 text-(--b-heading)">{{ $data['title'] }}</h1>
                @if ($elements['subtitle'] && filled($data['subtitle']))
                <p class="pb-lead text-(--b-text) max-w-xs">{{ $data['subtitle'] }}</p>
                @endif
            </div>
            <div class="w-full lg:w-1/3 p-4">
                <div class="bg-(--b-accent) p-6">
                    @if ($elements['extra_text'] && filled($data['extra_text']))
                    <p class="text-center text-(--b-button-text) mb-4">{{ $data['extra_text'] }}</p>
                    @endif
                    @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                    <h2 class="text-(--b-button-text) text-center mb-6">{{ $data['extra_text_2'] }}</h2>
                    @endif
                    @if ($elements['items'] && filled($data['items']))
                    <ul class="mb-6">
                        @foreach ($data['items'] as $item)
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
                    @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary w-full sm:w-auto'])
                </div>
            </div>
            <div class="w-full lg:w-1/3 p-4">
                <div class="bg-(--b-surface) p-6">
                    @if ($elements['note'] && filled($data['note']))
                    <p class="text-center mb-4">{{ $data['note'] }}</p>
                    @endif
                    @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
                    <h2 class="text-(--b-accent) text-center mb-6">{{ $data['extra_text_3'] }}</h2>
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
                            <p class="text-(--b-text)">{{ $item['text'] }}</p>
                        </li>
                        @endforeach
                        </ul>
                    @endif
                    @if ($elements['secondary_button'])
                    @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn w-full sm:w-auto'])
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
