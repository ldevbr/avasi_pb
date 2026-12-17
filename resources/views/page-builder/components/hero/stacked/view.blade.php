<div class="pb-container">
    @include('page-builder.partials.heading', ['tag' => 'h1', 'width' => 'max-w-3xl'])
    @include('page-builder.partials.actions', ['align' => 'center', 'class' => 'mt-9'])
    @if ($elements['note'] && filled($data['note']))
        <p class="mt-4 text-center text-sm">{{ $data['note'] }}</p>
    @endif
    @if ($elements['image'])
        <div class="mt-14">
            @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'pb-media aspect-[16/9] w-full shadow-xl'])
        </div>
    @endif
    @if ($elements['logos'])
        @include('page-builder.partials.logos', ['logos' => $data['logos'], 'class' => 'mt-12 flex flex-wrap items-center justify-center gap-x-10 gap-y-6 opacity-80'])
    @endif
</div>
