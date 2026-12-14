  @if ($elements['items'] && filled($data['items']))
  <div class="overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap -mx-3">
      @foreach ($data['items'] as $item)
      <div class="w-full md:w-1/2 px-3 mb-6">
        <div class="pb-card pt-12 pb-20 px-8 md:px-12 lg:px-16 bg-(--b-background)">
          <h3 class="mb-8 text-(--b-heading)">{{ $item['text'] }}</h3>
          <div class=""></div>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
  @endif
