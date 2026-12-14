  @if ($elements['stats'] && filled($data['stats']))
  <div class="overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap items-start -mx-4">
      @foreach ($data['stats'] as $item)
      <div class="w-full sm:w-1/2 lg:w-1/4 px-4 mb-12 lg:mb-0">
        <div class="">
          <h4 class="pb-stat mb-4 text-(--b-heading)">{{ $item['value'] }}</h4>
          <span>{{ $item['label'] }}</span>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
  @endif
