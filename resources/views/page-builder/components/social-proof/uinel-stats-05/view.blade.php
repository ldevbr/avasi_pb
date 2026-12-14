  @if ($elements['stats'] && filled($data['stats']))
  <div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap -mx-4 xl:-mx-7">
      @foreach ($data['stats'] as $item)
      <div class="w-full md:w-1/2 xl:w-1/4 px-4 xl:px-7 mb-8 xl:mb-0">
        <div class="pb-card pt-10 pb-14 px-8 bg-(--b-background)">
          <span class="pb-stat">{{ $item['value'] }}</span>
          <h3 class="text-sm mt-4 text-(--b-text)">{{ $item['label'] }}</h3>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
  @endif
