<div class="px-8 md:px-24 overflow-x-clip">
    <div class="flex flex-wrap -m-4">
        <div class="w-full lg:w-1/2 p-4">
            <h1 class="font-heading tracking-tight text-4xl font-medium max-w-2xl text-(--b-heading)">{{ $data['title'] }}</h1>
        </div>
        <div class="w-full lg:w-1/2 p-4">
            @if ($elements['stats'] && filled($data['stats']))
            <div class="flex flex-wrap -m-4 mb-4">
                @foreach ($data['stats'] as $item)
                <div class="w-full sm:w-1/2 p-4">
                    <div class="bg-(--b-surface) rounded-2xl py-8">
                        <h2 class="font-heading tracking-tight text-6xl font-medium text-center mb-1 text-(--b-heading)">{{ $item['value'] }}</h2>
                        <p class="tracking-tight text-(--b-text) text-center">{{ $item['label'] }}</p>
                    </div>
                </div>
                @endforeach
                </div>
            @endif
            <div class="bg-(--b-surface) rounded-2xl py-8">
                @if ($elements['subtitle'] && filled($data['subtitle']))
                <h2 class="font-heading tracking-tight text-6xl font-medium text-center mb-1 text-(--b-heading)">{{ $data['subtitle'] }}</h2>
                @endif
                @if ($elements['extra_text'] && filled($data['extra_text']))
                <p class="tracking-tight text-(--b-text) text-center">{{ $data['extra_text'] }}</p>
                @endif
            </div>
        </div>
    </div>
</div>
