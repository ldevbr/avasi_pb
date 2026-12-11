<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap -mx-4">
      <div class="w-full lg:w-1/3 xl:w-1/2 px-4">
        @if ($elements['badge'] && filled($data['badge']))
        <span class="mb-9 block font-medium uppercase tracking-widest text-xs leading-4 text-(--b-text)">{{ $data['badge'] }}</span>
        @endif
        <h2 class="mb-16 font-heading font-medium text-9xl md:text-9xl xl:text-9xl leading-none text-(--b-heading)">{{ $data['title'] }}</h2>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="text-lg leading-6 mb-20 xl:mb-0 text-(--b-text)">{{ $data['subtitle'] }}</p>
        @endif
      </div>
      @if ($elements['items'] && filled($data['items']))
      <div class="w-full lg:w-2/3 xl:w-1/2 px-4">
        <div class="flex flex-wrap">
          @foreach ($data['items'] as $item)
          <div class="w-full md:w-2/5 px-1 mb-5">
            <div class="flex items-center py-4 px-4 bg-(--b-surface) rounded-full">
              <div class="flex items-center justify-center w-16 h-16 bg-(--b-background) rounded-4xl shadow-xs">
                @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'h-8', 'placeholderClass' => 'h-8 w-full'])
              </div>
              <p class="ml-6 font-heading font-medium text-2xl">{{ $item['text'] }}</p>
            </div>
          </div>
          @endforeach
          </div>
      </div>
      @endif
    </div>
  </div>
</div>
