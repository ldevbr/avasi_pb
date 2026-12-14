<div class="relative overflow-x-clip">
    <div class="absolute left-1/2 top-1/2 transform -translate-x-1/2 -translate-y-1/2 w-full">
        <div class="flex justify-center gap-6">
            @foreach ($data['logos'] as $item)
            <div class="shrink-0 p-4">
                @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'h-10 mx-auto opacity-30 w-32'])
            </div>
            @endforeach
            </div>
    </div>
</div>
