<div class="pb-container">
    <div class="mx-auto max-w-2xl text-center">
        <h2 class="pb-title">{{ $data['title'] }}</h2>
        @if ($elements['subtitle'] && filled($data['subtitle']))
            <p class="mt-4 text-lg leading-relaxed">{{ $data['subtitle'] }}</p>
        @endif
    </div>
    <div @class([
        'mt-12 grid gap-6',
        'md:grid-cols-2' => $data['columns'] === '2',
        'md:grid-cols-3' => $data['columns'] === '3',
        'md:grid-cols-2 lg:grid-cols-4' => $data['columns'] === '4',
    ])>
        @foreach ($data['items'] as $item)
            <div class="pb-card bg-(--b-surface) p-6">
                @if ($elements['icons'] && filled($item['icon']))
                    <div class="mb-4 flex size-11 items-center justify-center rounded-full bg-(--b-accent)/10 text-xl text-(--b-accent)">{{ $item['icon'] }}</div>
                @endif
                <h3 class="pb-heading">{{ $item['title'] }}</h3>
                @if (filled($item['text']))
                    <p class="mt-2 leading-relaxed">{{ $item['text'] }}</p>
                @endif
            </div>
        @endforeach
    </div>
</div>
