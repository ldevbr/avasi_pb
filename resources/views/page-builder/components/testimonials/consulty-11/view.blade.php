<div class="px-8 md:px-40 bg-center bg-no-repeat bg-cover overflow-x-clip relative">
    @if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
    <img src="{{ $backgroundUrl }}" alt="" class="absolute inset-0 size-full object-cover" aria-hidden="true">
    <div class="absolute inset-0 bg-(--b-background)/60" aria-hidden="true"></div>
    @endif
    <div class="w-full lg:w-1/2 ml-auto relative">
        @if ($elements['image'])
        @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'h-8 mb-12', 'placeholderClass' => 'h-8 mb-12 w-full'])
        @endif
        <h1 class="font-heading tracking-tight text-(--b-heading) text-4xl max-w-lg mb-12">{{ $data['title'] }}</h1>
        @if ($elements['items'] && filled($data['items']))
        @foreach ($data['items'] as $item)
        <p class="text-(--b-heading) tracking-tight text-xl font-semibold mb-1">{{ $item['text'] }}</p>
        @endforeach
        @endif
        </div>
</div>
