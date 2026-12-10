<div class="mx-auto grid max-w-6xl items-center gap-10 px-5 md:grid-cols-2 md:gap-14 md:px-8">
    <div>
        @if ($elements['badge'] && filled($data['badge']))
            <span class="mb-5 inline-block rounded-full bg-(--b-accent)/10 px-3 py-1 text-sm font-semibold text-(--b-accent)">{{ $data['badge'] }}</span>
        @endif
        <h1 class="font-heading text-4xl leading-tight font-bold tracking-tight text-(--b-heading) md:text-5xl">{{ $data['title'] }}</h1>
        @if ($elements['subtitle'] && filled($data['subtitle']))
            <p class="mt-5 text-lg leading-relaxed">{{ $data['subtitle'] }}</p>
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
                'class' => 'pb-media aspect-[4/3] w-full object-cover',
                'placeholderClass' => 'pb-media aspect-[4/3] w-full',
            ])
        </div>
    @endif
</div>
