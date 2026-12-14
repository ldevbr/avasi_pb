<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="max-w-md lg:max-w-2xl mx-auto xl:max-w-none mb-16 lg:mb-24">
      <div class="inline-flex items-center px-5 py-2 bg-(--b-surface) rounded-full mb-10">
        <span class="block w-2 h-2 mr-2 rounded-full bg-(--b-accent)"></span>
        @if ($elements['badge'] && filled($data['badge']))
        <span class="pb-eyebrow text-(--b-heading)">{{ $data['badge'] }}</span>
        @endif
      </div>
      <h1 class="pb-title text-(--b-heading) mb-18">{{ $data['title'] }}</h1>
      <div class="pb-card relative group w-full px-6 sm:px-12 py-5 bg-(--b-heading) text-(--b-background)">
        <div class="flex items-center text-lg font-semibold">
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <span class="pb-lead mr-4">{{ $data['subtitle'] }}</span>
          @endif
          <svg width="12" height="7" viewbox="0 0 12 7" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M11.332 1L10.3887 0.0566711L6.66536 3.78001L5.9987 4.50003L5.33203 3.78L1.6087 0.0566707L0.665365 1L5.9987 6.33334L11.332 1Z" fill="currentColor"></path>
          </svg>
        </div>
        <div class="pb-card absolute z-20 bottom-0 left-0 transform translate-y-full mb-2 hidden group-hover:block py-6 px-12 w-full bg-(--b-heading) text-(--b-background)">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-link block mb-4 text-left'])
          @if ($elements['secondary_button'])
          @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-link block text-left'])
          @endif
        </div>
      </div>
    </div>
    <div class="max-w-md lg:max-w-2xl mx-auto xl:max-w-none">
      <div class="flex flex-wrap items-center">
        @foreach ($data['plans'] as $item)
        <div class="w-full lg:w-1/2 xl:w-1/4">
          <div class="pb-card px-10 pt-12 pb-18 bg-(--b-surface)/50">
            <div>
              <h3 class="pb-heading text-(--b-heading) mb-2">{{ $item['name'] }}</h3>
              <span class="block text-(--b-heading) mb-20">{{ $item['text'] }}</span>
              <div class="text-center">
                <div class="pb-price flex mb-8 justify-center items-center">{{ $item['price'] }}</div>
                <div class="mb-24">
                  <span class="text-sm block text-(--b-heading)">{{ $item['period'] }}</span>
                  <span class="text-sm block text-(--b-heading)">{{ $item['extra_text'] }}</span>
                </div>
                <div class="pb-card group relative inline-block h-16 w-full sm:w-48 bg-(--b-heading) text-(--b-background)">
                  <div class="absolute top-0 left-0 transform -translate-y-1 -translate-x-1 w-full h-full group-hover:translate-y-0 group-hover:translate-x-0 transition duration-300">
                    <div class="pb-card flex h-full w-full items-center justify-center bg-(--b-accent) border-2 border-(--b-button-text)/20">
                      <span class="uppercase">{{ $item['extra_text_2'] }}</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        @endforeach
        </div>
    </div>
  </div>
</div>
