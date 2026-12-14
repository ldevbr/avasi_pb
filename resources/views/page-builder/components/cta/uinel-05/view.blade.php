<div class="relative font-heading font-medium text-(--b-heading) overflow-hidden rounded-t-full overflow-x-clip">
  <div class="pb-container relative z-10 text-center">
    @if ($elements['badge'] && filled($data['badge']))
    <span class="pb-eyebrow pb-card inline-block mb-10 py-3 px-7 border border-(--b-text)/20">{{ $data['badge'] }}</span>
    @endif
    <h2 class="pb-title mb-14 xl:mb-16 text-(--b-heading)">{{ $data['title'] }}</h2>
    @if ($elements['subtitle'] && filled($data['subtitle']))
    <p class="pb-lead mb-14 xl:mb-16">{{ $data['subtitle'] }}</p>
    @endif
    @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary'])
  </div>
</div>
