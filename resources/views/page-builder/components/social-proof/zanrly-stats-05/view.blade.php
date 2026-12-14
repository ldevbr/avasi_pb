  @if ($elements['stats'] && filled($data['stats']))
  <div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap -m-4">
      @foreach ($data['stats'] as $item)
      <div class="w-full md:w-1/2 p-4">
        <div class="pb-card p-8 h-full bg-(--b-background) border border-(--b-text)/20">
          <h2 class="pb-stat mb-6 text-(--b-accent)">{{ $item['value'] }}</h2>
          <h3 class="mb-2 text-(--b-heading)">{{ $item['label'] }}</h3>
          <p class="text-(--b-text)">{{ $item['extra_text'] }}</p>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
  @endif
