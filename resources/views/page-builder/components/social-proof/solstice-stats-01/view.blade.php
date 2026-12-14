  @if ($elements['stats'] && filled($data['stats']))
  <div class="overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap -mx-4">
      @foreach ($data['stats'] as $item)
      <div class="w-full lg:w-1/3 p-4">
        <div class="bg-(--b-accent) h-1 mb-10"></div>
        <h2 class="pb-stat mb-3 text-(--b-heading)">{{ $item['value'] }}</h2>
        <p class="text-(--b-text)">{{ $item['label'] }}</p>
      </div>
      @endforeach
      </div>
  </div>
</div>
  @endif
