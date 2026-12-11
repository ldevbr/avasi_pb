<div class="relative overflow-hidden overflow-x-clip">
  <div class="relative">
    <div class="relative container px-4 mx-auto text-center">
      <div class="relative max-w-4xl mx-auto mt-20">
        <div class="relative z-10 mb-20">
          @if ($elements['badge'] && filled($data['badge']))
          <span class="text-lg text-(--b-button-text) font-semibold tracking-widest uppercase">{{ $data['badge'] }}</span>
          @endif
          <h2 class="mt-8 mb-8 text-(--b-button-text) text-4xl lg:text-6xl font-bold uppercase">{{ $data['title'] }}</h2>
          @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-block w-full md:w-auto mb-2 md:mb-0 py-5 px-8 mr-6 text-sm font-bold uppercase'])
          @if ($elements['secondary_button'])
          @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary inline-block w-full md:w-auto py-5 px-8 text-sm font-bold uppercase border'])
          @endif
        </div>
        @if ($elements['note'] && filled($data['note']))
        <span class="relative z-10 flex justify-center items-center text-center text-(--b-button-text) hover:text-(--b-button-text)">{{ $data['note'] }}</span>
        @endif
        @if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
        <img src="{{ $backgroundUrl }}" alt="" class="hidden lg:block absolute inset-0 ml-16 -mt-60 h-screen w-full mx-auto object-cover clip-path-both" aria-hidden="true">
        <div class="absolute inset-0 bg-(--b-background)/60" aria-hidden="true"></div>
        @endif
      </div>
    </div>
  </div>
</div>
