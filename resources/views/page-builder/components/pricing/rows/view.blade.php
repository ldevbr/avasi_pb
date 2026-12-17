<div class="pb-container max-w-4xl">
    @include('page-builder.partials.heading')
    <div class="mt-12 space-y-4">
        @foreach ($data['plans'] as $plan)
            <div @class(['pb-card grid gap-6 bg-(--b-surface) p-6 md:grid-cols-[2fr_1fr_auto] md:items-center md:p-8', 'ring-2 ring-(--b-accent)' => filled($plan['badge'])])>
                <div>
                    <div class="flex flex-wrap items-center gap-3">
                        <h3 class="pb-heading">{{ $plan['name'] }}</h3>
                        @if (filled($plan['badge']))
                            <span class="rounded-full bg-(--b-accent)/10 px-3 py-1 text-xs font-semibold text-(--b-accent)">{{ $plan['badge'] }}</span>
                        @endif
                    </div>
                    @if (filled($plan['text']))
                        <p class="mt-2 text-sm leading-relaxed">{{ $plan['text'] }}</p>
                    @endif
                    @if (filled($plan['features']))
                        <p class="mt-3 text-sm">{{ implode(' · ', $pb->lines($plan['features'])) }}</p>
                    @endif
                </div>
                <p class="flex items-baseline gap-1">
                    <span class="pb-price text-(--b-heading)">{{ $plan['price'] }}</span>
                    @if (filled($plan['period']))
                        <span class="text-sm">{{ $plan['period'] }}</span>
                    @endif
                </p>
                @include('page-builder.partials.button', ['button' => $plan['button'], 'class' => 'pb-btn'])
            </div>
        @endforeach
    </div>
    @if ($elements['note'] && filled($data['note']))
        <p class="mt-8 text-center text-sm">{{ $data['note'] }}</p>
    @endif
</div>
