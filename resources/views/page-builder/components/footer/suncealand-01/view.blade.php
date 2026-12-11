<div class="overflow-hidden overflow-x-clip">
  <div class="px-4 md:px-16 mx-auto">
    <div class="flex flex-wrap justify-between items-center mb-16">
      <div class="w-full lg:w-auto mb-14 lg:mb-0">
        <div class="flex flex-wrap">
          <div class="w-full lg:w-auto">
            @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
            <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-8 w-auto">
            @else
            <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
            @endif
          </div>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <div class="w-full lg:w-auto lg:ml-8">
            <span class="text-(--b-text)">{{ $data['subtitle'] }}</span>
          </div>
          @endif
        </div>
      </div>
      <div class="w-full lg:w-auto">
        <span class="inline-block py-7 px-6 md:pl-8 md:pr-18 bg-(--b-surface) hover:bg-(--b-surface) rounded-3xl">
          <div class="flex flex-wrap md:flex-nowrap items-center">
            @if ($elements['image'])
            <div class="shrink-0 w-full md:w-auto mb-2 md:mb-0 md:mr-7">
              <div class="relative w-11 h-11">
                @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
              </div>
            </div>
            @endif
            <div class="w-full md:w-auto">
              @if ($elements['extra_text'] && filled($data['extra_text']))
              <h5 class="text-2xl font-medium text-(--b-heading)">{{ $data['extra_text'] }}</h5>
              @endif
              @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
              <p class="text-xs text-(--b-heading)">{{ $data['extra_text_2'] }}</p>
              @endif
            </div>
          </div>
        </span>
      </div>
    </div>
  </div>
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap -mx-4 -mb-10">
      @if ($elements['items'] && filled($data['items']))
      @foreach ($data['items'] as $item)
      <div class="w-full sm:w-1/2 md:w-1/3 lg:w-1/5 px-4 mb-10">
        <h4 class="font-medium text-(--b-heading) mb-4">{{ $item['text'] }}</h4>
        @if ($elements['menu'])
        <ul>
          @foreach ($pb->menu($data['menu']) as $link)
          <li class="mb-2"><a href="{{ $link['href'] ?? '#' }}" class="inline-block text-2xs text-(--b-heading) hover:text-(--b-heading)" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
          @endforeach
          </ul>
        @endif
      </div>
      @endforeach
      @endif
      <div class="w-full sm:w-1/2 md:w-1/3 lg:w-1/5 px-4 mb-10">
        @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
        <h4 class="font-medium text-(--b-heading) mb-4">{{ $data['extra_text_3'] }}</h4>
        @endif
        @if ($elements['menu_2'])
        <ul class="mb-12">
          @foreach ($pb->menu($data['menu_2']) as $link)
          <li class="mb-2"><a href="{{ $link['href'] ?? '#' }}" class="inline-block text-2xs text-(--b-heading) hover:text-(--b-heading)" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
          @endforeach
          </ul>
        @endif
        <div>
          @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
          <h4 class="font-medium text-(--b-heading) mb-4">{{ $data['extra_text_4'] }}</h4>
          @endif
          @if ($elements['menu_3'])
          <ul>
            @foreach ($pb->menu($data['menu_3']) as $link)
            <li class="mb-2"><a href="{{ $link['href'] ?? '#' }}" class="inline-block text-2xs text-(--b-heading) hover:text-(--b-heading)" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
            @endforeach
            </ul>
          @endif
        </div>
      </div>
      </div>
    <div class="mt-20 mb-4 pb-3 border-b border-(--b-text)/20">
      <div class="flex flex-wrap -mx-4 -mb-2">
        <div class="px-4 mb-2">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'inline-block text-xs text-(--b-heading) hover:text-(--b-heading)'])</div>
        @if ($elements['secondary_button'])
        <div class="px-4 mb-2">@include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'inline-block text-xs text-(--b-heading) hover:text-(--b-heading)'])</div>
        @endif
        @if ($elements['link'])
        <div class="px-4 mb-2">@include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'inline-block text-xs text-(--b-heading) hover:text-(--b-heading)'])</div>
        @endif
        @if ($elements['link_2'])
        <div class="px-4 mb-2">@include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'inline-block text-xs text-(--b-heading) hover:text-(--b-heading)'])</div>
        @endif
        @if ($elements['link_3'])
        <div class="px-4 mb-2">@include('page-builder.partials.button', ['button' => $data['link_3'], 'class' => 'inline-block text-xs text-(--b-heading) hover:text-(--b-heading)'])</div>
        @endif
      </div>
    </div>
    @if ($elements['copyright'] && filled($data['copyright']))
    <p class="text-xs text-(--b-heading)">{{ $data['copyright'] }}</p>
    @endif
  </div>
</div>
