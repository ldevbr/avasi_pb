<div class="overflow-x-clip">
    <div class="container mx-auto px-4">
        <div class="rounded-2xl p-8 border border-(--b-text)/20 relative">
            <span class="absolute top-0 right-0 mt-4 mr-4">
                <svg width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M13.5 11.5C14.3284 11.5 15 10.8284 15 10C15 9.17157 14.3284 8.5 13.5 8.5C12.6716 8.5 12 9.17157 12 10C12 10.8284 12.6716 11.5 13.5 11.5Z" fill="currentColor"></path>
                  <path d="M6.5 11.5C7.32843 11.5 8 10.8284 8 10C8 9.17157 7.32843 8.5 6.5 8.5C5.67157 8.5 5 9.17157 5 10C5 10.8284 5.67157 11.5 6.5 11.5Z" fill="currentColor"></path>
                </svg>
            </span>
            <div class="flex items-center mb-8">
                @if ($elements['badge'] && filled($data['badge']))
                <p class="text-(--b-accent) mr-2 font-semibold">{{ $data['badge'] }}</p>
                @endif
                @if ($elements['extra_text'] && filled($data['extra_text']))
                <span class="px-3 py-1 rounded-md bg-(--b-accent)/10 text-(--b-accent) text-xs font-bold uppercase">{{ $data['extra_text'] }}</span>
                @endif
            </div>
            <h1 class="text-(--b-accent) mb-8 text-4xl font-semibold">{{ $data['title'] }}</h1>
            <div class="chart"></div>
        </div>
    </div>
</div>
