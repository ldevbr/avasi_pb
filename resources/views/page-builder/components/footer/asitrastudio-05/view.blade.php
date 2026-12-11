<div class="overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="max-w-2xl mx-auto mb-14 text-center">
      @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
      <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-8 w-auto">
      @else
      <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
      @endif
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <h3 class="text-3xl sm:text-4xl text-(--b-heading) tracking-tight mb-8">{{ $data['subtitle'] }}</h3>
      @endif
      @if ($elements['extra_text'] && filled($data['extra_text']))
      <div class="max-w-sm mx-auto mb-8">
        <p class="text-lg text-(--b-text)">{{ $data['extra_text'] }}</p>
      </div>
      @endif
      @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary inline-block py-5 px-8 text-center leading-none font-medium'])
    </div>
    <div class="max-w-lg mx-auto lg:max-w-none">
      <ul class="flex flex-wrap items-center justify-center -mx-4 -mb-3">
        @if ($elements['secondary_button'])
        <li class="px-4 mb-3">@include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'inline-block text-(--b-heading) hover:text-(--b-text)'])</li>
        @endif
        @if ($elements['link'])
        <li class="px-4 mb-3">@include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'inline-block text-(--b-heading) hover:text-(--b-text)'])</li>
        @endif
        @if ($elements['link_2'])
        <li class="px-4 mb-3">@include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'inline-block text-(--b-heading) hover:text-(--b-text)'])</li>
        @endif
        @if ($elements['link_3'])
        <li class="px-4 mb-3">@include('page-builder.partials.button', ['button' => $data['link_3'], 'class' => 'inline-block text-(--b-heading) hover:text-(--b-text)'])</li>
        @endif
        <li class="px-4 mb-3">
          <span class="inline-block text-(--b-heading) hover:text-(--b-text)">
            @if ($elements['note'] && filled($data['note']))
            <span class="mr-2">{{ $data['note'] }}</span>
            @endif
            @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
            <span class="inline-block px-2 py-1 text-xs bg-(--b-accent) text-(--b-button-text) uppercase rounded-full">{{ $data['extra_text_2'] }}</span>
            @endif
          </span>
        </li>
        @if ($elements['link_4'])
        <li class="px-4 mb-3">@include('page-builder.partials.button', ['button' => $data['link_4'], 'class' => 'inline-block text-(--b-heading) hover:text-(--b-text)'])</li>
        @endif
        @if ($elements['link_5'])
        <li class="px-4 mb-3">@include('page-builder.partials.button', ['button' => $data['link_5'], 'class' => 'inline-block text-(--b-heading) hover:text-(--b-text)'])</li>
        @endif
        @if ($elements['link_6'])
        <li class="px-4 mb-3">@include('page-builder.partials.button', ['button' => $data['link_6'], 'class' => 'inline-block text-(--b-heading) hover:text-(--b-text)'])</li>
        @endif
      </ul>
      @if ($elements['menu'])
      <ul class="sm:flex mt-10 items-center justify-center -mb-4">
        @foreach ($pb->menu($data['menu']) as $link)
        <li class="mr-10 mb-4">
          <a href="{{ $link['href'] ?? '#' }}" class="inline-flex items-center font-medium text-(--b-heading) hover:text-(--b-text)" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a>
        </li>
        @endforeach
        </ul>
      @endif
      <div class="flex flex-wrap -mx-4 mt-16">
        @if ($elements['copyright'] && filled($data['copyright']))
        <div class="w-full sm:w-1/2 px-4 mb-6 md:mb-0">
          <span class="text-sm font-medium text-(--b-text)">{{ $data['copyright'] }}</span>
        </div>
        @endif
        @if ($elements['menu_2'])
        <div class="w-full sm:w-1/2 px-4 md:text-right -mb-2">@foreach ($pb->menu($data['menu_2']) as $link)
<a href="{{ $link['href'] ?? '#' }}" class="inline-block text-sm mb-2 mr-12 font-medium text-(--b-text) hover:text-(--b-text)" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a>
@endforeach</div>
        @endif
      </div>
    </div>
  </div>
</div>
