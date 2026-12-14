<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <h2 class="pb-title mb-10 text-(--b-heading)">{{ $data['title'] }}</h2>
    @if ($elements['stats'] && filled($data['stats']))
    <div class="flex flex-wrap -m-12">
      @foreach ($data['stats'] as $item)
      <div class="w-full md:w-1/2 lg:w-1/4 p-12">
        <div class="inline-block">
          <h3 class="pb-stat mb-3 inline-block text-(--b-accent)">{{ $item['value'] }}</h3>
          <p>{{ $item['label'] }}</p>
        </div>
      </div>
      @endforeach
      </div>
    @endif
  </div>
</div>
