<div class="overflow-x-clip">
  <div class="py-24 relative">
    @if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
    <img src="{{ $backgroundUrl }}" alt="" class="absolute inset-0 size-full object-cover" aria-hidden="true">
    <div class="absolute inset-0 bg-(--b-background)/70" aria-hidden="true"></div>
    @endif
    <div class="container px-4 mx-auto relative">
      <div class="max-w-2xl mx-auto text-center">
        <h2 class="text-4xl md:text-5xl font-heading mb-6 text-(--b-heading)">{{ $data['title'] }}</h2>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="max-w-md lg:max-w-xl leading-8 mx-auto mb-6">{{ $data['subtitle'] }}</p>
        @endif@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary inline-block w-full md:w-auto py-3 px-8 text-center font-bold'])
      </div>
    </div>
  </div>
  @if ($elements['items'] && filled($data['items']))
  <div class="pt-16 pb-24 bg-(--b-heading) text-(--b-background)">
    <div class="container px-4 mx-auto">
      <div class="flex flex-wrap -mx-4">
        @foreach ($data['items'] as $item)
        <div class="w-full md:w-1/3 px-4 mb-12 md:mb-0">
          <div class="max-w-xs md:px-10 mx-auto text-center">@include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'block mx-auto mb-6 w-full', 'placeholderClass' => 'block mx-auto mb-6 w-full aspect-[4/3]'])
            <h5 class="text-lg font-heading mb-2 text-(--b-background)">{{ $item['title'] }}</h5>
            <p class="leading-8 text-(--b-background)">{{ $item['text'] }}</p>
          </div>
        </div>
        @endforeach
        </div>
    </div>
  </div>
  @endif
</div>
