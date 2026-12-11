<div class="relative overflow-x-clip">
  @if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
  <img src="{{ $backgroundUrl }}" alt="" class="absolute top-0 left-0 h-full w-full object-cover" aria-hidden="true">
  <div class="absolute inset-0 bg-(--b-background)/60" aria-hidden="true"></div>
  @endif
  <div class="relative container px-4 mx-auto">
    <div class="max-w-md sm:max-w-xl mx-auto md:mr-0">
      <h1 class="font-heading text-3xl sm:text-4xl text-(--b-heading) mb-6">{{ $data['title'] }}</h1>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="text-lg leading-8 text-(--b-heading) mb-10">{{ $data['subtitle'] }}</p>
      @endif
      <div class="sm:flex items-center">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-block w-full sm:w-auto py-4 px-6 mb-4 sm:mb-0 sm:mr-4 text-center font-heading font-medium text-base border'])
        @if ($elements['secondary_button'])
        @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary inline-block w-full sm:w-auto py-4 px-6 text-center font-heading font-medium text-base border'])
        @endif
      </div>
    </div>
  </div>
</div>
