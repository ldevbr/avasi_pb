<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container relative">
    <div class="xl:max-w-4xl mb-18 md:mb-16 mx-auto text-center">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="pb-eyebrow inline-block py-px px-2 mb-4 text-(--b-accent) bg-(--b-accent)/10 rounded-full shadow-xs">{{ $data['badge'] }}</span>
      @endif
      <h1 class="pb-title mb-4 text-(--b-heading)">{{ $data['title'] }}</h1>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="pb-lead mb-6 text-(--b-text)">{{ $data['subtitle'] }}</p>
      @endif
      @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn w-full md:w-auto border-transparent shadow-xs'])
    </div>
    <div class="relative max-w-4xl mx-auto">
    </div>
  </div>
</div>
