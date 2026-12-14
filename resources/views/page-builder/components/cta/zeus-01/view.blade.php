<div class="relative overflow-x-clip">
  <div class="pb-container">
    <div class="relative flex flex-wrap items-center -mx-4">
      @if ($elements['image'])
      <div class="w-full lg:w-1/2 px-4 mb-12 lg:mb-0">
        @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'h-96 lg:h-128 w-full pb-media'])
      </div>
      @endif
      <div class="relative w-full lg:w-1/2 px-4">
        <div class="relative lg:pl-10 max-w-lg">
          @if ($elements['badge'] && filled($data['badge']))
          <span class="pb-eyebrow text-(--b-accent)">{{ $data['badge'] }}</span>
          @endif
          <h2 class="pb-title mt-8 mb-6 lg:mb-10 lg:pr-8 text-(--b-heading)">{{ $data['title'] }}</h2>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="pb-lead mb-6 lg:mb-12 text-(--b-text)">{{ $data['subtitle'] }}</p>
          @endif
          @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-link'])
        </div>
      </div>
    </div>
  </div>
</div>
