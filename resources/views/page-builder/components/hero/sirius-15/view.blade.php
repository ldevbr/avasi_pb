<div class="overflow-x-clip">
    <div class="container mx-auto px-4">
        <h4 class="text-(--b-accent) text-xl font-semibold mb-6">{{ $data['title'] }}</h4>
        <div class="flex flex-wrap gap-2">
            @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'p-4 rounded-2xl text-sm font-semibold'])
            @if ($elements['secondary_button'])
            @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'p-4 rounded-2xl text-sm font-semibold'])
            @endif
            @if ($elements['link'])
            @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'p-4 rounded-2xl text-sm font-semibold'])
            @endif
            @if ($elements['link_2'])
            @include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'p-4 rounded-2xl text-sm font-semibold'])
            @endif
            @if ($elements['link_3'])
            @include('page-builder.partials.button', ['button' => $data['link_3'], 'class' => 'p-4 rounded-2xl text-sm font-semibold'])
            @endif
        </div>
    </div>
</div>
