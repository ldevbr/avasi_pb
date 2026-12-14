<div class="relative overflow-x-clip">
  <div>
    <div class="pb-container mb-12 text-center">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="pb-eyebrow text-(--b-accent)">{{ $data['badge'] }}</span>
      @endif
      <h2 class="pb-display mt-8 mb-12 text-(--b-heading)">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="pb-lead max-w-3xl mx-auto mb-12 text-(--b-text)">{{ $data['subtitle'] }}</p>
      @endif
      @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn relative z-10 w-full md:w-auto mb-2 md:mb-0 mr-4'])
      @if ($elements['secondary_button'])
      @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary relative z-10 w-full md:w-auto mr-4'])
      @endif
    </div>
    @if ($elements['image'])
    <div class="lg:absolute inset-x-0 max-w-3xl mx-auto px-4">
      @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'lg:absolute top-0 left-0 h-96 w-full md:mt-20 mx-auto pb-media'])
    </div>
    @endif
  </div>
</div>
