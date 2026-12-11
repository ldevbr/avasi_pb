<div class="relative overflow-hidden overflow-x-clip">
  <div class="relative container mx-auto px-4">
    <div class="max-w-sm sm:max-w-4xl mb-14">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="inline-flex items-center px-3.5 h-7 mb-6 text-xs font-medium text-(--b-heading) leading-6 bg-gradient-tag rounded-full">{{ $data['badge'] }}</span>
      @endif
      <h2 class="font-heading text-4xl sm:text-5xl sm:text-6xl md:text-7xl font-medium text-(--b-heading) tracking-tight mb-6">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="text-xl text-(--b-text)">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    <div class="flex flex-wrap -mx-4">
      @foreach ($data['benefits'] as $item)
      <div class="w-full md:w-1/2 px-4 mb-8">
        <div class="relative h-48 xl:h-44 pt-4 md:pt-6 px-9 pb-7 rounded-3xl overflow-hidden">
          @if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
          <img src="{{ $backgroundUrl }}" alt="" class="absolute top-0 left-0 w-full h-full object-cover" aria-hidden="true">
          <div class="absolute inset-0 bg-(--b-background)/60" aria-hidden="true"></div>
          @endif
          <div class="relative">
            <span class="block text-6xl font-medium text-(--b-heading) mb-6">{{ $item['title'] }}</span>
            <span class="block text-2xl font-medium text-(--b-heading)">{{ $item['text'] }}</span>
          </div>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
