<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container relative">
    <div class="max-w-sm sm:max-w-4xl mb-14">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="pb-eyebrow inline-flex items-center px-3.5 h-7 mb-6 text-(--b-heading) rounded-full">{{ $data['badge'] }}</span>
      @endif
      <h2 class="pb-title text-(--b-heading) mb-6">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="pb-lead text-(--b-text)">{{ $data['subtitle'] }}</p>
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
            <span class="block text-6xl font-medium text-(--b-heading) mb-6">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
            <span class="pb-heading block text-(--b-heading)">{{ $item['title'] }}</span>
          </div>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
