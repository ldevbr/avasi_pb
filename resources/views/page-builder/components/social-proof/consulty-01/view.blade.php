<div class="relative overflow-hidden overflow-x-clip">
    <div class="container mx-auto px-4">
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="tracking-tight text-center text-lg font-medium mb-16">{{ $data['subtitle'] }}</p>
        @endif
        <div class="absolute left-1/2 transform -translate-x-1/2">
            <div class="flex items-center justify-center gap-20">
                @foreach ($data['logos'] as $item)
                @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'shrink-0 h-10', 'placeholderClass' => 'shrink-0 h-10 h-8 w-28'])
                @endforeach
                </div>
        </div>
    </div>
</div>
