<div class="relative overflow-hidden">
  <div class="relative">
    <div class="container mx-auto px-4">
      <div class="pt-16 pb-8 xl:pb-4 text-center">
        <div class="relative z-10 inline-block">
          <h1 class="relative font-heading text-(--b-heading) text-5xl sm:text-7xl sm:text-8xl xl:text-9xl font-semibold">{{ $data['title'] }}</h1>
        </div>
      </div>
    </div>
    <div class="flex flex-wrap">
      @if ($elements['items'] && filled($data['items']))
      @foreach ($data['items'] as $item)
      <div class="w-full md:w-1/3">
        <span class="group block bg-radial to-(--b-accent) from-(--b-heading)">
          <div class="relative h-112 md:h-148 bg-(--b-heading)/0 transition duration-500">
            <div class="absolute top-0 left-0 w-full h-full flex items-center justify-center">
              @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'h-64 lg:h-96 transform group-hover:scale-105 transition duration-300', 'placeholderClass' => 'h-64 lg:h-96 transform group-hover:scale-105 transition duration-300 w-full'])
            </div>
            <div class="relative flex flex-col p-10 h-full">{{ $item['text'] }}</div>
          </div>
        </span>
      </div>
      @endforeach
      @endif
      @if ($elements['items_2'] && filled($data['items_2']))
      <div class="w-full md:w-1/3">
        @foreach ($data['items_2'] as $item)
        <span class="group block bg-radial to-(--b-accent) from-(--b-accent)">
          <div class="relative h-74 bg-(--b-accent)/0 transition duration-500">
            <div class="absolute top-0 left-0 w-full h-full flex items-center justify-center">
              @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'h-52 lg:h-64 transform group-hover:scale-105 transition duration-300', 'placeholderClass' => 'h-52 lg:h-64 transform group-hover:scale-105 transition duration-300 w-full'])
            </div>
            <div class="relative flex flex-col p-10 h-full">{{ $item['title'] }}</div>
          </div>
        </span>
        @endforeach
        </div>
      @endif
      </div>
  </div>
</div>
