<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container relative">
    <div class="flex flex-wrap -mx-4">
      <div class="w-full lg:w-1/2 px-4 mb-20 lg:mb-0">
        <div class="max-w-lg mx-auto 2xl:max-w-none">
          <h2 class="pb-title mb-17 text-(--b-heading)">{{ $data['title'] }}</h2>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="pb-lead max-w-sm mb-16 md:mb-20">{{ $data['subtitle'] }}</p>
          @endif
          @if ($elements['extra_text'] && filled($data['extra_text']))
          <div class="pb-card group relative inline-block h-16 w-full sm:w-48 bg-(--b-surface)">
            <div class="absolute top-0 left-0 transform -translate-y-1 -translate-x-1 w-full h-full group-hover:translate-y-0 group-hover:translate-x-0 transition duration-300">
              <div class="pb-card flex h-full w-full items-center justify-center bg-(--b-heading) border-2 border-(--b-text)/20 text-(--b-background)">
                <span class="uppercase">{{ $data['extra_text'] }}</span>
              </div>
            </div>
          </div>
          @endif
        </div>
      </div>
      @if ($elements['image'])
      <div class="w-full lg:w-1/2 px-4">
        @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'mx-auto w-full aspect-[4/3] max-h-[40rem]'])
      </div>
      @endif
    </div>
  </div>
</div>
