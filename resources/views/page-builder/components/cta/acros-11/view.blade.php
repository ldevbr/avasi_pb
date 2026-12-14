<div class="relative overflow-x-clip">
  @if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
  <img src="{{ $backgroundUrl }}" alt="" class="absolute top-0 left-0 h-full w-full object-cover" aria-hidden="true">
  <div class="absolute inset-0 bg-(--b-background)/60" aria-hidden="true"></div>
  @endif
  <div class="pb-container relative">
    <div class="max-w-md sm:max-w-xl mx-auto md:mx-0">
      <h1 class="pb-title text-(--b-heading) mb-6">{{ $data['title'] }}</h1>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="pb-lead text-(--b-heading) mb-10">{{ $data['subtitle'] }}</p>
      @endif
      <div class="sm:flex items-center">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn w-full sm:w-auto mb-4 sm:mb-0 sm:mr-4'])
        @if ($elements['secondary_button'])
        @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary w-full sm:w-auto'])
        @endif
      </div>
    </div>
  </div>
</div>
