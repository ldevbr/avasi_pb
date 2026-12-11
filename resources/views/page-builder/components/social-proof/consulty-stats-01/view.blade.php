<div class="relative overflow-hidden overflow-x-clip">
    <div class="relative z-50">
        <div class="container mx-auto px-4">
            <div class="flex flex-wrap -m-4">
                <div class="w-full lg:w-1/3 p-4">
                    <h2 class="font-heading tracking-tight text-7xl font-medium text-center mb-6 text-(--b-heading)">{{ $data['title'] }}</h2>
                    @if ($elements['items'] && filled($data['items']))
                    @foreach ($data['items'] as $item)
                    <p class="text-center tracking-tight text-(--b-heading) text-xl font-semibold mb-4">{{ $item['text'] }}</p>
                    @endforeach
                    @endif
                    </div>
                <div class="w-full lg:w-1/3 p-4">
                    @if ($elements['subtitle'] && filled($data['subtitle']))
                    <h2 class="font-heading tracking-tight text-7xl font-medium text-center mb-6 text-(--b-heading)">{{ $data['subtitle'] }}</h2>
                    @endif
                    @if ($elements['items_2'] && filled($data['items_2']))
                    @foreach ($data['items_2'] as $item)
                    <p class="text-center tracking-tight text-(--b-heading) text-xl font-semibold mb-4">{{ $item['text'] }}</p>
                    @endforeach
                    @endif
                    </div>
                <div class="w-full lg:w-1/3 p-4">
                    @if ($elements['extra_text'] && filled($data['extra_text']))
                    <h2 class="font-heading tracking-tight text-7xl font-medium text-center mb-6 text-(--b-heading)">{{ $data['extra_text'] }}</h2>
                    @endif
                    @if ($elements['items_3'] && filled($data['items_3']))
                    @foreach ($data['items_3'] as $item)
                    <p class="text-center tracking-tight text-(--b-heading) text-xl font-semibold mb-4">{{ $item['text'] }}</p>
                    @endforeach
                    @endif
                    </div>
            </div>
        </div>
    </div>
</div>
