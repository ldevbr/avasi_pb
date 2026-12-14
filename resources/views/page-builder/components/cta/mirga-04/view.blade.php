<div class="p-5 sm:p-10 overflow-x-clip">
  <div class="rounded-4xl px-4">
    <div class="flex flex-col justify-center items-center h-full">
      <h1 class="pb-title pb-container mb-16 text-center max-w-lg text-(--b-heading)">{{ $data['title'] }}</h1>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="pb-lead text-center text-(--b-text) mb-16">{{ $data['subtitle'] }}</p>
      @endif
      @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary'])
    </div>
  </div>
</div>
