<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container relative">
    <div class="max-w-md xl:max-w-lg 2xl:max-w-xl mx-auto lg:mx-0">
        <div class="overflow-hidden">
            <h1 class="pb-display mb-12 text-(--b-heading)">{{ $data['title'] }}</h1>
                @if ($elements['items'] && filled($data['items']))
                <div class="flex -m-3 overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                @foreach ($data['items'] as $item)
                <div class="shrink-0 w-full p-3 snap-start">
                    <h1 class="pb-heading mb-6 text-(--b-heading)">{{ $item['title'] }}</h1>
                    <p class="max-w-md mb-12">{{ $item['text'] }}</p>
                </div>
                @endforeach
                </div>
                @endif
        </div>
      @if ($elements['items_2'] && filled($data['items_2']))
      <div class="sm:flex mb-24 items-center">
        @foreach ($data['items_2'] as $item)
        <div class="pb-card group relative inline-block h-12 w-full sm:w-48 mb-2 sm:mb-0 sm:mr-6 bg-(--b-heading) text-(--b-background)">
          <div class="absolute top-0 left-0 transform -translate-y-1 -translate-x-1 w-full h-full group-hover:translate-y-0 group-hover:translate-x-0 transition duration-300">
            <div class="pb-card flex h-full w-full items-center justify-center bg-(--b-accent) border-2 border-(--b-button-text)/20">
              <span class="text-(--b-button-text)">{{ $item['text'] }}</span>
            </div>
          </div>
        </div>
        @endforeach
        </div>
      @endif
      <div class="flex items-center">
      </div>
    </div>
  </div>
</div>
