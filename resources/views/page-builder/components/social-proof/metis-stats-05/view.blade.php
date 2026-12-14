  @if ($elements['items'] && filled($data['items']))
  <div class="overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap lg:flex-nowrap shadow-sm rounded-sm">
      @foreach ($data['items'] as $item)
      <div class="w-full md:w-1/2 lg:w-1/4 px-4 py-6 text-center border-b lg:border-b-0 md:border-r">
        <p class="lg:text-base text-(--b-text)">
          <span class="pb-heading">{{ $item['title'] }}</span>
          <span class="text-sm py-1 px-2 ml-1 text-(--b-accent) bg-(--b-accent)/10 rounded-full">{{ $item['text'] }}</span>
        </p>
        <p class="my-1">{{ $item['extra_text'] }}</p>
        <span class="text-sm text-(--b-text)">{{ $item['extra_text_2'] }}</span>
      </div>
      @endforeach
      </div>
  </div>
</div>
  @endif
