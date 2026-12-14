<div class="bg-no-repeat bg-center bg-cover bg-fixed overflow-hidden overflow-x-clip relative">
  @if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
  <img src="{{ $backgroundUrl }}" alt="" class="absolute inset-0 size-full object-cover" aria-hidden="true">
  <div class="absolute inset-0 bg-(--b-background)/60" aria-hidden="true"></div>
  @endif
  <div class="relative">
    <div class="pb-container">
      <div class="text-center max-w-3xl mx-auto">
        @if ($elements['badge'] && filled($data['badge']))
        <p class="pb-eyebrow mb-9 text-(--b-heading)">{{ $data['badge'] }}</p>
        @endif
        <h2 class="pb-title mb-11 text-(--b-heading) text-center">{{ $data['title'] }}</h2>
        <div class="md:inline-block">
          @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn w-full shadow-2xl ease-in-out'])
        </div>
      </div>
    </div>
  </div>
</div>
