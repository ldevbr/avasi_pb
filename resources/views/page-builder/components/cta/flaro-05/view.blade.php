<div class="bg-no-repeat bg-center bg-cover bg-fixed overflow-hidden overflow-x-clip relative">
  @if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
  <img src="{{ $backgroundUrl }}" alt="" class="absolute inset-0 size-full object-cover" aria-hidden="true">
  <div class="absolute inset-0 bg-(--b-background)/60" aria-hidden="true"></div>
  @endif
  <div class="relative">
    <div class="container px-4 mx-auto">
      <div class="text-center max-w-3xl mx-auto">
        @if ($elements['badge'] && filled($data['badge']))
        <p class="mb-9 font-sans text-sm text-(--b-heading) font-semibold uppercase tracking-px">{{ $data['badge'] }}</p>
        @endif
        <h2 class="mb-11 text-6xl md:text-8xl xl:text-9xl text-(--b-heading) font-bold text-center tracking-px-n leading-none">{{ $data['title'] }}</h2>
        <div class="md:inline-block">
          @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn py-4 px-6 w-full font-semibold border shadow-2xl ease-in-out'])
        </div>
      </div>
    </div>
  </div>
</div>
