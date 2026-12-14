<div class="relative overflow-hidden overflow-x-clip">
  @if ($elements['image'])
  @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'hidden sm:block absolute top-0 left-0 w-32 mt-24 lg:mt-16 xl:mt-10 ml-12 h-full aspect-[4/3] max-h-[40rem]'])
  @endif
  <div class="pb-container relative">
    <div class="relative">
      <div class="text-center mb-20">
        @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
        <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="block h-8 w-auto max-w-44 object-contain">
        @else
        <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
        @endif
        @if ($elements['menu'])
        <ul class="md:flex justify-center -mx-4 xl:-mx-8 -mb-4">
          @foreach ($pb->menu($data['menu']) as $link)
          <li class="px-4 xl:px-8 mb-4"><a href="{{ $link['href'] ?? '#' }}" class="inline-block text-(--b-heading) hover:text-(--b-accent)" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
          @endforeach
          </ul>
        @endif
      </div>
      <div class="pt-10 border-t border-(--b-text)/20">
        <div class="md:flex items-center justify-between">
          @if ($elements['copyright'] && filled($data['copyright']))
          <div class="mb-6 md:mb-0">
            <span class="text-(--b-text)">{{ $data['copyright'] }}</span>
          </div>
          @endif
          @if ($elements['menu_2'])
          <div>@foreach ($pb->menu($data['menu_2']) as $link)
<a href="{{ $link['href'] ?? '#' }}" class="inline-block mr-10 text-(--b-heading) hover:underline" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a>
@endforeach</div>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
