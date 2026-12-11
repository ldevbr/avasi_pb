<div class="overflow-x-clip">
  <div class="mb-12 py-12 px-6 md:p-20 border-b border-(--b-text)/20">
    <div class="container px-4 mx-auto">
      <div class="max-w-6xl mx-auto">
        <div class="flex flex-wrap -mx-4 items-center">
          <div class="w-full lg:w-1/3 px-4 mb-8 lg:mb-0">@if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
<img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-8 w-auto">
@else
<span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
@endif</div>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <div class="w-full lg:w-1/3 px-4 mb-8 lg:mb-0">
            <p class="text-(--b-heading)">{{ $data['subtitle'] }}</p>
          </div>
          @endif
          <div class="w-full lg:w-1/3 px-4 lg:text-right">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary inline-block px-14 py-3 text-center font-bold'])</div>
        </div>
      </div>
    </div>
  </div>
  @if ($elements['items'] && filled($data['items']))
  <div class="container px-4 mx-auto mb-12">
    <div class="flex flex-wrap -mx-4 -mb-10">
      @foreach ($data['items'] as $item)
      <div class="w-full md:w-1/2 lg:w-1/4 px-4 mb-10">
        <h5 class="text-xl font-bold mb-5 text-(--b-heading)">{{ $item['text'] }}</h5>
        @if ($elements['menu'])
        <ul>
          @foreach ($pb->menu($data['menu']) as $link)
          <li class="mb-2"><a href="{{ $link['href'] ?? '#' }}" class="inline-block text-(--b-heading) hover:text-(--b-heading)" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
          @endforeach
          </ul>
        @endif
      </div>
      @endforeach
      </div>
  </div>
  @endif
  @if ($elements['copyright'] && filled($data['copyright']))
  <div class="bg-(--b-surface) py-16 text-center">
    <div class="container px-4 mx-auto">
      <p class="text-sm text-(--b-text)">{{ $data['copyright'] }}</p>
    </div>
  </div>
  @endif
</div>
