<div class="overflow-x-clip">
  <div class="pb-container">
    <h2 class="pb-title mb-12 text-(--b-heading)">{{ $data['title'] }}</h2>
      <div class="flex flex-wrap -mx-2">
      @foreach ($data['benefits'] as $item)
      <div class="w-full md:w-1/2 px-2 mb-24">
        <div class="flex flex-wrap items-start max-w-sm">
          <div class="w-full md:w-1/5 mb-4 md:mb-0">
          </div>
          <div class="w-full md:w-4/5 md:pl-6">
            <h3 class="pb-heading mb-8 text-(--b-heading)">{{ $item['title'] }}</h3>
            <p class="mb-6">{{ $item['text'] }}</p>
            <p>{{ $item['extra_text'] }}</p>
          </div>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
