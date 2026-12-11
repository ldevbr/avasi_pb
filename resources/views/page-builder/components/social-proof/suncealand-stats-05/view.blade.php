<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap -mx-4">
      <div class="w-full xl:w-1/2 px-4 mb-20 xl:mb-0">
        <div class="max-w-md mx-auto">
          <div class="inline-flex items-center px-5 py-2 bg-(--b-heading) rounded-full mb-8 text-(--b-background)">
            <span class="block w-2 h-2 mr-2 rounded-full bg-(--b-accent)"></span>
            @if ($elements['badge'] && filled($data['badge']))
            <span class="uppercase text-sm font-medium tracking-tighter">{{ $data['badge'] }}</span>
            @endif
          </div>
          <h1 class="text-5xl sm:text-7xl xl:text-8xl font-heading font-semibold text-(--b-heading) mb-10">{{ $data['title'] }}</h1>
          @if ($elements['items'] && filled($data['items']))
          <div class="max-w-sm mb-18">
            @foreach ($data['items'] as $item)
            <p class="text-lg text-(--b-heading) mb-10">{{ $item['text'] }}</p>
            @endforeach
            </div>
          @endif
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <span class="group relative inline-block h-16 w-full sm:w-48 bg-(--b-heading) rounded-sm text-(--b-background)">
            <div class="absolute top-0 left-0 transform -translate-y-1 -translate-x-1 w-full h-full group-hover:translate-y-0 group-hover:translate-x-0 transition duration-300">
              <div class="flex h-full w-full items-center justify-center bg-(--b-accent) border-2 border-(--b-button-text)/20 rounded-sm">
                <span class="text-base font-semibold uppercase">{{ $data['subtitle'] }}</span>
              </div>
            </div>
          </span>
          @endif
        </div>
      </div>
      @if ($elements['stats'] && filled($data['stats']))
      <div class="w-full xl:w-1/2 px-4">
        <div class="max-w-2xl mx-auto">
          <div class="flex flex-wrap -mx-4 -mb-8">
            @foreach ($data['stats'] as $item)
            <div class="w-full sm:w-1/2 px-4 mb-8">
              <div class="h-full px-8 py-14 sm:px-14 bg-(--b-accent)/20 rounded-4xl border-2 border-(--b-button-text)/20">
                <h4 class="text-7xl font-heading text-(--b-button-text) mb-8">{{ $item['value'] }}</h4>
                <p class="text-xl text-(--b-button-text)">{{ $item['label'] }}</p>
              </div>
            </div>
            @endforeach
            </div>
        </div>
      </div>
      @endif
    </div>
  </div>
</div>
