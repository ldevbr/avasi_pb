<div class="pb-container grid gap-12 md:grid-cols-[2fr_3fr] md:gap-16">
    <div>
        @include('page-builder.partials.heading', ['align' => 'left'])
        @if ($elements['button'])
            @include('page-builder.partials.actions', ['class' => 'mt-8'])
        @endif
    </div>
    <div class="divide-y divide-(--b-text)/10">
        @foreach ($data['benefits'] as $benefit)
            <div class="flex gap-5 py-6 first:pt-0 last:pb-0">
                @if ($elements['icons'] && filled($benefit['icon']))
                    <div class="flex size-11 shrink-0 items-center justify-center rounded-full bg-(--b-accent)/10 text-xl text-(--b-accent)">{{ $benefit['icon'] }}</div>
                @endif
                <div>
                    <h3 class="pb-heading">{{ $benefit['title'] }}</h3>
                    @if (filled($benefit['text']))
                        <p class="mt-2 leading-relaxed">{{ $benefit['text'] }}</p>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
</div>
