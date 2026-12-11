<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap -mx-4 mb-10 justify-between">
      <div class="w-full md:w-1/5 px-4 mb-6 md:mb-0">@if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
<img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-8 w-auto">
@else
<span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
@endif</div>
      @if ($elements['menu'])
      <div class="w-full md:w-3/5 px-4 mb-6 md:mb-0">
        <ul class="md:flex items-center justify-center">
          @foreach ($pb->menu($data['menu']) as $link)
          <li class="mb-6 md:mb-0 md:mr-12"><a href="{{ $link['href'] ?? '#' }}" class="inline-block font-bold text-sm text-(--b-heading) hover:text-(--b-heading)" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
          @endforeach
          </ul>
      </div>
      @endif
      @if ($elements['logos'] && filled($data['logos']))
      <div class="w-full md:w-1/5 px-4">
        <div class="flex md:justify-end">@foreach ($data['logos'] as $item)
<span class="inline-block mr-4">@include('page-builder.partials.image', ['image' => $item['logo'], 'class' => '', 'placeholderClass' => 'h-8 w-28'])</span>
@endforeach</div>
      </div>
      @endif
    </div>
    @if ($elements['copyright'] && filled($data['copyright']))
    <p class="text-sm text-(--b-text) text-center">{{ $data['copyright'] }}</p>
    @endif
  </div>
</div>
