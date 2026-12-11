<div class="overflow-x-clip">
    <div class="container mx-auto px-4">
        <h6 class="mb-8 text-center text-(--b-heading) text-xl">{{ $data['title'] }}</h6>
        <div class="flex flex-wrap -m-4">
            @foreach ($data['logos'] as $item)
            <div class="w-full md:w-1/3 lg:w-1/6 p-4">
                <div class="px-10 py-14 bg-(--b-surface) h-full">
                    @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'block mx-auto max-h-16', 'placeholderClass' => 'block mx-auto max-h-16 h-8 w-28'])
                </div>
            </div>
            @endforeach
            </div>
    </div>
</div>
