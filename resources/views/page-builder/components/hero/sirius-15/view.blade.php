<div class="overflow-x-clip">
    <div class="pb-container">
        <h1 class="pb-display text-(--b-accent) mb-6">{{ $data['title'] }}</h1>
        <div class="flex flex-wrap gap-2">
            @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-link p-4 rounded-2xl'])
            @if ($elements['secondary_button'])
            @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-link p-4 rounded-2xl'])
            @endif
            @if ($elements['link'])
            @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'pb-link p-4 rounded-2xl'])
            @endif
            @if ($elements['link_2'])
            @include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'pb-link p-4 rounded-2xl'])
            @endif
            @if ($elements['link_3'])
            @include('page-builder.partials.button', ['button' => $data['link_3'], 'class' => 'pb-link p-4 rounded-2xl'])
            @endif
        </div>
    </div>
</div>
