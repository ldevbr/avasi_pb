<div class="overflow-hidden overflow-x-clip">
  <nav class="relative px-10 xl:px-20">
    <div class="flex items-center justify-between">
      @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
      <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-10 w-auto max-w-44 object-contain">
      @else
      <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
      @endif
      @if ($elements['menu'])
      <div class="hidden xl:w-full xl:absolute xl:top-1/2 xl:left-1/2 xl:transform xl:-translate-y-1/2 xl:-translate-x-1/2 xl:flex items-center justify-center gap-14">
        <div class="flex gap-16">@foreach ($pb->menu($data['menu']) as $link)
@continue (! $link['show_desktop'])
<a href="{{ $link['href'] ?? '#' }}" class="pb-nav-link inline-block transition duration-200" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a>
@endforeach</div>
      </div>
      @endif
      @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary pb-btn-sm hidden xl:inline-flex bg-transparent'])
      @include('page-builder.partials.nav-toggle', ['menu' => $elements['menu'] ? $data['menu'] : null, 'button' => $data['button'] ?? null, 'class' => 'xl:hidden'])
</div>
  </nav>
</div>
