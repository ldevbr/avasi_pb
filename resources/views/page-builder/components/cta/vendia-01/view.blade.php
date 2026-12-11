<div class="overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="max-w-xl mx-auto text-center">
      <h3 class="font-heading text-4xl sm:text-5xl font-bold text-(--b-heading) mb-5">{{ $data['title'] }}</h3>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="text-(--b-text) mb-10">{{ $data['subtitle'] }}</p>
      @endif
      <div class="flex flex-col sm:flex-row flex-wrap sm:items-center sm:justify-center">
        @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'relative group inline-block h-14 w-full sm:w-auto mb-3 sm:mb-0 sm:mr-4 px-7 py-4 text-center font-bold text-(--b-background) transition duration-200 overflow-hidden'])
        @if ($elements['secondary_button'])
        @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary inline-block h-14 px-7 py-4 text-center font-bold'])
        @endif
      </div>
    </div>
  </div>
</div>
