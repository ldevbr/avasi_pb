<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-col lg:flex-row flex-wrap items-center justify-center lg:justify-between">
      <div class="flex flex-col lg:flex-row mb-8 lg:mb-0">
        @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
        <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-10">
        @else
        <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
        @endif
        @if ($elements['menu'])
        <ul class="flex lg:flex-row items-center space-x-12">
          @foreach ($pb->menu($data['menu']) as $link)
          <li><a href="{{ $link['href'] ?? '#' }}" class="text-lg font-bold font-heading hover:text-(--b-text)" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
          @endforeach
          </ul>
        @endif
      </div>
      <div class="lg:flex lg:flex-wrap lg:items-center">
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <span class="block mb-6 lg:mb-0 lg:mr-12 text-center lg:text-left text-(--b-text)">{{ $data['subtitle'] }}</span>
        @endif
        @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-block py-4 px-8 text-xs leading-none font-semibold'])
      </div>
    </div>
  </div>
</div>
