<div class="relative overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="max-w-6xl mx-auto p-12 relative">
      @if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
      <img src="{{ $backgroundUrl }}" alt="" class="absolute inset-0 size-full object-cover" aria-hidden="true">
      <div class="absolute inset-0 bg-(--b-background)/70" aria-hidden="true"></div>
      @endif
      <div class="flex flex-wrap -mx-4 items-center relative">
        <div class="w-full md:w-1/2 lg:w-4/12 px-4 mb-6 md:mb-10 lg:mb-0">
          <h2 class="text-3xl sm:text-4xl font-heading text-(--b-heading)">{{ $data['title'] }}</h2>
        </div>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <div class="w-full md:w-1/2 lg:w-5/12 px-4 mb-6 md:mb-10 lg:mb-0">
          <p class="leading-8">{{ $data['subtitle'] }}</p>
        </div>
        @endif
        <div class="w-full lg:w-3/12 px-4 text-center lg:text-right">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary inline-block w-full md:w-auto py-3 px-8 text-center font-bold'])</div>
      </div>
    </div>
  </div>
</div>
