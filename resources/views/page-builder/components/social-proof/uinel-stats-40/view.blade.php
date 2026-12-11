<div class="font-medium rounded-b-full overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="mb-20 xl:mb-28 text-center">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="block mb-9 font-medium uppercase tracking-widest text-xs leading-4 text-(--b-text)">{{ $data['badge'] }}</span>
      @endif
      <h2 class="font-heading font-medium text-9xl md:text-9xl xl:text-9xl leading-tight text-(--b-heading)">{{ $data['title'] }}</h2>
    </div>
    @if ($elements['items'] && filled($data['items']))
    <div class="grid md:grid-cols-3 justify-center gap-16 lg:gap-8 max-w-8xl mx-auto">
      @foreach ($data['items'] as $item)
      <div class="relative text-center">
        <div class="mx-auto p-3 2xl:p-9 mb-6 xl:mb-12 bg-(--b-background) max-w-max rounded-full">
        </div>
        <h3 class="mx-auto w-36 font-heading text-3xl xl:text-6xl leading-tighter text-(--b-heading)">{{ $item['text'] }}</h3>
      </div>
      @endforeach
      </div>
    @endif
  </div>
</div>
