<div class="relative overflow-hidden overflow-x-clip">
  <div class="relative py-10">
    <div class="container mx-auto px-4">
      <div class="text-center">
        <h1 class="font-heading text-6xl md:text-8xl xl:text-9xl font-semibold text-(--b-heading) tracking-tight">{{ $data['title'] }} <span class="-ml-4 bg-clip-text text-transparent bg-linear-to-br from-(--b-accent) via-(--b-background) to-(--b-accent)">{{ $data['title_highlight'] }}</span> {{ $data['title_end'] }}</h1>
      </div>
    </div>
  </div>
  @if ($elements['stats'] && filled($data['stats']))
  <div class="relative container mx-auto px-4">
    <div class="flex flex-wrap -mx-4">
      @foreach ($data['stats'] as $item)
      <div class="w-full lg:w-1/3 px-4 mb-8 lg:mb-0">
        <span class="group block max-w-md mx-auto lg:max-w-none bg-radial to-(--b-accent) from-(--b-background) rounded-3xl overflow-hidden">
          <div class="relative h-148 bg-(--b-surface)/0 transition duration-500">
            <div class="absolute top-0 left-0 w-full h-full flex items-center justify-center">
              @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'h-96 transform group-hover:scale-105 transition duration-300', 'placeholderClass' => 'h-96 transform group-hover:scale-105 transition duration-300 w-full'])
            </div>
            <div class="relative flex flex-col p-10 h-full">
              <span class="block text-5xl text-(--b-heading) font-medium">{{ $item['value'] }}</span>
              <span class="block mt-auto text-4xl text-(--b-heading)">{{ $item['label'] }}</span>
              <span class="block text-4xl text-(--b-heading)">{{ $item['extra_text'] }}</span>
            </div>
          </div>
        </span>
      </div>
      @endforeach
      </div>
  </div>
  @endif
</div>
