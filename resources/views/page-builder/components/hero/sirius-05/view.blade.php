<div class="overflow-x-clip">
    <div class="container mx-auto px-4">
        <div class="flex flex-wrap items-center -m-4">
            <div class="w-full lg:w-1/2 p-4">
                <div class="flex items-center">
                    <span class="shrink-0 inline-flex items-center justify-center rounded-2xl bg-(--b-accent)/10 mr-6 w-16 h-16">
                        <svg width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M7.5 5H16.875" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                            <path d="M7.50049 10H16.875" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                            <path d="M7.50049 15H16.875" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                            <path d="M3.125 5H4.375" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                            <path d="M3.12549 10H4.37501" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                            <path d="M3.12549 15H4.37501" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                    </span>
                    <div>
                        <h4 class="text-(--b-accent) text-xl font-semibold mb-2">{{ $data['title'] }}</h4>
                        @if ($elements['subtitle'] && filled($data['subtitle']))
                        <p class="text-(--b-text) text-sm">{{ $data['subtitle'] }}</p>
                        @endif
                    </div>
                </div>
            </div>
            <div class="w-full lg:w-1/2 p-4">
                <div class="flex lg:justify-end flex-wrap gap-2">
                    @if ($elements['avatars'] && filled($data['avatars']))
                    @foreach ($data['avatars'] as $item)
                    <span class="inline-block">
                        @include('page-builder.partials.image', ['image' => $item['avatar'], 'class' => 'object-cover w-12 h-12 rounded-2xl', 'placeholderClass' => 'object-cover w-12 h-12 rounded-2xl size-10 rounded-full'])
                    </span>
                    @endforeach
                    @endif
                    <span class="w-12 h-12 shrink-0 rounded-2xl border border-(--b-text)/20 inline-flex items-center justify-center bg-(--b-background) hover:bg-(--b-surface) transition duration-200 focus:ring-3 focus:ring-(--b-text)/20">
                        <svg width="16" height="16" viewbox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M16 0H0V16H16V0Z" fill="none"></path>
                            <path d="M2.5 8H13.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                            <path d="M8 2.5V13.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>
