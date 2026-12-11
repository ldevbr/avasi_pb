<div class="relative overflow-hidden overflow-x-clip">
  <div class="container mx-auto px-4">
    <h2 class="mb-28 font-heading font-semibold text-center text-5xl sm:text-6xl text-(--b-heading)">{{ $data['title'] }}</h2>
    @if ($elements['stats'] && filled($data['stats']))
    <div class="flex flex-wrap -m-6 xl:-m-16">
      @foreach ($data['stats'] as $item)
      <div class="w-full md:w-1/3 p-6 xl:p-16">
        <div class="mb-6 h-1.5 w-12 bg-gradient-green rounded-full"></div>
        <h2 class="mb-3 font-heading font-bold text-6xl sm:text-7xl text-(--b-heading)">{{ $item['value'] }}</h2>
        <p class="text-(--b-text) text-lg">{{ $item['label'] }}</p>
      </div>
      @endforeach
      </div>
    @endif
  </div>
</div>
