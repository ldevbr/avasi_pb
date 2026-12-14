<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <h2 class="pb-title mb-20 max-w-lg text-(--b-heading)">{{ $data['title'] }}</h2>
    @if ($elements['stats'] && filled($data['stats']))
    <div class="flex flex-wrap -m-10">
      @foreach ($data['stats'] as $item)
      <div class="w-full md:w-1/2 lg:w-1/4 p-10">
        <div class="inline-block">
          <h3 class="pb-stat mb-3 inline-block text-(--b-heading)">{{ $item['value'] }}</h3>
          <p class="text-(--b-text)">{{ $item['label'] }}</p>
        </div>
      </div>
      @endforeach
      </div>
    @endif
  </div>
</div>
