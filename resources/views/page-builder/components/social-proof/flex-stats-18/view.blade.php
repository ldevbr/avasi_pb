  @if ($elements['stats'] && filled($data['stats']))
  <div class="overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap -m-3">
      @foreach ($data['stats'] as $item)
      <div class="w-full md:w-1/2 xl:w-1/4 p-3">
        <div class="pb-card p-8 bg-(--b-background) border border-(--b-text)/20">
          <h2 class="pb-stat text-(--b-heading)">{{ $item['value'] }}</h2>
          <p class="text-sm mb-8 text-(--b-text)">{{ $item['label'] }}</p>
          <div class="pb-card relative h-1 mb-4 bg-(--b-surface)">
          </div>
          <p class="text-sm text-(--b-text)">{{ $item['extra_text'] }}</p>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
  @endif
