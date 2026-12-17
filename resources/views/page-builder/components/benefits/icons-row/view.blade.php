<div class="pb-container">
    @include('page-builder.partials.heading')
    <div @class([
        'mt-14 grid gap-10 text-center',
        'sm:grid-cols-2' => $data['columns'] === '2',
        'sm:grid-cols-2 md:grid-cols-3' => $data['columns'] === '3',
        'sm:grid-cols-2 lg:grid-cols-4' => $data['columns'] === '4',
    ])>
        @foreach ($data['benefits'] as $benefit)
            <div class="flex flex-col items-center">
                @if ($elements['icons'] && filled($benefit['icon']))
                    <div class="mb-4 text-4xl text-(--b-accent)">{{ $benefit['icon'] }}</div>
                @endif
                <h3 class="pb-heading">{{ $benefit['title'] }}</h3>
                @if (filled($benefit['text']))
                    <p class="mt-2 max-w-xs leading-relaxed">{{ $benefit['text'] }}</p>
                @endif
            </div>
        @endforeach
    </div>
</div>
