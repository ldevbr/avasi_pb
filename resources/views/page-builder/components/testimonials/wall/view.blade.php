<div class="pb-container">
    @include('page-builder.partials.heading')
    <div class="mt-12 columns-1 gap-5 sm:columns-2 lg:columns-3">
        @foreach ($data['testimonials'] as $testimonial)
            <figure class="pb-card mb-5 break-inside-avoid bg-(--b-surface) p-5 ring-1 ring-(--b-text)/5">
                @include('page-builder.partials.person', ['person' => $testimonial, 'size' => 'size-9'])
                <blockquote class="mt-4 text-sm leading-relaxed">{{ $testimonial['quote'] }}</blockquote>
            </figure>
        @endforeach
    </div>
</div>
