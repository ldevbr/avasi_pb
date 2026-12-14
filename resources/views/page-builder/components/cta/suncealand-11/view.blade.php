<div class="relative overflow-hidden overflow-x-clip">
  <div class="relative">
    <div class="pb-container relative">
      <div class="max-w-md lg:max-w-lg">
        <h2 class="pb-title mb-24 text-(--b-heading)">{{ $data['title'] }}</h2>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <div class="pb-card group relative inline-block h-16 w-full sm:w-48 bg-(--b-heading) text-(--b-background)">
          <div class="absolute top-0 left-0 transform -translate-y-1 -translate-x-1 w-full h-full group-hover:translate-y-0 group-hover:translate-x-0 transition duration-300">
            <div class="pb-card flex h-full w-full items-center justify-center bg-(--b-accent) border-2 border-(--b-button-text)/20">
              <span class="pb-lead uppercase">{{ $data['subtitle'] }}</span>
            </div>
          </div>
        </div>
        @endif
      </div>
    </div>
    @if ($elements['image'])
    <div class="absolute bottom-0 right-0 md:hidden -mb-80 sm:-mb-64">
      @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'max-w-xs md:max-w-lg w-full aspect-[4/3] max-h-[40rem]'])
    </div>
    @endif
  </div>
</div>
