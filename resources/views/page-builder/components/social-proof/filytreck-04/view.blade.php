<div class="overflow-x-clip">
    <div class="pb-container">
        <h2 class="pb-title mb-16 text-(--b-heading) text-center">{{ $data['title'] }}</h2>
        <div class="pb-container">
            <div class="flex flex-wrap justify-center -m-8">
                @foreach ($data['logos'] as $item)
                <div class="w-auto p-8">
                    <div class="pb-card p-8 flex justify-center items-center bg-(--b-surface)">
                        @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'h-10 w-32'])
                    </div>
                </div>
                @endforeach
                </div>
        </div>
    </div>
</div>
