@php($count = count($data['plans']))
<div class="pb-container">
    @include('page-builder.partials.heading')
    <div @class([
        'mt-14 grid items-center gap-6',
        'mx-auto max-w-md' => $count === 1,
        'mx-auto max-w-4xl md:grid-cols-2' => $count === 2,
        'md:grid-cols-3' => $count === 3,
        'md:grid-cols-2 lg:grid-cols-4' => $count >= 4,
    ])>
        @foreach ($data['plans'] as $plan)
            @php($highlighted = filled($plan['badge']))
            <div @class([
                'pb-card flex flex-col p-8',
                'bg-(--b-heading) text-(--b-background) shadow-2xl md:py-12' => $highlighted,
                'bg-(--b-surface)' => ! $highlighted,
            ])>
                <div class="flex items-center justify-between gap-3">
                    <h3 @class(['pb-heading', 'text-(--b-background)' => $highlighted])>{{ $plan['name'] }}</h3>
                    @if ($highlighted)
                        <span class="rounded-full bg-(--b-accent) px-3 py-1 text-xs font-semibold text-on-primary">{{ $plan['badge'] }}</span>
                    @endif
                </div>
                @if (filled($plan['text']))
                    <p class="mt-2 text-sm leading-relaxed opacity-80">{{ $plan['text'] }}</p>
                @endif
                <p class="mt-6 flex items-baseline gap-1">
                    <span @class(['pb-price', 'text-(--b-background)' => $highlighted, 'text-(--b-heading)' => ! $highlighted])>{{ $plan['price'] }}</span>
                    @if (filled($plan['period']))
                        <span class="text-sm opacity-80">{{ $plan['period'] }}</span>
                    @endif
                </p>
                @include('page-builder.partials.check-list', ['lines' => $pb->lines($plan['features']), 'class' => 'mt-6 flex-1'])
                <div class="mt-8">
                    @include('page-builder.partials.button', ['button' => $plan['button'], 'class' => $highlighted ? 'pb-btn w-full' : 'pb-btn-secondary w-full'])
                </div>
            </div>
        @endforeach
    </div>
    @if ($elements['note'] && filled($data['note']))
        <p class="mt-8 text-center text-sm">{{ $data['note'] }}</p>
    @endif
</div>
