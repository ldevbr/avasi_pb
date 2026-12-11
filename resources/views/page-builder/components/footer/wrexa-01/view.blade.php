<div class="relative overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap items-center -mx-4 mb-28">
      <div class="w-full xl:w-2/3 px-4 mb-8 xl:mb-0">
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <h3 class="font-heading text-2xl sm:text-3xl text-(--b-heading) mb-4">{{ $data['subtitle'] }}</h3>
        @endif
        @if ($elements['extra_text'] && filled($data['extra_text']))
        <h2 class="font-heading text-4xl sm:text-5xl md:text-6xl text-(--b-heading)">{{ $data['extra_text'] }}</h2>
        @endif
      </div>
      <div class="w-full xl:w-auto px-4 xl:ml-auto">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary inline-block px-7 py-4 text-center font-medium border'])</div>
    </div>
    @if ($elements['items'] && filled($data['items']))
    <div class="flex flex-wrap -mx-4 -mb-8">
      @foreach ($data['items'] as $item)
      <div class="w-1/2 lg:w-1/3 xl:w-1/5 px-4 mb-8">
        <h4 class="text-(--b-heading) mb-5">{{ $item['text'] }}</h4>
        @if ($elements['menu'])
        <ul>
          @foreach ($pb->menu($data['menu']) as $link)
          <li class="mb-4"><a href="{{ $link['href'] ?? '#' }}" class="inline-block text-(--b-text) hover:text-(--b-text) font-light" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
          @endforeach
          </ul>
        @endif
      </div>
      @endforeach
      </div>
    @endif
    @if ($elements['menu_6'])
    <div class="mt-24 pb-16 -mb-4 border-b border-(--b-text)/20">@foreach ($pb->menu($data['menu_6']) as $link)
<a href="{{ $link['href'] ?? '#' }}" class="inline-block text-(--b-text) hover:text-(--b-text) font-light mb-4 mr-4" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a>
@endforeach</div>
    @endif
    <div class="flex items-center justify-end mt-10">
      @if ($elements['copyright'] && filled($data['copyright']))
      <span class="text-(--b-heading)">{{ $data['copyright'] }}</span>
      @endif
      @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
      <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="w-16 h-16">
      @else
      <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
      @endif
    </div>
  </div>
</div>
