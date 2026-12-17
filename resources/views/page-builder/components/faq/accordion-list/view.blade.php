<div class="pb-container max-w-3xl">
    @include('page-builder.partials.heading')
    @include('page-builder.partials.accordion', ['class' => 'mt-10 space-y-3'])
    @if ($elements['button'])
        @include('page-builder.partials.actions', ['align' => 'center', 'class' => 'mt-10'])
    @endif
</div>
