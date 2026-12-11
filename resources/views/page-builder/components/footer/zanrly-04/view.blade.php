<div class="overflow-hidden overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="px-8 rounded-3xl">
      <div class="max-w-7xl mx-auto">
        <div class="flex flex-wrap -m-8 mb-8">
          <div class="w-full md:w-1/3 p-8">
            @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
            <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="mb-6">
            @else
            <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
            @endif
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <p class="text-xl font-bold">{{ $data['subtitle'] }}</p>
            @endif
          </div>
          @if ($elements['menu'])
          <div class="w-full md:w-1/3 p-8">
            <ul class="md:max-w-max ml-auto">
              @foreach ($pb->menu($data['menu']) as $link)
              <li class="mb-6"><a href="{{ $link['href'] ?? '#' }}" class="inline-block text-3xl text-(--b-text) hover:text-(--b-accent) font-black tracking-tight" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
              @endforeach
              </ul>
          </div>
          @endif
          @if ($elements['menu_2'])
          <div class="w-full md:w-1/3 p-8">
            <ul class="md:max-w-max ml-auto">
              @foreach ($pb->menu($data['menu_2']) as $link)
              <li class="mb-4"><a href="{{ $link['href'] ?? '#' }}" class="inline-block text-(--b-text) hover:text-(--b-text) font-medium" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
              @endforeach
              </ul>
          </div>
          @endif
        </div>
        <div class="flex flex-wrap items-center justify-between -m-4">
          <div class="w-auto p-4">
            <p class="font-bold">
              @if ($elements['copyright'] && filled($data['copyright']))
              <span>{{ $data['copyright'] }}</span>
              @endif
              @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'text-(--b-accent) hover:text-(--b-accent)'])
            </p>
          </div>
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
  </div>
</div>
