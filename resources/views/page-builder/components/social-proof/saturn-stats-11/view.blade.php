<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="max-w-lg lg:max-w-7xl mx-auto">
      <div class="flex flex-wrap -mx-4 items-center">
        <div class="w-full lg:w-1/2 px-4 mb-16 lg:mb-0">
          <div>
            @if ($elements['badge'] && filled($data['badge']))
            <span class="inline-block py-1 px-3 mb-5 text-xs font-semibold text-(--b-accent) bg-(--b-accent)/10 rounded-full">{{ $data['badge'] }}</span>
            @endif
            <h1 class="font-heading text-4xl sm:text-6xl xl:text-7xl font-bold text-(--b-heading) mb-18">{{ $data['title'] }}</h1>
            @if ($elements['stats'] && filled($data['stats']))
            @foreach ($data['stats'] as $item)
            <div class="flex mb-14">
              <div class="flex mr-8 items-center justify-center w-20 h-20 rounded-full bg-(--b-accent)/10">
                @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
              </div>
              <div>
                <h5 class="text-6xl font-bold mb-2 text-(--b-heading)">{{ $item['value'] }}</h5>
                <span class="text-lg text-(--b-text)">{{ $item['label'] }}</span>
              </div>
            </div>
            @endforeach
            @endif
            </div>
        </div>
        @if ($elements['image'])
        <div class="w-full lg:w-1/2 px-4">
          <div class="relative">
            @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'relative block w-full max-w-lg ml-auto', 'placeholderClass' => 'relative block w-full max-w-lg ml-auto aspect-[4/3]'])
          </div>
        </div>
        @endif
      </div>
    </div>
  </div>
</div>
