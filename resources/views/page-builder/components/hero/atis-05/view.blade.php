<div class="overflow-x-clip">
  <div class="bg-(--b-background) pt-20 pb-20">
    <div class="pb-container">
      <div class="flex flex-wrap -mx-4">
        <div class="w-full lg:w-1/2 px-4 mb-12 md:mb-20 lg:mb-0 flex items-center">
          <div class="w-full text-center lg:text-left">
            <div class="max-w-md mx-auto lg:mx-0">
              <h2 class="pb-display mb-3 text-(--b-heading)">{{ $data['title'] }} <span class="text-(--b-accent)">{{ $data['title_highlight'] }}</span> {{ $data['title_end'] }}</h2>
            </div>
            <div class="max-w-sm mx-auto lg:mx-0">
              @if ($elements['subtitle'] && filled($data['subtitle']))
              <p class="pb-lead mb-6 text-(--b-text)">{{ $data['subtitle'] }}</p>
              @endif
              <div>@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn mb-3 lg:mb-0 lg:mr-3 w-full lg:w-auto'])
                @if ($elements['secondary_button'])
                @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary w-full lg:w-auto'])
                @endif
              </div>
            </div>
          </div>
        </div>
        @if ($elements['image'])
        <div class="w-full lg:w-1/2 px-4 flex items-center justify-center">
          @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'w-full aspect-[4/3] max-h-[40rem]'])
        </div>
        @endif
      </div>
    </div>
  </div>
  <div class="">
    <svg class="h-8 md:h-12 lg:h-20 w-full text-(--b-heading)" viewbox="0 0 10 10" preserveaspectratio="none">
      <polygon fill="currentColor" points="0 0 10 0 0 10"></polygon>
    </svg>
  </div>
</div>
