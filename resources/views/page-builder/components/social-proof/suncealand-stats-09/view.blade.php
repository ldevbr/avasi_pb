<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="text-center mb-32">
      <h1 class="text-6xl sm:text-7xl font-heading font-semibold text-(--b-heading)">{{ $data['title'] }}</h1>
    </div>
    <div class="flex flex-wrap -mx-4">
      @if ($elements['image'])
      <div class="w-full lg:w-1/2 px-4 mb-20 lg:mb-0">
        @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'mx-auto h-96 md:h-135 lg:h-auto', 'placeholderClass' => 'mx-auto h-96 md:h-135 lg:h-auto w-full'])
      </div>
      @endif
      <div class="w-full lg:w-1/2 px-4">
        <div class="max-w-xl mx-auto">
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="text-xl mb-20">{{ $data['subtitle'] }}</p>
          @endif
          <div class="flex flex-wrap items-center px-12 py-14 mb-5 bg-(--b-background) rounded-2xl">
            @if ($elements['extra_text'] && filled($data['extra_text']))
            <div class="w-full xl:w-1/3 mb-8">
              <div class="relative -mt-8">
                <h4 class="relative z-10 text-7xl md:text-9xl font-heading font-medium text-(--b-heading)">{{ $data['extra_text'] }}</h4>
              </div>
            </div>
            @endif
            @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
            <div class="w-full xl:w-2/3">
              <p class="max-w-xs text-xl">{{ $data['extra_text_2'] }}</p>
            </div>
            @endif
          </div>
          @if ($elements['stats'] && filled($data['stats']))
          @foreach ($data['stats'] as $item)
          <div class="flex flex-wrap items-center px-12 py-14 mb-5 bg-(--b-background) rounded-2xl">
            <div class="w-full xl:w-1/3 mb-8">
              <div class="relative -mt-8">
                <h4 class="relative z-10 font-heading font-medium text-(--b-heading)">{{ $item['value'] }}</h4>
              </div>
            </div>
            <div class="w-full xl:w-2/3">
              <p class="max-w-xs text-xl">{{ $item['label'] }}</p>
            </div>
          </div>
          @endforeach
          @endif
          </div>
      </div>
    </div>
  </div>
</div>
