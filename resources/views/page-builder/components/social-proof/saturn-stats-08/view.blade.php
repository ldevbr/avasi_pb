<div class="relative overflow-hidden overflow-x-clip">
  <div class="relative container px-4 mx-auto">
    <div class="max-w-5xl mx-auto">
      <div class="flex flex-wrap -mx-4 mb-24 items-end">
        <div class="w-full lg:w-1/2 px-4 mb-8 lg:mb-0">
          <div class="max-w-md md:max-w-lg">
            @if ($elements['badge'] && filled($data['badge']))
            <span class="inline-block py-1 px-3 mb-5 text-xs font-semibold text-(--b-accent) bg-(--b-accent)/10 rounded-full">{{ $data['badge'] }}</span>
            @endif
            <h1 class="font-heading text-5xl sm:text-6xl md:text-7xl text-(--b-heading) font-bold">{{ $data['title'] }}</h1>
          </div>
        </div>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <div class="w-full lg:w-1/2 px-4">
          <div class="max-w-md lg:ml-auto lg:pb-3">
            <p class="text-xl text-(--b-heading) font-semibold">{{ $data['subtitle'] }}</p>
          </div>
        </div>
        @endif
      </div>
      @if ($elements['stats'] && filled($data['stats']))
      <div class="flex flex-wrap -mx-4">
        @foreach ($data['stats'] as $item)
        <div class="relative w-full md:w-1/3 px-4 pb-9 md:pb-0 mb-12 lg:mb-0">
          <div class="text-center">
            <span class="block text-5xl lg:text-7xl font-bold text-(--b-heading) mb-5">{{ $item['value'] }}</span>
            <span class="text-xl text-(--b-heading)">{{ $item['label'] }}</span>
          </div>
        </div>
        @endforeach
        </div>
      @endif
    </div>
  </div>
</div>
