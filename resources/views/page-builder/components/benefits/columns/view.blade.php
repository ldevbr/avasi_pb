<div class="mx-auto max-w-6xl px-5 md:px-8">
    <div class="mx-auto max-w-2xl text-center">
        <h2 class="font-heading text-3xl font-bold tracking-tight text-(--b-heading) md:text-4xl">{{ $data['title'] }}</h2>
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
                <h3 class="font-heading text-lg font-semibold text-(--b-heading)">{{ $item['title'] }}</h3>
                @if (filled($item['text']))
                    <p class="mt-2 leading-relaxed">{{ $item['text'] }}</p>
                @endif
            </div>
        @endforeach
    </div>
</div>
