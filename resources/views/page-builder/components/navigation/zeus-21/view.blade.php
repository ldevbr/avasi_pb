<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <nav class="relative">
      <div class="flex justify-between items-center">
        @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
        <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-7">
        @else
        <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
        @endif
        <div>
          <span>
            <svg class="inline-block text-(--b-heading) w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewbox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
            </svg>
          </span>
        </div>
      </div>
    </nav>
  </div>
  <div class="max-w-sm">
    <nav class="relative flex flex-col py-6 px-6 w-full h-full bg-(--b-heading) border-r overflow-y-auto text-(--b-background)">
      @if ($elements['image'])
      <div class="flex items-center mb-8">
        <span class="mr-auto text-2xl font-medium leading-none">
          @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'h-7', 'placeholderClass' => 'h-7 w-full'])
        </span>
      </div>
      @endif
      @if ($elements['menu'])
      <div>
        <ul>
          @foreach ($pb->menu($data['menu']) as $link)
          @continue (! $link['show_desktop'])
          <li class="mb-1"><a href="{{ $link['href'] ?? '#' }}" class="block p-4 text-sm font-medium text-(--b-background) hover:bg-(--b-heading) rounded-sm" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
          @endforeach
          </ul>
      </div>
      @endif
      <div class="mt-auto">
        <div class="pt-6">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary block mb-2 py-3 text-center text-sm leading-normal border font-medium'])
          @if ($elements['secondary_button'])
          @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn block py-3 text-center text-sm leading-normal font-medium'])
          @endif
        </div>
        @if ($elements['copyright'] && filled($data['copyright']))
        <p class="mt-6 mb-4 text-sm text-center text-(--b-background)">
          <span>{{ $data['copyright'] }}</span>
        </p>
        @endif
      </div>
    </nav>
  </div>
</div>
