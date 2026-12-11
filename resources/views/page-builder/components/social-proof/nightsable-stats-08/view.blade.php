<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="mb-20 text-center">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="inline-block mb-4 text-sm text-(--b-accent) font-medium tracking-tighter">{{ $data['badge'] }}</span>
      @endif
      <h2 class="font-heading mb-8 text-7xl lg:text-8xl text-(--b-heading) tracking-8xl mx-auto">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="text-(--b-text) md:max-w-md mx-auto">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    @if ($elements['stats'] && filled($data['stats']))
    <div class="flex flex-wrap divide-x divide-solid divide-(--b-text)/20 -m-8">
      @foreach ($data['stats'] as $item)
      <div class="w-full md:w-1/2 p-8">
        <div class="text-center">
          <h3 class="mb-8 text-7xl lg:text-8xl xl:text-9xl text-(--b-accent) tracking-8xl">{{ $item['value'] }}</h3>
          <p class="mb-6 text-2xl text-(--b-heading) tracking-2xl w-56 mx-auto">{{ $item['label'] }}</p>
          <p class="text-sm text-(--b-heading)">{{ $item['extra_text'] }}</p>
        </div>
      </div>
      @endforeach
      </div>
    @endif
  </div>
</div>
