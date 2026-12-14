<div class="relative overflow-x-clip">
    @if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
    <img src="{{ $backgroundUrl }}" alt="" class="absolute top-0 left-0 w-full h-full object-cover select-none" aria-hidden="true">
    <div class="absolute inset-0 bg-(--b-background)/60" aria-hidden="true"></div>
    @endif
    <div class="pb-container relative">
        <h2 class="pb-title mb-16 text-(--b-heading) text-center">{{ $data['title'] }}</h2>
        <div class="flex flex-wrap justify-center -m-4">
            @foreach ($data['logos'] as $item)
            <div class="w-auto p-4">
                <div class="pb-card flex justify-center items-center bg-(--b-heading) text-(--b-background)">
                    @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'h-10 w-32'])
                </div>
            </div>
            @endforeach
            </div>
    </div>
</div>
