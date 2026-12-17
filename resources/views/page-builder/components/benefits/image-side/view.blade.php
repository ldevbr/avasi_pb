<div class="pb-container grid items-center gap-12 md:grid-cols-2 md:gap-16">
    @if ($elements['image'])
        @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'pb-media aspect-[4/5] w-full'])
    @endif
    <div>
        @include('page-builder.partials.heading', ['align' => 'left'])
        <div class="mt-10 space-y-7">
            @foreach ($data['benefits'] as $benefit)
                <div class="flex gap-4">
                    @if ($elements['icons'] && filled($benefit['icon']))
                    <div class="flex size-11 shrink-0 items-center justify-center rounded-full bg-(--b-accent)/10 text-xl text-(--b-accent)">{{ $benefit['icon'] }}</div>
                @endif
                    <div>
                        <h3 class="pb-heading">{{ $benefit['title'] }}</h3>
                        @if (filled($benefit['text']))
                            <p class="mt-1.5 leading-relaxed">{{ $benefit['text'] }}</p>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
        @if ($elements['button'])
            @include('page-builder.partials.actions', ['class' => 'mt-10'])
        @endif
    </div>
</div>
