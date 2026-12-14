<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="max-w-3xl mx-auto text-center">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="pb-eyebrow text-(--b-heading)">{{ $data['badge'] }}</span>
      @endif
      <h2 class="pb-title mt-2 mb-4 text-(--b-heading)">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="pb-lead mb-6 text-(--b-text)">{{ $data['subtitle'] }}</p>
      @endif
      <div class="flex flex-wrap justify-center">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary w-full sm:w-auto mb-3 sm:mb-0 sm:mr-4'])
        @if ($elements['secondary_button'])
        @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary w-full sm:w-auto'])
        @endif
      </div>
    </div>
  </div>
</div>
