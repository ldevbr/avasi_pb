<div class="relative overflow-hidden overflow-x-clip">
    <div class="pb-container">
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="pb-lead text-center mb-16">{{ $data['subtitle'] }}</p>
        @endif
        <div class="absolute left-1/2 transform -translate-x-1/2">
            <div class="flex items-center justify-center gap-20">
                @foreach ($data['logos'] as $item)
                @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'shrink-0 h-10 w-32'])
                @endforeach
                </div>
        </div>
    </div>
</div>
