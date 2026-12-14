<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="flex items-center justify-between">
      <div class="flex items-center gap-10">
        @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
        <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-8 w-auto max-w-44 object-contain">
        @else
        <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
        @endif
        <ul class="hidden lg:flex items-center gap-8">
          <li>
            <x-pb::button :pb="$pb" :button="$data['button']" class="pb-link flex items-center flex-wrap gap-2 group"><x-slot:after><div class="text-(--b-heading) transition duration-200"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewbox="0 0 16 16" fill="none"><path d="M13 5.5L8 10.5L3 5.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg></div></x-slot:after></x-pb::button>
          </li>
          @if ($elements['secondary_button'])
          <li class="text-(--b-heading) transition duration-200">@include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-link'])</li>
          @endif
          @if ($elements['link'])
          <li class="text-(--b-heading) transition duration-200">@include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'pb-link'])</li>
          @endif
          @if ($elements['link_2'])
          <li>
            <x-pb::button :pb="$pb" :button="$data['link_2']" class="pb-link flex items-center flex-wrap gap-2 group"><x-slot:after><div class="text-(--b-heading) transition duration-200"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewbox="0 0 16 16" fill="none"><path d="M13 5.5L8 10.5L3 5.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg></div></x-slot:after></x-pb::button>
          </li>
          @endif
        </ul>
      </div>
      <div class="hidden lg:flex gap-4">
        @if ($elements['link_3'])
        @include('page-builder.partials.button', ['button' => $data['link_3'], 'class' => 'pb-btn pb-btn-sm shadow-sm'])
        @endif
        @if ($elements['link_4'])
        @include('page-builder.partials.button', ['button' => $data['link_4'], 'class' => 'pb-btn pb-btn-sm shadow-sm'])
        @endif</div>
      <div class="lg:hidden">
        <span>
          </span>
      </div>
    @include('page-builder.partials.nav-toggle', ['menu' => $elements['menu'] ? $data['menu'] : null, 'button' => $data['button'] ?? null, 'class' => ''])
</div>
  </div>
</div>
