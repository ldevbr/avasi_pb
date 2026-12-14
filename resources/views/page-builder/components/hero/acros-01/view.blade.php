<div class="overflow-x-clip">
  <div class="mb-40 md:mb-12 py-18 bg-cover bg-no-repeat bg-center relative">
    @if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
    <img src="{{ $backgroundUrl }}" alt="" class="absolute inset-0 size-full object-cover" aria-hidden="true">
    <div class="absolute inset-0 bg-(--b-background)/60" aria-hidden="true"></div>
    @endif
    <div class="pb-container relative">
      <div class="w-full xl:w-1/2 px-4 mb-24 xl:mb-0">
        <div class="max-w-md md:max-w-lg mx-auto">
          @if ($elements['badge'] && filled($data['badge']))
          <div class="pb-eyebrow mb-2 text-(--b-heading)">{{ $data['badge'] }}</div>
          @endif
          <h1 class="pb-display text-(--b-heading) mb-6">{{ $data['title'] }}</h1>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="pb-lead text-(--b-heading) mb-10">{{ $data['subtitle'] }}</p>
          @endif
          <div class="sm:flex items-center">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn w-full sm:w-auto mb-4 sm:mb-0 sm:mr-4'])
            @if ($elements['secondary_button'])
            @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary w-full sm:w-auto'])
            @endif
          </div>
        </div>
      </div>
      @if ($elements['image'])
      @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'xl:absolute top-0 right-0 block mx-auto -mb-52 xl:-mb-0 xl:w-1/2 xl:h-full w-full aspect-[4/3] max-h-[40rem]'])
      @endif
    </div>
  </div>
  <div class="pb-container relative">
    <span class="inline-block text-(--b-heading)">
      <svg width="26" height="30" viewbox="0 0 26 30" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M13 1V29M13 29L25 17M13 29L1 17" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
      </svg>
    </span>
  </div>
</div>
