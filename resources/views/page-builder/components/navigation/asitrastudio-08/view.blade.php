<div class="relative overflow-x-clip">
  <nav>
    <div class="pb-container">
      <div class="relative flex h-24 items-center">
        @if ($elements['menu'])
        <div class="hidden xl:flex items-center">@foreach ($pb->menu($data['menu']) as $link)
@continue (! $link['show_desktop'])
<a href="{{ $link['href'] ?? '#' }}" class="pb-nav-link inline-block hover:underline mr-10" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a>
@endforeach</div>
        @endif
        @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
        <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-5 w-auto max-w-44 object-contain">
        @else
        <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
        @endif
        @if ($elements['image'])
        <span class="xl:hidden inline-block">
          @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'h-5 w-full'])
        </span>
        @endif
        <div class="hidden xl:flex ml-auto mr-12 items-center">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-link inline-block mr-10'])
          @if ($elements['secondary_button'])
          @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-link inline-block'])
          @endif
        </div>
        @if ($elements['link'])
        <x-pb::button :pb="$pb" :button="$data['link']" class="pb-btn-secondary pb-btn-sm group hidden xl:inline-flex"><x-slot:after><span class="group-hover:rotate-45 transform transition duration-100"><svg width="10" height="10" viewbox="0 0 10 10" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M9 1L1 9" stroke="currentColor" stroke-width="1.3" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path><path d="M9 8.33571V1H1.66429" stroke="currentColor" stroke-width="1.3" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path></svg></span></x-slot:after></x-pb::button>
        @endif
      </div>
    </div>
  </nav>
@include('page-builder.partials.nav-toggle', ['menu' => $elements['menu'] ? $data['menu'] : null, 'button' => $data['button'] ?? null, 'class' => 'xl:hidden'])
</div>
