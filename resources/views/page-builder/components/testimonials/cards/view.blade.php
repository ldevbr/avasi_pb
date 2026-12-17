<div class="pb-container">
    @include('page-builder.partials.heading')
    <div class="mt-12 grid gap-6 md:grid-cols-3">
        @foreach ($data['testimonials'] as $testimonial)
            <figure class="pb-card flex flex-col bg-(--b-surface) p-6">
                <blockquote class="flex-1 leading-relaxed">“{{ $testimonial['quote'] }}”</blockquote>
                @include('page-builder.partials.person', ['person' => $testimonial, 'class' => 'mt-6'])
            </figure>
        @endforeach
    </div>
    @if ($elements['button'])
        @include('page-builder.partials.actions', ['align' => 'center', 'class' => 'mt-10'])
    @endif
</div>
