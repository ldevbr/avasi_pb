<div class="font-medium text-(--b-heading) rounded-t-full overflow-x-clip">
  <div class="pb-container">
    <div class="pb-container text-center">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="pb-eyebrow pb-card inline-block py-3 px-7 mb-10 text-(--b-accent) border border-(--b-accent)">{{ $data['badge'] }}</span>
      @endif
      <h2 class="pb-title mb-14 xl:mb-16 text-(--b-heading)">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="pb-lead mb-14 xl:mb-16 text-(--b-text)">{{ $data['subtitle'] }}</p>
      @endif
      @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn'])
    </div>
  </div>
</div>
