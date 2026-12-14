<div class="overflow-x-clip">
  <div class="pb-container">
    <h2 class="pb-title mb-12 text-(--b-heading)">{{ $data['title'] }}</h2>
      <div class="flex flex-wrap -mx-3 -mb-6">
      @foreach ($data['benefits'] as $item)
      <div class="w-full md:w-1/2 lg:w-1/3 px-3 mb-6">
        <div class="pb-card p-4 md:p-8 h-full bg-(--b-surface) hover:bg-(--b-background) hover:shadow-xl hover:border-transparent cursor-pointer">
          <span class="flex items-center justify-center w-16 h-16 mb-8 md:mb-12 bg-(--b-background) shadow-md rounded-full text-(--b-text)">
            <svg width="18" height="21" viewbox="0 0 18 21" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path fill-rule="evenodd" clip-rule="evenodd" d="M8.98457 19.606C8.98457 19.606 16.6566 17.283 16.6566 10.879C16.6566 4.474 16.9346 3.974 16.3196 3.358C15.7036 2.742 9.99057 0.75 8.98457 0.75C7.97857 0.75 2.26557 2.742 1.65057 3.358C1.03457 3.974 1.31257 4.474 1.31257 10.879C1.31257 17.283 8.98457 19.606 8.98457 19.606Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
              <path d="M6.38599 9.87463L8.27799 11.7696L12.176 7.86963" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
          </span>
          <div>
            <h3 class="pb-heading mb-4 text-(--b-heading)">{{ $item['title'] }}</h3>
            <p class="text-(--b-text)">{{ $item['text'] }}</p>
          </div>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
