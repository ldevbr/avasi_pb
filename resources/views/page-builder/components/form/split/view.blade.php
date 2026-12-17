<div class="pb-container grid items-start gap-10 md:grid-cols-2 md:gap-16">
    @include('page-builder.partials.heading', ['align' => 'left', 'class' => 'md:pt-6'])
    <div class="pb-card bg-(--b-surface) p-6 shadow-sm ring-1 ring-(--b-text)/10 md:p-8">
        @include('page-builder.partials.lead-form', ['inline' => false])
    </div>
</div>
