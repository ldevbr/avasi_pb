<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap mb-12 lg:mb-20 -mx-3 text-center lg:text-left">
      <div class="w-full lg:w-1/5 px-3 mb-6 lg:mb-0">
        @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
        <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-10">
        @else
        <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
        @endif
      </div>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <div class="w-full lg:w-2/5 px-3 mb-8 lg:mb-0">
        <p class="max-w-md mx-auto lg:max-w-full lg:mx-0 lg:pr-32 lg:text-lg text-(--b-text) leading-relaxed">{{ $data['subtitle'] }}</p>
      </div>
      @endif
      @if ($elements['items'] && filled($data['items']))
      @foreach ($data['items'] as $item)
      <div class="w-full lg:w-1/5 px-3 mb-8 lg:mb-0">
        <p class="mb-2 lg:mb-4 lg:text-lg font-bold font-heading text-(--b-heading)">{{ $item['title'] }}</p>
        <p class="lg:text-lg text-(--b-text)">{{ $item['text'] }}</p>
      </div>
      @endforeach
      @endif
      </div>
    <div class="flex flex-col lg:flex-row items-center lg:justify-between">
      @if ($elements['copyright'] && filled($data['copyright']))
      <p class="text-xs text-(--b-text)">{{ $data['copyright'] }}</p>
      @endif
      @if ($elements['avatars'] && filled($data['avatars']))
      <div class="order-first lg:order-last -mx-2 mb-4 lg:mb-0">
        @foreach ($data['avatars'] as $item)
        <span class="inline-block px-2">
          @include('page-builder.partials.image', ['image' => $item['avatar'], 'class' => '', 'placeholderClass' => 'size-10 rounded-full'])
        </span>
        @endforeach
        </div>
      @endif
    </div>
  </div>
</div>
