<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <h2 class="pb-title mb-28 text-center text-(--b-heading)">{{ $data['title'] }}</h2>
    @if ($elements['stats'] && filled($data['stats']))
    <div class="flex flex-wrap -m-6 xl:-m-16">
      @foreach ($data['stats'] as $item)
      <div class="w-full md:w-1/3 p-6 xl:p-16">
        <div class="mb-6 h-1.5 w-12 rounded-full"></div>
        <h2 class="pb-stat mb-3 text-(--b-heading)">{{ $item['value'] }}</h2>
        <p class="text-(--b-text)">{{ $item['label'] }}</p>
      </div>
      @endforeach
      </div>
    @endif
  </div>
</div>
