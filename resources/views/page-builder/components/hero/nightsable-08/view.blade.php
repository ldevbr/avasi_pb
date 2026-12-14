<div class="relative overflow-hidden overflow-x-clip">
  <div class="relative">
    <div class="pb-container relative z-10">
      <div class="mb-24 text-center md:max-w-4xl mx-auto">
        @if ($elements['badge'] && filled($data['badge']))
        <span class="pb-eyebrow inline-block mb-2.5 text-(--b-accent)">{{ $data['badge'] }}</span>
        @endif
        <h1 class="pb-display mb-8 text-(--b-heading)">{{ $data['title'] }}</h1>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="pb-lead mb-10 text-(--b-heading) md:max-w-sm mx-auto">{{ $data['subtitle'] }}</p>
        @endif
        <div class="flex flex-wrap justify-center -m-2">
          <div class="w-auto p-2">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn'])</div>
          @if ($elements['secondary_button'])
          <div class="w-auto p-2">@include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary'])</div>
          @endif
        </div>
      </div>
      @if ($elements['image'])
      @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'mx-auto w-full aspect-[4/3] max-h-[40rem]'])
      @endif
    </div>
  </div>
</div>
