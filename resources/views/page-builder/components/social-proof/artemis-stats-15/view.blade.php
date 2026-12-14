  @if ($elements['items'] && filled($data['items']))
  <div class="overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap -mx-4">
      @foreach ($data['items'] as $item)
      <div class="w-full lg:w-1/3 px-4 mb-8 lg:mb-0">
        <div class="pb-card p-6 bg-(--b-background)">
          <h3 class="text-(--b-heading)">{{ $item['text'] }}</h3>
          <div class=""></div>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
  @endif
