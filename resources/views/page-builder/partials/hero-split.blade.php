<div class="pb-container grid items-center gap-10 md:grid-cols-2 md:gap-14">
    <div>
        @if ($elements['badge'] && filled($data['badge']))
            <span class="mb-5 inline-block rounded-full bg-(--b-accent)/10 px-3 py-1 text-sm font-semibold text-(--b-accent)">{{ $data['badge'] }}</span>
        @endif
        <h1 class="pb-display">{{ $data['title'] }}</h1>
        @if ($elements['subtitle'] && filled($data['subtitle']))
            <p class="pb-lead mt-5">{{ $data['subtitle'] }}</p>
        @endif
        <div class="mt-8 flex flex-wrap gap-3">
            @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn'])
            @if ($elements['secondary_button'])
                @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary'])
            @endif
        </div>
    </div>
    @if ($elements['image'])
        <div @class(['md:order-first' => $imageFirst])>
            @include('page-builder.partials.image', [
                'image' => $data['image'],
                'role' => 'photo',
                'frame' => 'pb-media aspect-[4/3] w-full',
            ])
        </div>
    @endif
</div>
