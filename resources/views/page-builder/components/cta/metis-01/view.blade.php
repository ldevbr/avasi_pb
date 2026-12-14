<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="max-w-lg mx-auto text-center">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="pb-eyebrow pb-card inline-block py-1 px-3 bg-(--b-accent)/10 text-(--b-accent)">{{ $data['badge'] }}</span>
      @endif
      <h2 class="pb-title my-3 text-(--b-heading)">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="pb-lead text-(--b-text)">{{ $data['subtitle'] }}</p>
      @endif
      <div class="mt-8">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn sm:inline-block mb-4 sm:mb-0 sm:mr-3'])
        @if ($elements['secondary_button'])
        @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary sm:inline-block'])
        @endif
      </div>
    </div>
  </div>
</div>
