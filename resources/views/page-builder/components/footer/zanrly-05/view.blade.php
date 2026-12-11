<div class="overflow-hidden overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="py-16 px-8 mb-8 bg-(--b-background) rounded-3xl">
      <div class="max-w-7xl mx-auto">
        <div class="flex flex-wrap items-center justify-between -m-4">
          <div class="w-auto p-4">
            @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
            <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-8 w-auto">
            @else
            <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
            @endif
          </div>
          @if ($elements['menu'])
          <div class="w-auto p-4">
            <ul class="-m-6">
              @foreach ($pb->menu($data['menu']) as $link)
              <li class="inline-flex p-6"><a href="{{ $link['href'] ?? '#' }}" class="inline-block text-(--b-text) hover:text-(--b-text) font-bold" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
              @endforeach
              </ul>
          </div>
          @endif
          @if ($elements['images'] && filled($data['images']))
          <div class="w-auto p-4">
            <div class="flex flex-wrap -m-4">
              @foreach ($data['images'] as $item)
              <div class="w-auto p-4">
                <span class="block">
                  @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
                </span>
              </div>
              @endforeach
              </div>
          </div>
          @endif
        </div>
      </div>
    </div>
    <p class="text-center font-bold">
      @if ($elements['copyright'] && filled($data['copyright']))
      <span>{{ $data['copyright'] }}</span>
      @endif
      @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'text-(--b-accent) hover:text-(--b-accent)'])
    </p>
  </div>
</div>
