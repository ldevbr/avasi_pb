<div class="overflow-hidden overflow-x-clip">
  <div class="relative overflow-hidden">
    <div class="pb-container">
      <div class="flex flex-wrap -mx-4">
        <div class="w-full lg:w-1/2 px-4 flex items-center">
          <div class="w-full text-center lg:text-left">
            <div class="relative max-w-md mx-auto lg:mx-0">
              <h2 class="pb-display mb-3 text-(--b-heading)">{{ $data['title'] }} <span class="text-(--b-accent)">{{ $data['title_highlight'] }}</span> {{ $data['title_end'] }}</h2>
            </div>
            <div class="relative max-w-sm mx-auto lg:mx-0">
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
        <div class="w-full lg:w-1/2 px-4">
          @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'lg:absolute top-0 my-12 lg:my-0 h-full w-full lg:w-1/2 lg:rounded-none pb-media'])
        </div>
        @endif
      </div>
    </div>
  </div>
</div>
