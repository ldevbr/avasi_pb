<div class="px-8 md:px-24 relative overflow-hidden overflow-x-clip">
    @if ($elements['subtitle'] && filled($data['subtitle']))
    <p class="pb-lead text-center mb-16">{{ $data['subtitle'] }}</p>
    @endif
    <div class="absolute left-1/2 transform -translate-x-1/2">
        <div class="flex items-center justify-center gap-4">
            @foreach ($data['logos'] as $item)
            <div class="pb-card bg-(--b-surface) px-10 py-6 flex items-center justify-center shrink-0">
                @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'h-12 w-32'])
            </div>
            @endforeach
            </div>
    </div>
</div>
