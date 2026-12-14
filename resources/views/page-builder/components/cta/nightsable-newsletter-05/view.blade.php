<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="rounded-4xl">
      <div class="md:max-w-2xl mx-auto text-center px-4">
        @if ($elements['badge'] && filled($data['badge']))
        <span class="pb-eyebrow inline-block mb-4 text-(--b-accent)">{{ $data['badge'] }}</span>
        @endif
        <h2 class="pb-title mb-6 text-(--b-heading)">{{ $data['title'] }}</h2>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="pb-lead mb-12 text-(--b-text) max-w-lg mx-auto">{{ $data['subtitle'] }}</p>
        @endif
        @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn'])
      </div>
    </div>
  </div>
</div>
