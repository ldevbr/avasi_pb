<div class="relative overflow-x-clip">
  <div class="pb-container relative">
    <div class="max-w-4xl mx-auto mb-14 text-center">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="pb-eyebrow text-(--b-accent)">{{ $data['badge'] }}</span>
      @endif
      <h2 class="pb-title mt-8 mb-6 text-(--b-accent)">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="pb-lead max-w-3xl mx-auto text-(--b-text)">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    @if ($elements['image'])
    <div class="max-w-4xl mx-auto">
      @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'w-full aspect-[4/3] max-h-[40rem]'])
    </div>
    @endif
  </div>
</div>
