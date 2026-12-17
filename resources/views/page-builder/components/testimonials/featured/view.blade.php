@php($featured = $data['testimonials'][0] ?? null)
<div class="pb-container max-w-4xl text-center">
    @include('page-builder.partials.heading', ['class' => 'mb-10'])
    @if ($featured)
        <figure>
            <blockquote class="pb-quote text-(--b-heading)">“{{ $featured['quote'] }}”</blockquote>
            <div class="mt-8 flex justify-center">
                @include('page-builder.partials.person', ['person' => $featured, 'size' => 'size-14'])
            </div>
        </figure>
    @endif
</div>
