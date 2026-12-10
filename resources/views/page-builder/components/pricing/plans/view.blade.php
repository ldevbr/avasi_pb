@php($count = count($data['plans']))
<div class="mx-auto max-w-6xl px-5 md:px-8">
    <div class="mx-auto max-w-2xl text-center">
        <h2 class="font-heading text-3xl font-bold tracking-tight text-(--b-heading) md:text-4xl">{{ $data['title'] }}</h2>
        @if ($elements['subtitle'] && filled($data['subtitle']))
            <p class="mt-4 text-lg leading-relaxed">{{ $data['subtitle'] }}</p>
        @endif
    </div>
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
                <h3 class="font-heading text-lg font-semibold text-(--b-heading)">{{ $plan['name'] }}</h3>
                <p class="mt-4 flex items-baseline gap-1">
                    <span class="font-heading text-4xl font-bold text-(--b-heading)">{{ $plan['price'] }}</span>
                    @if (filled($plan['period']))
                        <span class="text-sm">{{ $plan['period'] }}</span>
                    @endif
                </p>
                <ul class="mt-6 flex-1 space-y-3">
                    @foreach ($pb->lines($plan['features']) as $feature)
                        <li class="flex gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="mt-0.5 size-5 shrink-0 text-(--b-accent)" aria-hidden="true"><path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 0 1 .143 1.052l-8 10.5a.75.75 0 0 1-1.127.075l-4.5-4.5a.75.75 0 0 1 1.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 0 1 1.05-.143Z" clip-rule="evenodd" /></svg>
                            <span>{{ $feature }}</span>
                        </li>
                    @endforeach
                </ul>
                <div class="mt-8">
                    @include('page-builder.partials.button', ['button' => $plan['button'], 'class' => 'pb-btn w-full'])
                </div>
            </div>
        @endforeach
    </div>
</div>
