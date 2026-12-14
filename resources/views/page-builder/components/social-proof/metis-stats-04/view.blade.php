  @if ($elements['items'] && filled($data['items']))
  <div class="overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap -mx-3">
      @foreach ($data['items'] as $item)
      <div class="w-full md:w-1/3 px-3 mb-6">
        <div class="pb-card p-6 shadow-sm bg-(--b-background)">
          <div class="flex justify-between">
            <p class="pb-heading text-(--b-text)">{{ $item['title'] }}</p>
            <span class="text-sm py-1 px-2 rounded-full text-(--b-accent) bg-(--b-accent)/10 uppercase">{{ $item['text'] }}</span>
          </div>
          <p>{{ $item['extra_text'] }}</p>
          <p class="text-sm text-(--b-text)">{{ $item['extra_text_2'] }}</p>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
  @endif
