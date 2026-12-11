<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="relative bg-no-repeat bg-center bg-cover bg-fixed overflow-hidden rounded-4xl">
      @if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
      <img src="{{ $backgroundUrl }}" alt="" class="absolute inset-0 size-full object-cover" aria-hidden="true">
      <div class="absolute inset-0 bg-(--b-background)/60" aria-hidden="true"></div>
      @endif
      <div class="absolute top-0 left-0 w-full z-10 p-16 py-20 text-center overflow-y-auto h-full">
        <h2 class="mb-5 text-6xl md:text-8xl xl:text-9xl text-(--b-heading) font-bold tracking-px-n leading-none">{{ $data['title'] }}</h2>
        @if ($elements['items'] && filled($data['items']))
        @foreach ($data['items'] as $item)
        <p class="mb-36 text-lg text-(--b-heading) leading-normal max-w-lg mx-auto">{{ $item['text'] }}</p>
        @endforeach
        @endif
        <div class="flex flex-wrap items-center justify-center -m-5">
          @foreach ($data['logos'] as $item)
          <div class="w-auto p-5">
            @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => '', 'placeholderClass' => 'h-8 w-28'])
          </div>
          @endforeach
          </div>
      </div>
    </div>
  </div>
</div>
