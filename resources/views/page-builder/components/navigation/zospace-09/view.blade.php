<div class="px-4 lg:px-10 overflow-x-clip">
  <nav class="relative flex justify-between items-center">
    @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
    <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-7">
    @else
    <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
    @endif
    @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'flex items-center p-3 hover:bg-(--b-surface) text-(--b-heading) rounded-sm'])
  </nav>
  <div class="max-w-sm">
    <nav class="relative flex flex-col py-8 w-full h-full bg-(--b-heading) overflow-y-auto text-(--b-background)">
      @if ($elements['image'])
      <div class="flex items-center mb-16 pr-6">
        <span class="ml-10 text-2xl text-(--b-background) font-bold">
          @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'h-7', 'placeholderClass' => 'h-7 w-full'])
        </span>
      </div>
      @endif
      @if ($elements['menu'])
      <div>
        <ul>
          @foreach ($pb->menu($data['menu']) as $link)
          @continue (! $link['show_desktop'])
          <li class="mb-1 px-10"><a href="{{ $link['href'] ?? '#' }}" class="block pl-8 py-4 text-xl text-(--b-background) hover:bg-(--b-surface) rounded-xl" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
          @endforeach
          </ul>
      </div>
      @endif
      <div class="mt-auto px-10">
        <div class="pt-6">
          @if ($elements['secondary_button'])
          @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary block mb-4 py-4 px-12 text-center font-bold border'])
          @endif
          @if ($elements['link'])
          @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'pb-btn block py-4 px-12 text-center font-bold'])
          @endif</div>
        @if ($elements['copyright'] && filled($data['copyright']))
        <p class="mt-6 mb-4 text-lg text-center text-(--b-background)">
          <span>{{ $data['copyright'] }}</span>
        </p>
        @endif
      </div>
    </nav>
  </div>
</div>
