<div class="p-4 overflow-x-clip">
        <div class="px-5 sm:px-8 xl:px-12 rounded-3xl">
            <div class="container mx-auto px-4">
                <div class="flex mb-4 items-center">
                    <svg width="8" height="8" viewbox="0 0 8 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="4" cy="4" r="4" fill="currentColor"></circle>
                    </svg>
                    @if ($elements['badge'] && filled($data['badge']))
                    <span class="inline-block ml-2 text-sm font-medium text-(--b-button-text)">{{ $data['badge'] }}</span>
                    @endif
                </div>
                <div class="border-t border-(--b-button-text)/20 pt-14">
                    <h1 class="font-heading text-4xl sm:text-6xl text-(--b-button-text) mb-24">{{ $data['title'] }}</h1>
                    <div class="flex flex-wrap -mx-4">
                        @foreach ($data['benefits'] as $item)
                        <div class="w-full sm:w-1/2 px-4 mb-16">
                            <div>
                                <svg width="48" height="48" viewbox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M0 8C0 3.58172 3.58172 0 8 0H40C44.4183 0 48 3.58172 48 8V40C48 44.4183 44.4183 48 40 48H8C3.58172 48 0 44.4183 0 40V8Z" fill="currentColor"></path>
                                    <circle cx="16" cy="16" r="4" fill="currentColor"></circle>
                                    <circle cx="24" cy="32" r="4" fill="currentColor"></circle>
                                    <circle cx="32" cy="16" r="4" fill="currentColor"></circle>
                                </svg>
                                <div class="mt-6">
                                    <h5 class="text-2xl font-medium text-(--b-button-text) mb-3">{{ $item['title'] }}</h5>
                                    <p class="text-(--b-button-text) opacity-80 mb-6">{{ $item['text'] }}</p>
                                    @include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'inline-block text-lg font-medium text-(--b-heading) hover:text-(--b-accent)'])
                                </div>
                            </div>
                        </div>
                        @endforeach
                        </div>
                </div>
            </div>
        </div>
    </div>
