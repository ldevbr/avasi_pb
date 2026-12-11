<div class="overflow-hidden overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="max-w-4xl mx-auto">
      <div class="max-w-md mb-20">
        <h2 class="mb-6 font-heading font-bold text-5xl sm:text-6xl text-(--b-heading)">{{ $data['title'] }}</h2>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="text-(--b-text)">{{ $data['subtitle'] }}</p>
        @endif
      </div>
      <div class="flex flex-wrap -m-3">
        @foreach ($data['benefits'] as $item)
        <div class="w-full md:w-1/2 p-3">
          <div class="h-full p-10 bg-gradient-gray rounded-2xl">
            <div class="flex flex-wrap items-center mb-32">
              <div class="w-auto p-2"></div>
              <div class="w-auto p-2">
                <p class="font-semibold text-(--b-heading) text-lg">{{ $item['title'] }}</p>
              </div>
            </div>
            <h3 class="font-heading font-semibold text-(--b-heading) text-3xl">{{ $item['text'] }}</h3>
          </div>
        </div>
        @endforeach
        @if ($elements['image'])
        <div class="w-full md:w-1/2 p-3">
          <div class="h-full p-8 bg-gradient-green rounded-2xl">@include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'relative top-12 mx-auto transform hover:scale-110 transition ease-in-out duration-500 w-full', 'placeholderClass' => 'relative top-12 mx-auto transform hover:scale-110 transition ease-in-out duration-500 w-full aspect-[4/3]'])</div>
        </div>
        @endif
        @if ($elements['stats'] && filled($data['stats']))
        <div class="w-full md:w-1/2 p-3">
          <div class="h-full p-16 bg-gradient-green rounded-2xl">
            <div class="flex flex-wrap justify-center items-center h-full">
              <div class="group w-full">
                @foreach ($data['stats'] as $item)
                <div class="relative z-10 transform group-hover:-translate-y-6 group-hover:-translate-x-6 pr-7 transition ease-in-out duration-500">
                  <div class="relative z-10 p-5 text-center bg-(--b-background) rounded-10 shadow-2xl">
                    <p class="mb-3 text-3xl font-bold text-(--b-heading)">{{ $item['value'] }}</p>
                    <p class="mb-3 text-xs font-bold text-(--b-heading)">{{ $item['label'] }}</p>
                    <p class="text-xs text-(--b-text)">{{ $item['extra_text'] }}</p>
                  </div>
                </div>
                @endforeach
                </div>
            </div>
          </div>
        </div>
        @endif
        </div>
    </div>
  </div>
</div>
