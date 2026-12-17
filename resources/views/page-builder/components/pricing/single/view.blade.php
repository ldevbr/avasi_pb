@php($plan = $data['plans'][0] ?? null)
<div class="pb-container max-w-4xl">
    @include('page-builder.partials.heading')
    @if ($plan)
        <div class="pb-card mt-12 grid overflow-hidden bg-(--b-surface) ring-1 ring-(--b-text)/10 md:grid-cols-[3fr_2fr]">
            <div class="p-8 md:p-10">
                <h3 class="pb-heading">{{ $plan['name'] }}</h3>
                @if (filled($plan['text']))
                    <p class="mt-2 leading-relaxed">{{ $plan['text'] }}</p>
                @endif
                @include('page-builder.partials.check-list', ['lines' => $pb->lines($plan['features']), 'class' => 'mt-8 grid gap-3 space-y-0 sm:grid-cols-2'])
            </div>
            <div class="flex flex-col items-center justify-center gap-2 bg-(--b-accent)/5 p-8 text-center md:p-10">
                @if (filled($plan['badge']))
                    <span class="rounded-full bg-(--b-accent)/10 px-3 py-1 text-xs font-semibold text-(--b-accent)">{{ $plan['badge'] }}</span>
                @endif
                <p class="mt-2 flex items-baseline gap-1">
                    <span class="pb-price text-(--b-heading)">{{ $plan['price'] }}</span>
                    @if (filled($plan['period']))
                        <span class="text-sm">{{ $plan['period'] }}</span>
                    @endif
                </p>
                <div class="mt-6 w-full">
                    @include('page-builder.partials.button', ['button' => $plan['button'], 'class' => 'pb-btn w-full'])
                </div>
            </div>
        </div>
    @endif
    @if ($elements['note'] && filled($data['note']))
        <p class="mt-8 text-center text-sm">{{ $data['note'] }}</p>
    @endif
</div>
