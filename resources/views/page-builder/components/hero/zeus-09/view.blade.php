<div class="relative overflow-hidden overflow-x-clip">
  <div class="relative">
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
    @if ($elements['images'] && filled($data['images']))
    <div class="hidden md:block absolute inset-x-0 mt-24 -mx-4">
      <div class="flex">
        @foreach ($data['images'] as $item)
        <div class="w-4/5 px-4">
          @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'h-52 pb-media w-full'])
        </div>
        @endforeach
        </div>
    </div>
    @endif
  </div>
</div>
