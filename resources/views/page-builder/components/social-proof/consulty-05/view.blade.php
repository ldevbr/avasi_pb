<div class="px-8 md:px-24 relative overflow-hidden overflow-x-clip">
    @if ($elements['subtitle'] && filled($data['subtitle']))
    <p class="tracking-tight text-center text-2xl font-medium mb-16">{{ $data['subtitle'] }}</p>
    @endif
    <div class="absolute left-1/2 transform -translate-x-1/2">
        <div class="flex items-center justify-center gap-4">
            @foreach ($data['logos'] as $item)
            <div class="bg-(--b-surface) rounded-lg px-10 py-6 flex items-center justify-center shrink-0">
                @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'h-12', 'placeholderClass' => 'h-12 h-8 w-28'])
            </div>
            @endforeach
            </div>
    </div>
</div>
