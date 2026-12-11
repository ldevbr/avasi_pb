<div class="px-4 lg:px-10 overflow-x-clip">
  <div class="container px-4 mx-auto">
    <nav class="relative">
      <div class="flex justify-between items-center">
        @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
        <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-7">
        @else
        <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
        @endif
      </div>
    </nav>
  </div>
  <div class="max-w-sm">
    <nav class="relative flex flex-col py-8 w-full h-full bg-(--b-heading) border-r overflow-y-auto text-(--b-background)">
      @if ($elements['image'])
      <div class="flex items-center mb-16 pr-6">
        <span class="ml-16 mr-auto text-xl text-(--b-accent) font-semibold leading-none">
          @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'h-7', 'placeholderClass' => 'h-7 w-full'])
        </span>
      </div>
      @endif
      @if ($elements['menu'])
      <div>
        <ul>
          @foreach ($pb->menu($data['menu']) as $link)
          @continue (! $link['show_desktop'])
          <li class="mb-1"><a href="{{ $link['href'] ?? '#' }}" class="block pl-16 py-5 font-semibold text-(--b-accent) hover:bg-(--b-heading)/10 rounded-sm" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
          @endforeach
          </ul>
      </div>
      @endif
      <div class="mt-auto px-10">
        <div class="pt-6">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'block mb-2 py-4 text-center text-(--b-accent) font-semibold'])
          @if ($elements['secondary_button'])
          @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary block py-4 text-center leading-normal uppercase border-2 font-semibold'])
          @endif
        </div>
        @if ($elements['copyright'] && filled($data['copyright']))
        <p class="mt-6 mb-4 text-sm text-center text-(--b-accent)">
          <span>{{ $data['copyright'] }}</span>
        </p>
        @endif
      </div>
    </nav>
  </div>
</div>
