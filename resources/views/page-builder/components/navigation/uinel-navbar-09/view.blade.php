<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap items-center justify-between -mx-4 mb-14 lg:mb-8">
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <div class="w-full md:w-auto px-4 mb-8 md:mb-0 grow">
        <h2 class="text-(--b-heading)">{{ $data['subtitle'] }}</h2>
      </div>
      @endif
      <div class="w-full md:w-auto px-4">
        <div class="flex items-center">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn pb-btn-sm mr-4'])
          @if ($elements['secondary_button'])
          @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn pb-btn-sm'])
          @endif
        </div>
      </div>
    @include('page-builder.partials.nav-toggle', ['menu' => $elements['menu'] ? $data['menu'] : null, 'button' => $data['button'] ?? null, 'class' => 'lg:hidden'])
</div>
    @if ($elements['menu'])
    <div class="xl:w-4/5 border-t border-(--b-text)/20">
      <ul class="relative flex flex-wrap items-center">
        @foreach ($pb->menu($data['menu']) as $link)
        @continue (! $link['show_desktop'])
        <li class="relative w-1/2 sm:w-auto sm:pr-16 md:pr-28 border-t-2 border-(--b-accent)"><a href="{{ $link['href'] ?? '#' }}" class="pb-nav-link inline-block" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
        @endforeach
        </ul>
    </div>
    @endif
  </div>
</div>
