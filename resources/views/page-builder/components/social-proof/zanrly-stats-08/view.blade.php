<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="px-8 md:px-16 overflow-hidden rounded-3xl relative">
      @if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
      <img src="{{ $backgroundUrl }}" alt="" class="absolute inset-0 size-full object-cover" aria-hidden="true">
      <div class="absolute inset-0 bg-(--b-background)/60" aria-hidden="true"></div>
      @endif
      <div class="pb-container relative">
        <div class="max-w-lg">
          <h2 class="pb-title mb-6 text-(--b-heading)">{{ $data['title'] }}</h2>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="pb-lead mb-10 text-(--b-heading)">{{ $data['subtitle'] }}</p>
          @endif
        </div>
        @if ($elements['stats'] && filled($data['stats']))
        <div class="md:max-w-xl">
          <div class="flex flex-wrap -m-5">
            @foreach ($data['stats'] as $item)
            <div class="w-full md:w-1/2 p-5">
              <h3 class="pb-stat mb-4 text-(--b-accent)">{{ $item['value'] }}</h3>
              <p class="text-sm text-(--b-heading)">{{ $item['label'] }}</p>
            </div>
            @endforeach
            </div>
        </div>
        @endif
      </div>
    </div>
  </div>
</div>
