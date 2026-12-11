<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="py-24 flex flex-wrap -mx-4 items-center justify-between">
      <div class="w-full md:w-auto px-4 mb-6 md:mb-0">@if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
<img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-8 w-auto">
@else
<span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
@endif</div>
      @if ($elements['menu'])
      <div class="w-full md:w-2/3 px-4">
        <ul class="flex md:justify-end">
          @foreach ($pb->menu($data['menu']) as $link)
          <li class="mr-12"><a href="{{ $link['href'] ?? '#' }}" class="inline-block font-bold text-sm text-(--b-heading) hover:text-(--b-heading)" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
          @endforeach
          </ul>
      </div>
      @endif
    </div>
  </div>
  <div class="bg-(--b-heading) py-16 text-(--b-background)">
    <div class="container px-4 mx-auto">
      <div class="flex items-center justify-between">
        @if ($elements['copyright'] && filled($data['copyright']))
        <div>
          <p class="text-sm text-(--b-background)">{{ $data['copyright'] }}</p>
        </div>
        @endif
        @if ($elements['logos'] && filled($data['logos']))
        <div>@foreach ($data['logos'] as $item)
<span class="inline-block mr-4">@include('page-builder.partials.image', ['image' => $item['logo'], 'class' => '', 'placeholderClass' => 'h-8 w-28'])</span>
@endforeach</div>
        @endif
      </div>
    </div>
  </div>
</div>
