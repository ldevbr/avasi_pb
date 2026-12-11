<div class="overflow-hidden overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="mb-32 max-w-xl mx-auto text-center">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="text-lg font-semibold text-(--b-accent)">{{ $data['badge'] }}</span>
      @endif
      <h2 class="mt-6 text-2xl text-(--b-heading) uppercase font-heading">{{ $data['title'] }}</h2>
    </div>
    @if ($elements['stats'] && filled($data['stats']))
    <div class="flex flex-wrap -mx-4">
      @foreach ($data['stats'] as $item)
      <div class="relative w-full md:w-1/2 lg:w-1/4 px-4 mb-24 lg:mb-0">
        <div class="w-64 mx-auto">
          <h3 class="mb-6 text-5xl text-(--b-accent) font-heading">{{ $item['value'] }}</h3>
          <div class="max-w-xs">
            <h4 class="mb-4 text-lg text-(--b-heading) font-heading">{{ $item['label'] }}</h4>
            <p class="text-lg text-(--b-text)">{{ $item['extra_text'] }}</p>
          </div>
        </div>
      </div>
      @endforeach
      </div>
    @endif
  </div>
</div>
