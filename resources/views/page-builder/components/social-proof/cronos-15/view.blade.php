<div class="overflow-x-clip">
    <div class="pb-container">
        <div class="pb-container max-w-sm relative">
            <h2 class="pb-title mb-16 text-center text-(--b-heading)">{{ $data['title'] }}</h2>
            <div class="flex flex-wrap -m-4">
                @foreach ($data['logos'] as $item)
                <div class="w-full md:w-1/2 lg:w-1/4 p-4 mb-12 lg:mb-0">
                    @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'block mx-auto max-h-16 h-10 w-32'])
                </div>
                @endforeach
                </div>
        </div>
    </div>
</div>
