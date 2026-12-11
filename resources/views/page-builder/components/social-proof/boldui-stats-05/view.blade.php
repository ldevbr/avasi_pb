<div class="overflow-hidden overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="mb-10 max-w-xl mx-auto text-center">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="text-lg font-semibold text-(--b-accent)">{{ $data['badge'] }}</span>
      @endif
      <h2 class="mt-6 text-2xl text-(--b-heading) uppercase font-heading">{{ $data['title'] }}</h2>
    </div>
  </div>
  @if ($elements['stats'] && filled($data['stats']))
  <div class="relative flex flex-wrap -mx-4 mb-20">
    @foreach ($data['stats'] as $item)
    <div class="w-full md:w-1/2 lg:w-1/4 px-4">
      <div class="text-center">
        <div class="relative h-64 md:h-80 flex items-center justify-center">
          <div class="relative">
            <h3 class="text-6xl md:text-7xl text-(--b-accent) font-heading">{{ $item['value'] }}</h3>
            <p class="text-lg text-(--b-text) font-heading">{{ $item['label'] }}</p>
          </div>
        </div>
        <p class="md:px-20 text-sm font-semibold uppercase text-(--b-text)">{{ $item['extra_text'] }}</p>
      </div>
    </div>
    @endforeach
    </div>
  @endif
</div>
