<div class="overflow-x-clip">
    <div class="container mx-auto px-4">
        <div class="p-8 border border-(--b-text)/20 rounded-2xl">
            @if ($elements['badge'] && filled($data['badge']))
            <h6 class="mb-8 text-(--b-accent) font-semibold">{{ $data['badge'] }}</h6>
            @endif
            <div class="chart"></div>
            <div class="text-center -mt-12">
                @if ($elements['items'] && filled($data['items']))
                @foreach ($data['items'] as $item)
                <p class="text-(--b-text) text-xs font-medium mb-4">{{ $item['text'] }}</p>
                @endforeach
                @endif
                <h3 class="text-(--b-accent) text-2xl font-semibold mb-4">{{ $data['title'] }}</h3>
                <div class="flex items-center justify-center">
                    <span class="mr-1">
                        <svg width="8" height="6" viewbox="0 0 8 6" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M4.27468 0.13621C4.24245 0.0938648 4.2009 0.0595418 4.15325 0.0359153C4.10561 0.0122887 4.05316 -3.33786e-06 4 -3.33786e-06C3.94683 -3.33786e-06 3.89439 0.0122887 3.84674 0.0359153C3.7991 0.0595418 3.75755 0.0938648 3.72532 0.13621L0.0585337 5.47724C0.0241719 5.52736 0.00413077 5.58593 0.000572992 5.64662C-0.00298478 5.70731 0.0100759 5.76782 0.0383456 5.82162C0.0666154 5.87543 0.109021 5.92047 0.160985 5.95191C0.212949 5.98334 0.2725 5.99997 0.33321 6L7.66679 6C7.7275 5.99997 7.78705 5.98334 7.83902 5.95191C7.89098 5.92047 7.93338 5.87543 7.96165 5.82162C7.98992 5.76782 8.00299 5.70731 7.99943 5.64662C7.99587 5.58593 7.97583 5.52736 7.94147 5.47724L4.27468 0.13621Z" fill="currentColor"></path>
                        </svg>
                    </span>
                    @if ($elements['subtitle'] && filled($data['subtitle']))
                    <span class="text-(--b-accent) text-xs font-medium">{{ $data['subtitle'] }}</span>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
