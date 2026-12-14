  @if ($elements['items'] && filled($data['items']))
  <div class="overflow-x-clip">
  <div class="pb-container">
    <div class="pb-card flex flex-wrap items-center text-center border">
      @foreach ($data['items'] as $item)
      <div class="py-4 w-full md:w-1/2 lg:w-1/4 border-b md:border-b-0 lg:border-r">
        <h4 class="pb-heading mb-2 text-(--b-text)">{{ $item['title'] }}</h4>
        <span>{{ $item['text'] }}</span>
      </div>
      @endforeach
      </div>
  </div>
</div>
  @endif
