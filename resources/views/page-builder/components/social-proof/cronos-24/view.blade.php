<div class="overflow-x-clip">
    <div class="container mx-auto px-4">
        <div class="max-w-sm md:max-w-6xl mx-auto lg:px-24 relative">
            <h6 class="mb-16 text-center text-(--b-heading) text-xl">{{ $data['title'] }}</h6>
            <div class="flex flex-wrap -m-4">
                @foreach ($data['logos'] as $item)
                <div class="w-full md:w-1/3 lg:w-1/6 p-4 mb-12 lg:mb-0">
                    @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'block mx-auto max-h-16', 'placeholderClass' => 'block mx-auto max-h-16 h-8 w-28'])
                </div>
                @endforeach
                </div>
        </div>
    </div>
</div>
