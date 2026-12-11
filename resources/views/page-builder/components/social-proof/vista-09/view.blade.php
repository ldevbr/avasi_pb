<div class="overflow-x-clip">
    <div class="container mx-auto px-4">
        <div class="flex flex-wrap -m-4">
            @foreach ($data['logos'] as $item)
            <div class="w-full sm:w-1/2 md:w-1/3 lg:w-1/6 p-4">
                @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'h-10 mx-auto opacity-30', 'placeholderClass' => 'h-10 mx-auto opacity-30 h-8 w-28'])
            </div>
            @endforeach
            </div>
    </div>
</div>
