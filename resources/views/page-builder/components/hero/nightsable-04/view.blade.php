<div class="relative overflow-hidden overflow-x-clip">
  <div class="relative">
    <div class="pb-container relative z-10">
      <div class="relative mb-24 text-center md:max-w-4xl mx-auto">
        @if ($elements['badge'] && filled($data['badge']))
        <span class="pb-eyebrow inline-block mb-2.5 text-(--b-accent)">{{ $data['badge'] }}</span>
        @endif
        <h1 class="pb-display mb-10 text-(--b-heading)">{{ $data['title'] }}</h1>
        @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn'])
      </div>
      @if ($elements['image'])
      <div class="relative mx-auto">
        @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'w-full aspect-[4/3] max-h-[40rem]'])
      </div>
      @endif
    </div>
  </div>
</div>
