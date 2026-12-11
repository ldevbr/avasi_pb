<div class="overflow-x-clip">
  <div class="flex flex-wrap items-center justify-between pb-5 px-8 -mx-2">
    @if ($elements['subtitle'] && filled($data['subtitle']))
    <div class="w-full md:w-1/2 px-2 mb-4 md:mb-0">
      <h2 class="text-lg font-semibold text-(--b-heading)">{{ $data['subtitle'] }}</h2>
    </div>
    @endif
    <div class="w-full md:w-1/2 px-2">
      <div class="flex flex-wrap justify-end -m-2">
        <div class="w-full md:w-auto p-2">
          @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary w-full px-4 py-2 text-sm font-medium border'])
        </div>
        @if ($elements['secondary_button'])
        <div class="w-full md:w-auto p-2">
          @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn w-full px-4 py-2 text-sm font-medium border'])
        </div>
        @endif
      </div>
    </div>
  </div>
  @if ($elements['menu'])
  <ul class="flex flex-wrap px-8 border-b border-(--b-text)/20">
    @foreach ($pb->menu($data['menu']) as $link)
    @continue (! $link['show_desktop'])
    <li><a href="{{ $link['href'] ?? '#' }}" class="block px-4 pb-4 text-sm font-medium text-(--b-text) hover:text-(--b-accent) border-b-2 border-transparent hover:border-(--b-accent)" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
    @endforeach
    </ul>
  @endif
</div>
