  @if ($elements['items'] && filled($data['items']))
  <div class="overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap text-center -mx-4">
      @foreach ($data['items'] as $item)
      <div class="mb-8 w-full lg:w-1/4 px-4">
        <div class="pb-card relative py-10 bg-(--b-background) shadow-sm">
          <h4 class="pb-heading mb-1 text-(--b-accent)">{{ $item['title'] }}</h4>
          <span>{{ $item['text'] }}</span>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
  @endif
