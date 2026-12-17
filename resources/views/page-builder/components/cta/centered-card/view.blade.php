<div class="pb-container">
    <div class="pb-card mx-auto max-w-4xl bg-(--b-surface) px-6 py-14 md:px-14">
        @include('page-builder.partials.heading')
        @include('page-builder.partials.actions', ['align' => 'center', 'class' => 'mt-8'])
        @if ($elements['note'] && filled($data['note']))
            <p class="mt-4 text-center text-sm opacity-90">{{ $data['note'] }}</p>
        @endif
    </div>
</div>
