<div class="relative font-heading font-medium rounded-t-full overflow-hidden overflow-x-clip">
  <div class="pb-container relative z-10">
    <div class="text-center max-w-2xl mx-auto">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="pb-eyebrow block mb-9 text-(--b-text)">{{ $data['badge'] }}</span>
      @endif
      <h2 class="pb-title mb-9 text-(--b-heading)">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="pb-lead mb-14 xl:mb-16 text-(--b-text)">{{ $data['subtitle'] }}</p>
      @endif
      @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn'])
    </div>
  </div>
</div>
