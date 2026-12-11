<div class="overflow-hidden overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="px-8 rounded-3xl">
      <div class="flex flex-col justify-center">
        @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
        <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-8 w-auto">
        @else
        <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
        @endif
        @if ($elements['menu'])
        <ul class="-m-6 mb-7 text-center">
          @foreach ($pb->menu($data['menu']) as $link)
          <li class="inline-flex p-6"><a href="{{ $link['href'] ?? '#' }}" class="inline-block text-(--b-text) hover:text-(--b-text) font-bold" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
          @endforeach
          </ul>
        @endif
        @if ($elements['images'] && filled($data['images']))
        <div class="flex flex-wrap justify-center -m-4 mb-12">
          @foreach ($data['images'] as $item)
          <div class="w-auto p-4">
            <span class="block">
              @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
            </span>
          </div>
          @endforeach
          </div>
        @endif
        <p class="text-center font-bold">
          @if ($elements['copyright'] && filled($data['copyright']))
          <span>{{ $data['copyright'] }}</span>
          @endif
          @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'text-(--b-accent) hover:text-(--b-accent)'])
        </p>
      </div>
    </div>
  </div>
</div>
