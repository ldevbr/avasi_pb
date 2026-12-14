<div class="overflow-x-clip">
  <div class="pb-container relative">
    <div class="flex flex-wrap -mx-4 items-center mb-16">
      <div class="w-full lg:w-1/2 px-4 mb-24 lg:mb-0">
        <div class="max-w-md md:max-w-lg mx-auto xl:mx-0">
          @if ($elements['badge'] && filled($data['badge']))
          <div class="pb-eyebrow mb-2">{{ $data['badge'] }}</div>
          @endif
          <h1 class="pb-display mb-6 text-(--b-heading)">{{ $data['title'] }}</h1>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="pb-lead mb-10">{{ $data['subtitle'] }}</p>
          @endif
          <div class="sm:flex items-center">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn w-full sm:w-auto mb-4 sm:mb-0 sm:mr-4'])
            @if ($elements['secondary_button'])
            @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary w-full sm:w-auto'])
            @endif
          </div>
        </div>
      </div>
      @if ($elements['image'])
      <div class="w-full lg:w-1/2 px-4">
        @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'block mx-auto xl:mx-0 w-full aspect-[4/3] max-h-[40rem]'])
      </div>
      @endif
    </div>
    <span class="inline-block text-(--b-heading)">
      <svg width="26" height="30" viewbox="0 0 26 30" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M13 1V29M13 29L25 17M13 29L1 17" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
      </svg>
    </span>
  </div>
</div>
