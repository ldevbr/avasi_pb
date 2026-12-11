<div class="overflow-x-clip">
  <nav class="flex justify-between items-center bg-(--b-background) py-6 px-10 relative">
    @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
    <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-8">
    @else
    <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
    @endif
    @if ($elements['menu'])
    <ul class="hidden xl:flex">
      @foreach ($pb->menu($data['menu']) as $link)
      @continue (! $link['show_desktop'])
      <li><a href="{{ $link['href'] ?? '#' }}" class="text-lg mr-10 2xl:mr-16 font-extrabold hover:text-(--b-accent)" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
      @endforeach
      </ul>
    @endif
    <div class="xl:hidden">
      @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'focus:outline-hidden text-(--b-accent) hover:text-(--b-accent)'])
    </div>
    @if ($elements['image'])
    <ul class="hidden xl:block absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2">
      <span class="text-lg font-bold">
        @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'h-8', 'placeholderClass' => 'h-8 w-full'])
      </span>
    </ul>
    @endif
    <div class="hidden xl:flex items-center">
      @if ($elements['secondary_button'])
      @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'inline-block mr-6 text-lg font-extrabold hover:text-(--b-accent)'])
      @endif
      @if ($elements['link'])
      @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'pb-btn inline-block py-4 px-6 text-center leading-6 text-lg font-extrabold border-3 shadow-sm'])
      @endif</div>
  </nav>
  <div class="hidden relative z-50">
  </div>
</div>
