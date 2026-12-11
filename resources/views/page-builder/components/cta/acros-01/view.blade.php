<div class="bg-no-repeat bg-center overflow-x-clip relative">
  @if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
  <img src="{{ $backgroundUrl }}" alt="" class="absolute inset-0 size-full object-cover" aria-hidden="true">
  <div class="absolute inset-0 bg-(--b-background)/60" aria-hidden="true"></div>
  @endif
  <div class="container px-4 mx-auto relative">
    <div class="max-w-3xl mx-auto text-center">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="text-sm font-semibold text-(--b-heading) uppercase">{{ $data['badge'] }}</span>
      @endif
      <h1 class="font-heading text-3xl sm:text-4xl text-(--b-heading) mt-2 mb-6">{{ $data['title'] }}</h1>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="max-w-2xl mx-auto text-lg leading-8 text-(--b-heading) mb-12">{{ $data['subtitle'] }}</p>
      @endif
      <div class="sm:flex items-center justify-center">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary inline-block w-full sm:w-auto py-4 px-6 mb-4 sm:mb-0 sm:mr-4 text-center font-heading font-medium text-base border'])
        @if ($elements['secondary_button'])
        @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary inline-block w-full sm:w-auto py-4 px-6 text-center font-heading font-medium text-base border'])
        @endif
      </div>
    </div>
  </div>
</div>
