<div class="pb-container">
    @include('page-builder.partials.heading')
    <div class="mt-16 space-y-16 md:space-y-24">
        @foreach ($data['benefits'] as $benefit)
            <div class="grid items-center gap-8 md:grid-cols-2 md:gap-16">
                <div @class(['md:order-last' => $loop->odd])>
                    @include('page-builder.partials.image', ['image' => $benefit['image'], 'role' => 'photo', 'frame' => 'pb-media aspect-[4/3] w-full'])
                </div>
                <div>
                    <span class="pb-eyebrow text-(--b-accent)">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                    <h3 class="pb-title mt-2">{{ $benefit['title'] }}</h3>
                    @if (filled($benefit['text']))
                        <p class="mt-4 text-lg leading-relaxed">{{ $benefit['text'] }}</p>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
</div>
