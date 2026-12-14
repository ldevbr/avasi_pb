<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="mb-10 max-w-xl mx-auto text-center">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="pb-eyebrow text-(--b-accent)">{{ $data['badge'] }}</span>
      @endif
      <h2 class="pb-title mt-6 text-(--b-heading) uppercase">{{ $data['title'] }}</h2>
    </div>
  </div>
  @if ($elements['stats'] && filled($data['stats']))
  <div class="relative flex flex-wrap -mx-4 mb-20">
    @foreach ($data['stats'] as $item)
    <div class="w-full md:w-1/2 lg:w-1/4 px-4">
      <div class="text-center">
        <div class="relative h-64 md:h-80 flex items-center justify-center">
          <div class="relative">
            <h3 class="pb-heading text-(--b-accent)">{{ $loop->iteration }}</h3>
            <p class="pb-stat text-(--b-text)">{{ $item['value'] }}</p>
          </div>
        </div>
        <p class="text-sm md:px-20 uppercase text-(--b-text)">{{ $item['label'] }}</p>
      </div>
    </div>
    @endforeach
    </div>
  @endif
</div>
