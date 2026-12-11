<div class="p-5 sm:p-10 overflow-x-clip">
  <div class="relative px-4">
    @if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
    <img src="{{ $backgroundUrl }}" alt="" class="absolute top-0 left-0 w-full h-full object-cover rounded-3xl" aria-hidden="true">
    <div class="absolute inset-0 bg-(--b-background)/70" aria-hidden="true"></div>
    @endif
    <div class="relative flex flex-col justify-center items-center h-full">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="inline-block justify-center text-center text-xl font-medium mb-7 tracking-tight">{{ $data['badge'] }}</span>
      @endif
      <h1 class="text-center text-6xl sm:text-9xl xl:text-9xl tracking-tight font-semibold mb-12 md:max-w-4xl mx-auto font-heading text-(--b-heading)">{{ $data['title'] }}</h1>
      @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary inline-flex justify-center items-center text-center h-20 p-5 font-semibold tracking-tight text-2xl'])
    </div>
  </div>
</div>
