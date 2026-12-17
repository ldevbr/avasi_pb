<div class="pb-container max-w-3xl">
    @include('page-builder.partials.heading')
    <div class="mt-12 divide-y divide-(--b-text)/10">
        @foreach ($data['testimonials'] as $testimonial)
            <figure class="py-8 first:pt-0 last:pb-0">
                <blockquote class="text-lg leading-relaxed">“{{ $testimonial['quote'] }}”</blockquote>
                @include('page-builder.partials.person', ['person' => $testimonial, 'class' => 'mt-5'])
            </figure>
        @endforeach
    </div>
</div>
