<div class="overflow-x-clip">
  <div class="pb-container">
    <h2 class="pb-title mb-12 text-(--b-heading)">{{ $data['title'] }}</h2>
      <div class="flex flex-wrap -mx-4">
      @foreach ($data['benefits'] as $item)
      <div class="w-full md:w-1/2 lg:w-1/4 px-4 mb-16 lg:mb-0">
        <div class="px-12 text-center">
          <div class="max-w-xs px-6 lg:px-0 mx-auto">
            <h3 class="pb-heading mb-2 text-(--b-heading)">{{ $item['title'] }}</h3>
            <p>{{ $item['text'] }}</p>
          </div>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
