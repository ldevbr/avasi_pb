<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="px-8 bg-no-repeat bg-center rounded-md relative">
      @if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
      <img src="{{ $backgroundUrl }}" alt="" class="absolute inset-0 size-full object-cover" aria-hidden="true">
      <div class="absolute inset-0 bg-(--b-background)/60" aria-hidden="true"></div>
      @endif
      <div class="max-w-lg mx-auto text-center relative">
        <h1 class="pb-title text-(--b-heading) mb-6">{{ $data['title'] }}</h1>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="pb-lead text-(--b-heading) mb-10">{{ $data['subtitle'] }}</p>
        @endif
        <div class="sm:flex items-center justify-center">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary w-full sm:w-auto mb-4 sm:mb-0 sm:mr-4'])
          @if ($elements['secondary_button'])
          @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary w-full sm:w-auto'])
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
