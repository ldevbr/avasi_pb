  @if ($elements['stats'] && filled($data['stats']))
  <div class="overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap justify-center text-center -mx-4">
      @foreach ($data['stats'] as $item)
      <div class="w-full md:w-1/3 lg:w-1/4 px-4 mb-8 lg:mb-0">
        <h2 class="pb-stat mb-2 text-(--b-accent)">{{ $item['value'] }}</h2>
        <p class="text-(--b-text)">{{ $item['label'] }}</p>
      </div>
      @endforeach
      </div>
  </div>
</div>
  @endif
