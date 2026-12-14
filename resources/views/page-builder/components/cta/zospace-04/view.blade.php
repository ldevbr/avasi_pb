<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container relative">
    <div class="max-w-3xl mx-auto text-center">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="pb-eyebrow text-transparent bg-clip-text bg-linear-to-br from-(--b-accent) to-(--b-accent)">{{ $data['badge'] }}</span>
      @endif
      <h2 class="pb-title my-10 text-(--b-heading)">{{ $data['title'] }}</h2>
      <div class="max-w-md mx-auto">
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="pb-lead mb-20 text-(--b-heading)">{{ $data['subtitle'] }}</p>
        @endif
        @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn mb-4 sm:mb-0 sm:mr-4'])
        @if ($elements['secondary_button'])
        @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary'])
        @endif
      </div>
    </div>
  </div>
</div>
