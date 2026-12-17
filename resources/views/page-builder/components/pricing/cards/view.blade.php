@php($count = count($data['plans']))
<div class="pb-container">
    @include('page-builder.partials.heading')
    <div @class([
        'mt-12 grid items-stretch gap-6',
        'mx-auto max-w-md' => $count === 1,
        'mx-auto max-w-4xl md:grid-cols-2' => $count === 2,
        'md:grid-cols-3' => $count === 3,
        'md:grid-cols-2 lg:grid-cols-4' => $count >= 4,
    ])>
        @foreach ($data['plans'] as $plan)
            <div @class([
                'pb-card relative flex flex-col bg-(--b-surface) p-7',
                'ring-2 ring-(--b-accent)' => filled($plan['badge']),
            ])>
                @if (filled($plan['badge']))
                    <span class="absolute -top-3 left-7 rounded-full bg-(--b-accent) px-3 py-1 text-xs font-semibold text-on-primary">{{ $plan['badge'] }}</span>
                @endif
                <h3 class="pb-heading">{{ $plan['name'] }}</h3>
                @if (filled($plan['text']))
                    <p class="mt-2 text-sm leading-relaxed">{{ $plan['text'] }}</p>
                @endif
                <p class="mt-4 flex items-baseline gap-1">
                    <span class="pb-price text-(--b-heading)">{{ $plan['price'] }}</span>
                    @if (filled($plan['period']))
                        <span class="text-sm">{{ $plan['period'] }}</span>
                    @endif
                </p>
                @include('page-builder.partials.check-list', ['lines' => $pb->lines($plan['features']), 'class' => 'mt-6 flex-1'])
                <div class="mt-8">
                    @include('page-builder.partials.button', ['button' => $plan['button'], 'class' => 'pb-btn w-full'])
                </div>
            </div>
        @endforeach
    </div>
    @if ($elements['note'] && filled($data['note']))
        <p class="mt-8 text-center text-sm">{{ $data['note'] }}</p>
    @endif
</div>
