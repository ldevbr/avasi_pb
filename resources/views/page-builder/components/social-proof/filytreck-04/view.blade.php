<div class="overflow-x-clip">
    <div class="container mx-auto px-4">
        <h2 class="mb-16 font-heading text-4xl font-medium text-(--b-heading) text-center">{{ $data['title'] }}</h2>
        <div class="max-w-5xl mx-auto">
            <div class="flex flex-wrap justify-center -m-8">
                @foreach ($data['logos'] as $item)
                <div class="w-auto p-8">
                    <div class="p-8 flex justify-center items-center bg-(--b-surface) rounded-2xl">
                        @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => '', 'placeholderClass' => 'h-8 w-28'])
                    </div>
                </div>
                @endforeach
                </div>
        </div>
    </div>
</div>
