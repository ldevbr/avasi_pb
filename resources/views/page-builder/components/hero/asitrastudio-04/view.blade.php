<div class="relative overflow-x-clip">
  @if ($elements['image'])
  @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'hidden sm:block absolute top-1/2 left-0 w-28 sm:w-40 lg:w-auto transform -translate-y-1/2', 'placeholderClass' => 'hidden sm:block absolute top-1/2 left-0 w-28 sm:w-40 lg:w-auto transform -translate-y-1/2 aspect-[4/3]'])
  @endif
  <div class="relative container mx-auto px-4 pt-14 pb-64 lg:pb-28">
    <div class="relative max-w-sm md:max-w-xl xl:max-w-5xl mx-auto">
      <div class="text-center">
        <h1 class="font-heading text-6xl md:text-9xl xl:text-9xl tracking-tightest text-(--b-heading)">{{ $data['title'] }}</h1>
      </div>
    </div>
    <div class="max-w-sm mt-10 ml-auto text-right">
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <span class="block mb-1 text-xs">{{ $data['subtitle'] }}</span>
      @endif
      @if ($elements['extra_text'] && filled($data['extra_text']))
      <span class="block mb-3 text-xs">{{ $data['extra_text'] }}</span>
      @endif
      <p>
        @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
        <span class="block">{{ $data['extra_text_2'] }}</span>
        @endif
        @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
        <span class="block">{{ $data['extra_text_3'] }}</span>
        @endif
        @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
        <span class="block">{{ $data['extra_text_4'] }}</span>
        @endif
      </p>
    </div>
    <div class="absolute bottom-0 left-1/2 transform -translate-x-1/2">
      @if ($elements['image_2'])
      <div class="absolute top-0 right-0 -mt-24 w-40 h-40 mr-5 flex items-center justify-center">
        @include('page-builder.partials.image', ['image' => $data['image_2'], 'class' => 'relative w-full', 'placeholderClass' => 'relative w-full aspect-[4/3]'])
      </div>
      @endif
      @if ($elements['image_3'])
      @include('page-builder.partials.image', ['image' => $data['image_3'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
      @endif
    </div>
    @if ($elements['image_4'])
    @include('page-builder.partials.image', ['image' => $data['image_4'], 'class' => 'hidden md:block absolute top-0 right-0 w-40 lg:w-52 xl:w-auto mt-20 xl:mt-24', 'placeholderClass' => 'hidden md:block absolute top-0 right-0 w-40 lg:w-52 xl:w-auto mt-20 xl:mt-24 aspect-[4/3]'])
    @endif
  </div>
</div>
