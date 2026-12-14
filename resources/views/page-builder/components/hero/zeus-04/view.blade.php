<div class="relative overflow-x-clip">
  <div class="pb-container relative text-center">
    @if ($elements['badge'] && filled($data['badge']))
    <span class="pb-eyebrow text-(--b-accent)">{{ $data['badge'] }}</span>
    @endif
    <h2 class="pb-display mt-8 mb-8 lg:mb-12 text-(--b-heading)">{{ $data['title'] }}</h2>
    @if ($elements['subtitle'] && filled($data['subtitle']))
    <p class="pb-lead max-w-3xl mx-auto mb-8 lg:mb-12 text-(--b-text)">{{ $data['subtitle'] }}</p>
    @endif
    @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn w-full md:w-auto mb-2 md:mb-0 mr-4'])
  </div>
</div>
