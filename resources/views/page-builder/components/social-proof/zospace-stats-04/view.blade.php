  @if ($elements['stats'] && filled($data['stats']))
  <div class="overflow-x-clip">
  <div class="pb-container">
    <div>
      <div class="flex flex-wrap -mx-6 lg:-mx-14">
        @foreach ($data['stats'] as $item)
        <div class="w-full md:w-1/2 lg:w-1/4 px-6 lg:px-14 mb-16 lg:mb-0">
          <p class="pb-stat mb-10 text-(--b-heading)">{{ $item['value'] }}</p>
          <div class="py-px mb-12 bg-(--b-surface)"></div>
          <h3 class="mt-12 mb-8 text-(--b-heading)">{{ $item['label'] }}</h3>
          <p class="text-(--b-heading)">{{ $item['extra_text'] }}</p>
        </div>
        @endforeach
        </div>
    </div>
  </div>
</div>
  @endif
