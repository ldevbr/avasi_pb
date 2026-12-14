  @if ($elements['stats'] && filled($data['stats']))
  <div class="overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap -mx-4">
      @foreach ($data['stats'] as $item)
      <div class="w-full lg:w-1/3 p-4">
        <div class="bg-(--b-heading)/10 h-1 mb-10"></div>
        <h2 class="pb-stat text-(--b-heading) mb-3">{{ $item['value'] }}</h2>
        <p class="text-(--b-heading)">{{ $item['label'] }}</p>
      </div>
      @endforeach
      </div>
  </div>
</div>
  @endif
