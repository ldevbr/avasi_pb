<div class="relative overflow-hidden overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="relative mx-auto mb-12 pt-12 pb-64 sm:pb-40 lg:pb-12 border-b">
      <h1 class="font-heading text-6xl sm:text-9xl md:text-9xl xl:text-9xl tracking-tightest text-(--b-heading)">{{ $data['title'] }}</h1>
      <div class="absolute bottom-0 right-0 mb-10 max-w-sm ml-auto text-right">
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
    </div>
    <div class="flex flex-wrap -mx-3 align-items-end">
      <div class="w-full md:w-6/12 lg:w-7/12 px-3 relative">
        @if ($elements['image'])
        <div class="absolute top-0 right-0 w-44 h-44 mt-4 mr-5 flex items-center justify-center">
          @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'relative w-full', 'placeholderClass' => 'relative w-full aspect-[4/3]'])
        </div>
        @endif
        @if ($elements['image_2'])
        @include('page-builder.partials.image', ['image' => $data['image_2'], 'class' => 'block w-full h-64 lg:h-80 rounded-t-4xl object-cover', 'placeholderClass' => 'block w-full h-64 lg:h-80 rounded-t-4xl object-cover'])
        @endif
      </div>
      @if ($elements['images'] && filled($data['images']))
      <div class="hidden md:block md:w-6/12 lg:w-5/12 px-3">
        <div class="flex flex-wrap -mx-3">
          @foreach ($data['images'] as $item)
          <div class="w-5/12 px-3">
            @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'block w-full h-64 lg:h-80 rounded-t-4xl object-cover', 'placeholderClass' => 'block w-full h-64 lg:h-80 rounded-t-4xl object-cover'])
          </div>
          @endforeach
          </div>
      </div>
      @endif
    </div>
  </div>
</div>
