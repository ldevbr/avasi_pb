<div class="pb-container grid items-center gap-10 md:grid-cols-2 md:gap-14">
    <div>
        @include('page-builder.partials.heading', ['tag' => 'h1', 'align' => 'left'])
        @if ($elements['items'])
            @include('page-builder.partials.check-list', ['lines' => array_column($data['items'], 'text'), 'class' => 'mt-6'])
        @endif
        @include('page-builder.partials.actions', ['class' => 'mt-8'])
        @if ($elements['note'] && filled($data['note']))
            <p class="mt-4 text-sm">{{ $data['note'] }}</p>
        @endif
    </div>
    @if ($elements['image'])
        <div class="md:order-first">
            @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'pb-media aspect-[4/3] w-full'])
        </div>
    @endif
</div>
