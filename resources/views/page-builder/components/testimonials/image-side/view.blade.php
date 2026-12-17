<div class="pb-container grid items-center gap-12 md:grid-cols-2 md:gap-16">
    @if ($elements['image'])
        @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'pb-media aspect-[4/5] w-full'])
    @endif
    <div>
        @include('page-builder.partials.heading', ['align' => 'left'])
        <div class="mt-10 space-y-6">
            @foreach ($data['testimonials'] as $testimonial)
                <figure class="pb-card bg-(--b-surface) p-6">
                    <blockquote class="leading-relaxed">“{{ $testimonial['quote'] }}”</blockquote>
                    @include('page-builder.partials.person', ['person' => $testimonial, 'class' => 'mt-4', 'size' => 'size-10'])
                </figure>
            @endforeach
        </div>
        @if ($elements['button'])
            @include('page-builder.partials.actions', ['class' => 'mt-8'])
        @endif
    </div>
</div>
