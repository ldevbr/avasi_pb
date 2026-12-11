<div class="overflow-x-clip">
    <div class="container mx-auto px-4">
        <h6 class="mb-8 text-center text-(--b-heading) text-xl">{{ $data['title'] }}</h6>
        <div class="flex flex-wrap -m-4">
            @foreach ($data['logos'] as $item)
            <div class="w-full md:w-1/2 lg:w-1/4 p-4">
                <div class="py-12 bg-(--b-surface)">
                    @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'block mx-auto max-h-16', 'placeholderClass' => 'block mx-auto max-h-16 h-8 w-28'])
                </div>
            </div>
            @endforeach
            </div>
    </div>
</div>
