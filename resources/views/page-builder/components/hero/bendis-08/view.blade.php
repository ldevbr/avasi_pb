<div class="relative overflow-hidden overflow-x-clip">
  <div class="relative">
    <div class="pb-container">
      <div class="relative flex flex-wrap items-center -mx-4">
        <div class="relative z-10 w-full md:w-1/2 px-4 lg:py-32 mb-6 md:mb-0">
          <div class="flex flex-wrap lg:flex-nowrap">
            @if ($elements['badge'] && filled($data['badge']))
            <div class="mb-6 lg:mb-0 lg:mt-32 lg:-mr-10">
              <p class="pb-eyebrow lg:transform lg:rotate-90 text-(--b-heading)">{{ $data['badge'] }}</p>
            </div>
            @endif
            <div>
              <h2 class="pb-display mb-8 text-(--b-heading)">{{ $data['title'] }}</h2>
              @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn w-full md:w-auto mb-2 md:mb-0 mr-6'])
              @if ($elements['secondary_button'])
              @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary w-full md:w-auto'])
              @endif
            </div>
          </div>
        </div>
        @if ($elements['image'])
        <div class="hidden md:block absolute top-0 right-0 w-full md:w-1/2 mr-10 px-4">
          @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'w-full h-80 lg:h-128'])
        </div>
        @endif
      </div>
    </div>
  </div>
</div>
