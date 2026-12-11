<div class="relative overflow-x-clip">
    @if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
    <img src="{{ $backgroundUrl }}" alt="" class="absolute top-0 left-0 w-full h-full object-cover select-none" aria-hidden="true">
    <div class="absolute inset-0 bg-(--b-background)/60" aria-hidden="true"></div>
    @endif
    <div class="relative container mx-auto px-4">
        <h2 class="mb-16 font-heading text-4xl font-medium text-(--b-heading) text-center">{{ $data['title'] }}</h2>
        <div class="flex flex-wrap justify-center -m-4">
            @foreach ($data['logos'] as $item)
            <div class="w-auto p-4">
                <div class="flex justify-center items-center bg-(--b-heading) rounded-3xl text-(--b-background)">
                    @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => '', 'placeholderClass' => 'h-8 w-28'])
                </div>
            </div>
            @endforeach
            </div>
    </div>
</div>
