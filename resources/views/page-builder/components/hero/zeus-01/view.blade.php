<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap items-center -mx-4">
      <div class="w-full md:w-1/2 px-4 mb-6 md:mb-0">
        @if ($elements['badge'] && filled($data['badge']))
        <span class="pb-eyebrow text-(--b-accent)">{{ $data['badge'] }}</span>
        @endif
        <h2 class="pb-display mt-8 mb-6 lg:mb-12 text-(--b-heading)">{{ $data['title'] }}</h2>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <div class="max-w-lg mb-6 lg:mb-12">
          <p class="pb-lead text-(--b-text)">{{ $data['subtitle'] }}</p>
        </div>
        @endif
        <div class="flex flex-wrap">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn mb-3 mr-4'])
          @if ($elements['secondary_button'])
          @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary mb-3'])
          @endif
        </div>
      </div>
      @if ($elements['image'])
      <div class="relative w-full md:w-1/2 px-4">
        @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'relative w-full aspect-[4/3] max-h-[40rem]'])
      </div>
      @endif
    </div>
  </div>
</div>
