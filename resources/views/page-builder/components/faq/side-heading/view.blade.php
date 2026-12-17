<div class="pb-container grid gap-10 md:grid-cols-[2fr_3fr] md:gap-16">
    <div>
        @include('page-builder.partials.heading', ['align' => 'left'])
        @if ($elements['button'])
            @include('page-builder.partials.actions', ['class' => 'mt-8'])
        @endif
    </div>
    @include('page-builder.partials.accordion', ['class' => 'divide-y divide-(--b-text)/10 border-y border-(--b-text)/10', 'itemClass' => 'py-5'])
</div>
