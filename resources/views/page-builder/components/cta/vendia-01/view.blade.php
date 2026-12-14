<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="max-w-xl mx-auto text-center">
      <h3 class="pb-title text-(--b-heading) mb-5">{{ $data['title'] }}</h3>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="pb-lead text-(--b-text) mb-10">{{ $data['subtitle'] }}</p>
      @endif
      <div class="flex flex-col sm:flex-row flex-wrap sm:items-center sm:justify-center">
        @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-link relative group inline-block h-14 w-full sm:w-auto mb-3 sm:mb-0 sm:mr-4 px-7 py-4 text-center transition duration-200 overflow-hidden'])
        @if ($elements['secondary_button'])
        @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary'])
        @endif
      </div>
    </div>
  </div>
</div>
