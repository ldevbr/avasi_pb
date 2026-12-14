  @if ($elements['stats'] && filled($data['stats']))
  <div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="pb-container flex flex-wrap -m-3">
      @foreach ($data['stats'] as $item)
      <div class="w-full md:w-1/3 p-3">
        <div class="pb-card py-8 px-12 h-full text-center bg-(--b-background)">
          <h2 class="pb-stat mb-3 text-(--b-accent) text-center">{{ $item['value'] }}</h2>
          <p class="text-(--b-text)">{{ $item['label'] }}</p>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
  @endif
