  @if ($elements['items'] && filled($data['items']))
  <div class="overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap text-center">
      @foreach ($data['items'] as $item)
      <div class="mb-8 w-full md:w-1/2 lg:w-1/4">
        <h4 class="pb-heading mb-2 text-(--b-text)">{{ $item['title'] }}</h4>
        <span>{{ $item['text'] }}</span>
      </div>
      @endforeach
      </div>
  </div>
</div>
  @endif
