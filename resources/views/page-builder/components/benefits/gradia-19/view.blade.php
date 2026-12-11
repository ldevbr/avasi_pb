<div class="relative overflow-hidden overflow-x-clip">
  <div class="container mx-auto px-4">
    @if ($elements['badge'] && filled($data['badge']))
    <p class="mb-6 font-heading text-xs text-(--b-text) text-center uppercase tracking-px">{{ $data['badge'] }}</p>
    @endif
    <h2 class="mb-20 max-w-xl mx-auto font-heading font-semibold text-center text-6xl sm:text-7xl text-(--b-heading)">{{ $data['title'] }}</h2>
    <div class="flex flex-wrap -m-4">
      @foreach ($data['benefits'] as $item)
      <div class="w-full md:w-1/3 p-4">
        <div class="h-full p-9 bg-(--b-surface) rounded-10">
          <h3 class="font-heading font-bold text-(--b-heading) text-2xl">{{ $item['title'] }}</h3>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
