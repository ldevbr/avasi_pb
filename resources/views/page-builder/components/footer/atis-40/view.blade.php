<div class="overflow-x-clip">
  <div class="flex w-full">
    <div class="w-1/3 flex">
      <div class="w-1/3 py-1 bg-(--b-accent)"></div>
      <div class="w-1/3 py-1 bg-(--b-accent)"></div>
      <div class="w-1/3 py-1 bg-(--b-accent)"></div>
    </div>
    <div class="w-1/3 flex">
      <div class="w-1/3 py-1 bg-(--b-accent)"></div>
      <div class="w-1/3 py-1 bg-(--b-accent)"></div>
      <div class="w-1/3 py-1 bg-(--b-accent)"></div>
    </div>
    <div class="w-1/3 flex">
      <div class="w-1/3 py-1 bg-(--b-accent)"></div>
      <div class="w-1/3 py-1 bg-(--b-accent)"></div>
      <div class="w-1/3 py-1 bg-(--b-accent)"></div>
    </div>
  </div>
  <div class="container mx-auto px-4">
    <div class="pt-10 pb-12">
      <div class="relative lg:pb-8 mb-8 flex flex-wrap lg:border-b lg:border-(--b-text)/20">
        @if ($elements['copyright'] && filled($data['copyright']))
        <p class="w-full lg:w-auto text-(--b-text) text-sm text-center lg:text-left order-last lg:order-first">{{ $data['copyright'] }}</p>
        @endif
        @if ($elements['menu'])
        <div class="lg:absolute lg:left-1/2 lg:transform lg:-translate-x-1/2 mb-6 lg:mb-0 mx-auto">@foreach ($pb->menu($data['menu']) as $link)
<a href="{{ $link['href'] ?? '#' }}" class="mr-6 text-sm hover:text-(--b-text)" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a>
@endforeach</div>
        @endif
        <div class="mb-12 lg:mb-0 lg:ml-auto w-full lg:w-auto order-first lg:order-last text-center lg:text-left">
          @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
          <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="inline-block h-12 lg:h-6">
          @else
          <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
          @endif
        </div>
      </div>
      @if ($elements['avatars'] && filled($data['avatars']))
      <div class="flex justify-center">
        @foreach ($data['avatars'] as $item)
        <span class="inline-block w-10 mr-2 p-2 bg-(--b-background) hover:bg-(--b-surface) rounded-sm">
          @include('page-builder.partials.image', ['image' => $item['avatar'], 'class' => 'mx-auto', 'placeholderClass' => 'mx-auto size-10 rounded-full'])
        </span>
        @endforeach
        </div>
      @endif
    </div>
  </div>
</div>
