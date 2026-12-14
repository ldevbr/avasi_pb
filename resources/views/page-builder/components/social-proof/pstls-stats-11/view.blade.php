<div class="relative overflow-x-clip">@if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
<img src="{{ $backgroundUrl }}" alt="" class="absolute top-0 left-0 w-full h-full opacity-50 object-cover" aria-hidden="true">
<div class="absolute inset-0 bg-(--b-background)/60" aria-hidden="true"></div>
@endif
  @if ($elements['items'] && filled($data['items']))
  <div class="pb-container relative">
    <div class="flex flex-wrap -mx-4">
      @foreach ($data['items'] as $item)
      <div class="w-full md:w-1/2 lg:w-1/5 px-4 mb-12 lg:mb-0">
        <div class="text-center p-12 bg-(--b-background)">
          <p class="pb-heading text-(--b-heading) mb-2">{{ $item['title'] }}</p>
          <h2 class="text-(--b-heading)">{{ $item['text'] }}</h2>
        </div>
      </div>
      @endforeach
      </div>
  </div>
  @endif
</div>
