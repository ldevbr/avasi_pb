<div class="overflow-x-clip">
    <div class="pb-container">
        <h2 class="pb-title mb-8 text-center text-(--b-heading)">{{ $data['title'] }}</h2>
        <div class="flex flex-wrap -m-4">
            @foreach ($data['logos'] as $item)
            <div class="w-full md:w-1/3 lg:w-1/6 p-4">
                <div class="px-10 py-14 bg-(--b-surface) h-full">
                    @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'block mx-auto max-h-16 h-10 w-32'])
                </div>
            </div>
            @endforeach
            </div>
    </div>
</div>
