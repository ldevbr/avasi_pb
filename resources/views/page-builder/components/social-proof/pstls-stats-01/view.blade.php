  @if ($elements['items'] && filled($data['items']))
  <div class="overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap -mx-4">
      @foreach ($data['items'] as $item)
      <div class="w-full md:w-1/3 px-4 mb-8 md:mb-0">
        <div class="flex items-center justify-center p-12 lg:p-20 bg-(--b-background) shadow-lg">
          <div class="text-center">
            <p class="pb-heading text-(--b-text) mb-2">{{ $item['title'] }}</p>
            <h2 class="text-(--b-heading)">{{ $item['text'] }}</h2>
          </div>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
  @endif
