<div class="relative overflow-hidden overflow-x-clip">
  <div class="relative container mx-auto px-4">
    @if ($elements['image'])
    @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'hidden sm:block absolute top-0 right-0 w-32 lg:w-auto -mr-10 lg:-mr-0 lg:-mt-20', 'placeholderClass' => 'hidden sm:block absolute top-0 right-0 w-32 lg:w-auto -mr-10 lg:-mr-0 lg:-mt-20 aspect-[4/3]'])
    @endif
    <div class="flex flex-wrap items-center -mx-4 mb-16">
      <div class="relative w-full md:w-1/2 px-4 mb-20 md:mb-0">
        <div class="max-w-lg">
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <h3 class="text-5xl font-medium text-(--b-background) mb-8">{{ $data['subtitle'] }}</h3>
          @endif
          @if ($elements['extra_text'] && filled($data['extra_text']))
          <p class="max-w-xs text-(--b-accent) tracking-tight">{{ $data['extra_text'] }}</p>
          @endif
        </div>
      </div>
      <div class="w-full md:w-1/2 px-4">
        <div>
          @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
          <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-8 w-auto">
          @else
          <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
          @endif
          @if ($elements['items'] && filled($data['items']))
          <div class="flex flex-wrap lg:flex-nowrap -mx-4">
            @foreach ($data['items'] as $item)
            <div class="w-auto mb-10 mr-10 xl:mr-24 px-4">
              <h4 class="text-xl font-medium tracking-tight text-(--b-background) mb-4">{{ $item['text'] }}</h4>
              @if ($elements['menu'])
              <ul>
                @foreach ($pb->menu($data['menu']) as $link)
                <li class="mb-4"><a href="{{ $link['href'] ?? '#' }}" class="inline-block text-(--b-background) hover:text-(--b-accent) tracking-tight" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
                @endforeach
                </ul>
              @endif
            </div>
            @endforeach
            </div>
          @endif
        </div>
      </div>
    </div>
    @if ($elements['copyright'] && filled($data['copyright']))
    <div class="pt-10 border-t border-(--b-text)/40 text-center">
      <span class="text-(--b-accent) tracking-tight">{{ $data['copyright'] }}</span>
    </div>
    @endif
  </div>
</div>
