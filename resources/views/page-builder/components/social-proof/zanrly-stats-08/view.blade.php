<div class="overflow-hidden overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="px-8 md:px-16 overflow-hidden rounded-3xl relative">
      @if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
      <img src="{{ $backgroundUrl }}" alt="" class="absolute inset-0 size-full object-cover" aria-hidden="true">
      <div class="absolute inset-0 bg-(--b-background)/60" aria-hidden="true"></div>
      @endif
      <div class="max-w-7xl mx-auto relative">
        <div class="max-w-lg">
          <h2 class="font-heading mb-6 text-4xl md:text-5xl text-(--b-heading) font-black tracking-tight">{{ $data['title'] }}</h2>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="mb-10 text-lg text-(--b-heading) font-bold">{{ $data['subtitle'] }}</p>
          @endif
        </div>
        @if ($elements['stats'] && filled($data['stats']))
        <div class="md:max-w-xl">
          <div class="flex flex-wrap -m-5">
            @foreach ($data['stats'] as $item)
            <div class="w-full md:w-1/2 p-5">
              <h3 class="font-heading mb-4 text-2xl text-(--b-accent) font-black">{{ $item['value'] }}</h3>
              <p class="text-sm text-(--b-heading) font-bold">{{ $item['label'] }}</p>
            </div>
            @endforeach
            </div>
        </div>
        @endif
      </div>
    </div>
  </div>
</div>
