<div class="pb-container">
    @include('page-builder.partials.heading')
    <div @class([
        'mt-12 grid gap-6',
        'md:grid-cols-2' => $data['columns'] === '2',
        'md:grid-cols-3' => $data['columns'] === '3',
        'md:grid-cols-2 lg:grid-cols-4' => $data['columns'] === '4',
    ])>
        @foreach ($data['benefits'] as $benefit)
            <div class="pb-card bg-(--b-surface) p-6">
                @if ($elements['icons'] && filled($benefit['icon']))
                    <div class="mb-4 flex size-11 items-center justify-center rounded-full bg-(--b-accent)/10 text-xl text-(--b-accent)">{{ $benefit['icon'] }}</div>
                @endif
                <h3 class="pb-heading">{{ $benefit['title'] }}</h3>
                @if (filled($benefit['text']))
                    <p class="mt-2 leading-relaxed">{{ $benefit['text'] }}</p>
                @endif
            </div>
        @endforeach
    </div>
    @if ($elements['button'])
        @include('page-builder.partials.actions', ['align' => 'center', 'class' => 'mt-10'])
    @endif
</div>
