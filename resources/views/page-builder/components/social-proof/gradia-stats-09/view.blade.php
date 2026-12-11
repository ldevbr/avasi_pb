<div class="relative overflow-hidden overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="max-w-md mx-auto mb-20">
      <h2 class="mb-5 font-heading font-semibold text-center text-5xl sm:text-6xl text-(--b-heading)">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="text-base text-center text-(--b-text)">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    @if ($elements['stats'] && filled($data['stats']))
    <div class="max-w-3xl mx-auto">
      <div class="flex flex-wrap justify-center -m-6 md:-m-16 divide-y md:divide-y-0 md:divide-x divide-(--b-text)/20">
        @foreach ($data['stats'] as $item)
        <div class="w-full md:w-1/2 p-6 md:p-16">
          <h2 class="mb-3 font-heading font-bold text-9xl sm:text-9xl md:text-9xl xl:text-9xl text-center text-transparent bg-clip-text bg-gradient-blue text-(--b-heading)">{{ $item['value'] }}</h2>
          <h3 class="mb-3 font-heading font-semibold text-center text-(--b-heading) text-lg">{{ $item['label'] }}</h3>
          <p class="text-center text-(--b-text)">{{ $item['extra_text'] }}</p>
        </div>
        @endforeach
        </div>
    </div>
    @endif
  </div>
</div>
