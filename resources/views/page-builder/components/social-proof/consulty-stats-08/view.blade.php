<div class="overflow-x-clip">
    <div class="container mx-auto px-4">
        @if ($elements['badge'] && filled($data['badge']))
        <p class="tracking-tight text-center text-2xl font-medium mb-16">{{ $data['badge'] }}</p>
        @endif
        <div class="flex flex-wrap -m-4">
            <div class="w-full sm:w-1/2 lg:w-1/4 p-4">
                <h2 class="font-heading tracking-tight text-7xl font-medium text-center mb-3 text-(--b-heading)">{{ $data['title'] }}</h2>
                @if ($elements['subtitle'] && filled($data['subtitle']))
                <p class="tracking-tight text-center">{{ $data['subtitle'] }}</p>
                @endif
            </div>
            <div class="w-full sm:w-1/2 lg:w-1/4 p-4">
                @if ($elements['extra_text'] && filled($data['extra_text']))
                <h2 class="font-heading tracking-tight text-7xl font-medium text-center mb-3 text-(--b-heading)">{{ $data['extra_text'] }}</h2>
                @endif
                @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                <p class="tracking-tight text-center">{{ $data['extra_text_2'] }}</p>
                @endif
            </div>
            <div class="w-full sm:w-1/2 lg:w-1/4 p-4">
                @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
                <h2 class="font-heading tracking-tight text-7xl font-medium text-center mb-3 text-(--b-heading)">{{ $data['extra_text_3'] }}</h2>
                @endif
                @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
                <p class="tracking-tight text-center">{{ $data['extra_text_4'] }}</p>
                @endif
            </div>
            <div class="w-full sm:w-1/2 lg:w-1/4 p-4">
                @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
                <h2 class="font-heading tracking-tight text-7xl font-medium text-center mb-3 text-(--b-heading)">{{ $data['extra_text_5'] }}</h2>
                @endif
                @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
                <p class="tracking-tight text-center">{{ $data['extra_text_6'] }}</p>
                @endif
            </div>
        </div>
    </div>
</div>
