  @if ($elements['stats'] && filled($data['stats']))
  <div class="overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap items-center -mx-4 -mb-8">
      @foreach ($data['stats'] as $item)
      <div class="w-full md:w-1/2 lg:w-1/4 px-4 mb-8 text-center">
        <span class="flex items-center justify-center w-14 h-14 mb-8 mx-auto bg-(--b-heading)/10 rounded-full">
          <svg width="18" height="21" viewbox="0 0 18 21" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path fill-rule="evenodd" clip-rule="evenodd" d="M8.98444 19.606C8.98444 19.606 16.6564 17.283 16.6564 10.879C16.6564 4.474 16.9344 3.974 16.3194 3.358C15.7034 2.742 9.99044 0.75 8.98444 0.75C7.97844 0.75 2.26544 2.742 1.65044 3.358C1.03444 3.974 1.31244 4.474 1.31244 10.879C1.31244 17.283 8.98444 19.606 8.98444 19.606Z" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
            <path d="M6.38586 9.87463L8.27786 11.7696L12.1759 7.86963" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
          </svg>
        </span>
        <h3 class="pb-stat mb-4 text-(--b-heading)">{{ $item['value'] }}</h3>
        <p class="text-(--b-heading)">{{ $item['label'] }}</p>
      </div>
      @endforeach
      </div>
  </div>
</div>
  @endif
