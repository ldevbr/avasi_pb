  @if ($elements['items'] && filled($data['items']))
  <div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap -m-3">
      @foreach ($data['items'] as $item)
      <div class="w-full sm:w-1/2 md:w-1/4 p-3">
        <div class="pb-card p-5 h-full text-center bg-(--b-background)">
          <p class="pb-heading mb-4 text-(--b-text)">{{ $item['title'] }}</p>
          <h3 class="mb-1 text-(--b-heading)">{{ $item['text'] }}</h3>
          <p class="text-sm text-(--b-text)">{{ $item['extra_text'] }}</p>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
  @endif
