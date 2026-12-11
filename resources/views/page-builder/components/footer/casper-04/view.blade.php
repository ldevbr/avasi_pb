<div class="relative overflow-hidden overflow-x-clip">
  @if ($elements['image'])
  @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'hidden sm:block absolute top-0 left-0 w-32 lg:w-auto mt-24 lg:mt-16 xl:mt-10 ml-12', 'placeholderClass' => 'hidden sm:block absolute top-0 left-0 w-32 lg:w-auto mt-24 lg:mt-16 xl:mt-10 ml-12 aspect-[4/3]'])
  @endif
  <div class="relative container mx-auto px-4">
    <div class="relative">
      <div class="text-center mb-20">
        @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
        <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="block">
        @else
        <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
        @endif
        @if ($elements['menu'])
        <ul class="md:flex justify-center -mx-4 xl:-mx-8 -mb-4">
          @foreach ($pb->menu($data['menu']) as $link)
          <li class="px-4 xl:px-8 mb-4"><a href="{{ $link['href'] ?? '#' }}" class="inline-block text-lg tracking-tight text-(--b-background) hover:text-(--b-accent)" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
          @endforeach
          </ul>
        @endif
      </div>
      <div class="pt-10 border-t border-(--b-text)/20">
        <div class="md:flex items-center justify-between">
          @if ($elements['copyright'] && filled($data['copyright']))
          <div class="mb-6 md:mb-0">
            <span class="text-(--b-text) tracking-tight">{{ $data['copyright'] }}</span>
          </div>
          @endif
          @if ($elements['menu_2'])
          <div>@foreach ($pb->menu($data['menu_2']) as $link)
<a href="{{ $link['href'] ?? '#' }}" class="inline-block mr-10 text-(--b-background) hover:underline tracking-tight" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a>
@endforeach</div>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
