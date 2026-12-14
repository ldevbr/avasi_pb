  @if ($elements['stats'] && filled($data['stats']))
  <div class="overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap items-center -mx-4 -mb-8">
      @foreach ($data['stats'] as $item)
      <div class="w-full md:w-1/2 lg:w-1/4 px-4 mb-8 text-center">
        <h3 class="pb-stat mb-2 text-(--b-heading)">{{ $item['value'] }}</h3>
        <p class="text-(--b-text)">{{ $item['label'] }}</p>
      </div>
      @endforeach
      </div>
  </div>
</div>
  @endif
