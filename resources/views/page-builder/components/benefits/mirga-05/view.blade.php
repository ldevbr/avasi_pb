<div class="overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="mb-12 md:mb-20 max-w-5xl">
      <h1 class="relative text-6xl sm:text-9xl xl:text-9xl text-(--b-heading) font-semibold font-heading">{{ $data['title'] }}</h1>
    </div>
    @if ($elements['subtitle'] && filled($data['subtitle']))
    <h3 class="mb-8 text-4xl text-(--b-heading) font-semibold tracking-tight font-heading">{{ $data['subtitle'] }}</h3>
    @endif
    <div class="flex flex-wrap -m-3">
      @foreach ($data['benefits'] as $item)
      <div class="w-full md:w-1/2 xl:w-1/3 p-3">
        <div class="flex flex-col h-full justify-center p-10 bg-(--b-heading) rounded-4xl text-(--b-background)">
          <div class="flex flex-wrap items-center -m-3 mb-5">
            <div class="w-auto p-3">
              <div class="flex items-center justify-center w-16 h-16 bg-(--b-background) rounded-full">
                @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
              </div>
            </div>
            <div class="flex-1 p-3">
              <h4 class="text-4xl font-medium tracking-tight font-heading max-w-xs text-(--b-heading)">{{ $item['title'] }}</h4>
            </div>
          </div>
          <p class="text-(--b-background) font-medium tracking-tight max-w-sm">{{ $item['text'] }}</p>
        </div>
      </div>
      @endforeach
      @if ($elements['items'] && filled($data['items']))
      <div class="relative xl:top-20 w-full md:w-1/2 xl:w-1/3 p-3">
        @foreach ($data['items'] as $item)
        <div class="mb-6 p-10 bg-(--b-heading) rounded-4xl text-(--b-background)">
          <div class="flex flex-wrap items-center -m-3 mb-5">
            <div class="w-auto p-3">
              <div class="flex items-center justify-center w-16 h-16 bg-(--b-background) rounded-full">
                @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
              </div>
            </div>
            <div class="flex-1 p-3">
              <h4 class="text-4xl font-medium tracking-tight font-heading max-w-xs text-(--b-heading)">{{ $item['title'] }}</h4>
            </div>
          </div>
          <p class="text-(--b-background) font-medium tracking-tight max-w-sm">{{ $item['text'] }}</p>
        </div>
        @endforeach
        </div>
      @endif
      </div>
  </div>
</div>
