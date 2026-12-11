<div class="px-8 md:px-32 overflow-x-clip">
    <h1 class="font-heading tracking-tight text-4xl md:text-6xl font-medium text-center mb-6 max-w-sm md:max-w-2xl mx-auto text-(--b-heading)">{{ $data['title'] }}</h1>
    @if ($elements['subtitle'] && filled($data['subtitle']))
    <p class="tracking-tight text-(--b-text) text-lg mb-16 text-center max-w-xl mx-auto">{{ $data['subtitle'] }}</p>
    @endif
    <div class="flex justify-center">
        <div class="overflow-x-auto">
            <div class="flex gap-9">
                @if ($elements['items'] && filled($data['items']))
                <div class="w-80 shrink-0">
                    @foreach ($data['items'] as $item)
                    <div class="bg-(--b-surface) rounded-tl-2xl rounded-tr-2xl px-8 pb-8 pt-20 h-36">
                        <p class="text-xl font-medium tracking-tight">{{ $item['text'] }}</p>
                    </div>
                    @endforeach
                    </div>
                @endif
                @foreach ($data['plans'] as $item)
                <div class="w-80 border border-(--b-text)/20 rounded-2xl shrink-0">
                    <div class="bg-(--b-surface) rounded-tl-2xl rounded-tr-2xl p-8 h-36">
                        <p class="text-lg font-semibold tracking-tight text-center mb-1">{{ $item['name'] }}</p>
                        <h2 class="font-heading tracking-tight font-medium text-4xl text-center text-(--b-heading)">{{ $item['price'] }}</h2>
                    </div>
                    <div class="px-4 pb-7">
                        <div class="py-4 px-6 border-b border-(--b-text)/20 h-16 flex flex-col justify-center">
                            <div class="flex justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewbox="0 0 20 20" fill="none">
                                    <path d="M5 15L15 5M5 5L15 15" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                </svg>
                            </div>
                        </div>
                        <div class="py-4 px-6 border-b border-(--b-text)/20 h-16 flex flex-col justify-center">
                            <p class="font-medium tracking-tight text-(--b-text) text-center">{{ $item['text'] }}</p>
                        </div>
                        <div class="py-4 px-6 border-b border-(--b-text)/20 h-16 flex flex-col justify-center">
                            <div class="flex justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewbox="0 0 20 20" fill="none">
                                    <path d="M5 15L15 5M5 5L15 15" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                </svg>
                            </div>
                        </div>
                        <div class="py-4 px-6 border-b border-(--b-text)/20 h-16 flex flex-col justify-center">
                            <div class="flex justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewbox="0 0 20 20" fill="none">
                                    <path d="M5 15L15 5M5 5L15 15" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                </svg>
                            </div>
                        </div>
                        <div class="py-4 px-6 border-b border-(--b-text)/20 h-16 flex flex-col justify-center">
                            <div class="flex justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewbox="0 0 20 20" fill="none">
                                    <path d="M5 15L15 5M5 5L15 15" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                </svg>
                            </div>
                        </div>
                        <div class="py-4 px-6 border-b border-(--b-text)/20 h-16 flex flex-col justify-center">
                            <p class="font-medium tracking-tight text-(--b-text) text-center">{{ $item['extra_text'] }}</p>
                        </div>
                        <div class="py-4 px-6 border-b border-(--b-text)/20 h-16 flex flex-col justify-center mb-8">
                            <div class="flex justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewbox="0 0 20 20" fill="none">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M16.7071 5.29289C17.0976 5.68342 17.0976 6.31658 16.7071 6.70711L8.70711 14.7071C8.31658 15.0976 7.68342 15.0976 7.29289 14.7071L3.29289 10.7071C2.90237 10.3166 2.90237 9.68342 3.29289 9.29289C3.68342 8.90237 4.31658 8.90237 4.70711 9.29289L8 12.5858L15.2929 5.29289C15.6834 4.90237 16.3166 4.90237 16.7071 5.29289Z" fill="currentColor"></path>
                                </svg>
                            </div>
                        </div>
                        @include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn-secondary h-16 w-full border px-5 py-4 inline-flex items-center justify-center tracking-tight font-bold'])
                    </div>
                </div>
                @endforeach
                </div>
        </div>
    </div>
</div>
