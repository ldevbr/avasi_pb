@php($count = count($data['plans']))
<div class="pb-container">
    @include('page-builder.partials.heading')
    <div @class([
        'mt-12 grid gap-6',
        'mx-auto max-w-md' => $count === 1,
        'mx-auto max-w-4xl md:grid-cols-2' => $count === 2,
        'md:grid-cols-3' => $count === 3,
        'md:grid-cols-2 lg:grid-cols-4' => $count >= 4,
    ])>
        @foreach ($data['plans'] as $plan)
            <div @class(['flex flex-col rounded-[var(--pb-radius)] border p-7', 'border-(--b-accent)' => filled($plan['badge']), 'border-(--b-text)/15' => blank($plan['badge'])])>
                <p class="pb-eyebrow text-(--b-accent)">{{ $plan['badge'] }}&nbsp;</p>
                <h3 class="pb-heading mt-1">{{ $plan['name'] }}</h3>
                <p class="mt-4 flex items-baseline gap-1">
                    <span class="pb-price text-(--b-heading)">{{ $plan['price'] }}</span>
                    @if (filled($plan['period']))
                        <span class="text-sm">{{ $plan['period'] }}</span>
                    @endif
                </p>
                @if (filled($plan['text']))
                    <p class="mt-3 text-sm leading-relaxed">{{ $plan['text'] }}</p>
                @endif
                <ul class="mt-6 flex-1 space-y-2 border-t border-(--b-text)/10 pt-6 text-sm">
                    @foreach ($pb->lines($plan['features']) as $feature)
                        <li>{{ $feature }}</li>
                    @endforeach
                </ul>
                <div class="mt-8">
                    @include('page-builder.partials.button', ['button' => $plan['button'], 'class' => 'pb-btn-secondary w-full'])
                </div>
            </div>
        @endforeach
    </div>
    @if ($elements['note'] && filled($data['note']))
        <p class="mt-8 text-center text-sm">{{ $data['note'] }}</p>
    @endif
</div>
