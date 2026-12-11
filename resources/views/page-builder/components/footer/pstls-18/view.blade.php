<div class="overflow-x-clip">
  <div class="pt-24 pb-16 bg-(--b-heading) text-(--b-background)">
    <div class="container px-4 mx-auto">
      <div class="flex flex-wrap -mx-4 justify-between">
        <div class="w-full md:w-1/2 lg:w-1/4 px-4 mb-10 lg:mb-0">@if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
<img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-8 w-auto">
@else
<span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
@endif
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="leading-8 text-(--b-background)">{{ $data['subtitle'] }}</p>
          @endif
        </div>
        @if ($elements['items'] && filled($data['items']))
        @foreach ($data['items'] as $item)
        <div class="w-full md:w-1/2 lg:w-auto px-4 mb-10 lg:mb-0">
          <h5 class="text-xl font-bold mb-5 text-(--b-background)">{{ $item['text'] }}</h5>
          @if ($elements['menu'])
          <ul>
            @foreach ($pb->menu($data['menu']) as $link)
            <li class="mb-2"><a href="{{ $link['href'] ?? '#' }}" class="inline-block text-(--b-background) hover:text-(--b-background)" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
            @endforeach
            </ul>
          @endif
        </div>
        @endforeach
        @endif
        </div>
    </div>
  </div>
  <div class="py-16 bg-(--b-heading) text-(--b-background)">
    <div class="container px-4 mx-auto">
      <div class="flex flex-wrap -mx-4 justify-between">
        @if ($elements['copyright'] && filled($data['copyright']))
        <div class="w-full lg:w-auto px-4 mb-6 lg:mb-0">
          <p class="text-(--b-background)">{{ $data['copyright'] }}</p>
        </div>
        @endif
        @if ($elements['menu_4'])
        <div class="w-full lg:w-auto px-4 mb-6 lg:mb-0">
          <ul class="lg:flex justify-center">
            @foreach ($pb->menu($data['menu_4']) as $link)
            <li class="mb-4 lg:mb-0 lg:mr-12"><a href="{{ $link['href'] ?? '#' }}" class="inline-block font-bold text-(--b-background) hover:text-(--b-background)" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
            @endforeach
            </ul>
        </div>
        @endif
        @if ($elements['logos'] && filled($data['logos']))
        <div class="w-full lg:w-auto px-4">
          <div class="flex items-center lg:justify-end">@foreach ($data['logos'] as $item)
<span class="inline-block mr-4">@include('page-builder.partials.image', ['image' => $item['logo'], 'class' => '', 'placeholderClass' => 'h-8 w-28'])</span>
@endforeach</div>
        </div>
        @endif
      </div>
    </div>
  </div>
</div>
