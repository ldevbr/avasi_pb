<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="pb-24">
      <div class="flex flex-wrap items-center justify-between -mx-4 mb-20">
        <div class="w-full md:w-auto px-4 mb-12 md:mb-0">
          @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
          <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-8 w-auto">
          @else
          <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
          @endif
        </div>
        <div class="w-full md:w-auto px-4">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-block px-7 py-4 text-center font-medium'])</div>
      </div>
      <div class="flex flex-wrap -mx-4">
        <div class="w-full xl:w-2/6 px-4 mb-16 xl:mb-0">
          <div class="max-w-md">
            @if ($elements['note'] && filled($data['note']))
            <h2 class="font-heading text-4xl mb-10 text-(--b-heading)">{{ $data['note'] }}</h2>
            @endif
            @if ($elements['extra_text'] && filled($data['extra_text']))
            <p class="font-light mb-6">{{ $data['extra_text'] }}</p>
            @endif
            @if ($elements['menu'])
            <div class="pb-8 border-b border-(--b-text)/20">@foreach ($pb->menu($data['menu']) as $link)
<a href="{{ $link['href'] ?? '#' }}" class="inline-block mr-6 text-(--b-accent) hover:text-(--b-accent)" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a>
@endforeach</div>
            @endif
            @if ($elements['menu_2'])
            <div class="mt-8">
              @foreach ($pb->menu($data['menu_2']) as $link)
              <a href="{{ $link['href'] ?? '#' }}" class="inline-flex mr-12 items-center" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a>
              @endforeach
              </div>
            @endif
          </div>
        </div>
        @if ($elements['items'] && filled($data['items']))
        @foreach ($data['items'] as $item)
        <div class="w-1/2 lg:w-1/4 xl:w-1/6 px-4 mb-8 lg:mb-0">
          <h4 class="mb-12 text-(--b-heading)">{{ $item['text'] }}</h4>
          @if ($elements['menu_3'])
          <ul>
            @foreach ($pb->menu($data['menu_3']) as $link)
            <li class="mb-4"><a href="{{ $link['href'] ?? '#' }}" class="inline-block text-(--b-heading) font-light" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
            @endforeach
            </ul>
          @endif
        </div>
        @endforeach
        @endif
        </div>
    </div>
  </div>
  <div class="py-12 bg-(--b-background)">
    <div class="container px-4 mx-auto">
      <div class="flex flex-wrap items-start justify-between -mx-4">
        <div class="w-full lg:w-2/3 xl:w-auto px-4 mb-8 2xl:mb-0">
          @if ($elements['copyright'] && filled($data['copyright']))
          <span class="text-sm font-light">{{ $data['copyright'] }}</span>
          @endif
          @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
          <p class="max-w-xl text-(--b-text) text-xs font-light mt-5">{{ $data['extra_text_2'] }}</p>
          @endif
        </div>
        <div class="w-full lg:w-1/3 xl:w-auto px-4">
          <div>
            @if ($elements['secondary_button'])
            @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'inline-block text-sm text-(--b-text) hover:text-(--b-text) font-light mr-4'])
            @endif
            @if ($elements['link'])
            @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'inline-block text-sm text-(--b-text) hover:text-(--b-text) font-light mr-4'])
            @endif
            @if ($elements['link_2'])
            @include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'inline-block text-sm text-(--b-text) hover:text-(--b-text) font-light mr-4'])
            @endif
            @if ($elements['link_3'])
            @include('page-builder.partials.button', ['button' => $data['link_3'], 'class' => 'inline-block text-sm text-(--b-text) hover:text-(--b-text) font-light'])
            @endif</div>
        </div>
      </div>
    </div>
  </div>
</div>
