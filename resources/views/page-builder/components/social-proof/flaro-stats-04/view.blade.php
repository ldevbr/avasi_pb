<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap -m-8">
      <div class="w-full md:w-1/2 lg:w-1/4 p-8">
        <h2 class="pb-title text-(--b-heading)">{{ $data['title'] }}</h2>
      </div>
      @if ($elements['stats'] && filled($data['stats']))
      @foreach ($data['stats'] as $item)
      <div class="w-full md:w-1/2 lg:w-1/4 p-8">
        <div class="md:w-56">
          <h2 class="pb-stat mb-3 text-(--b-heading)">{{ $item['value'] }}</h2>
          <p class="text-(--b-text)">{{ $item['label'] }}</p>
        </div>
      </div>
      @endforeach
      @endif
      </div>
  </div>
</div>
