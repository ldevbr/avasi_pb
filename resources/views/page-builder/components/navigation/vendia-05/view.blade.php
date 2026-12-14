<div class="overflow-x-clip">
  <div class="relative px-6 lg:px-16">
    <nav class="relative">
      <div class="flex justify-between items-center">
        @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
        <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-6 w-auto max-w-44 object-contain">
        @else
        <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
        @endif
        <ul class="hidden absolute top-1/2 left-1/2 transform -translate-y-1/2 -translate-x-1/2 lg:flex lg:w-auto lg:space-x-12">
          <li>
            <x-pb::button :pb="$pb" :button="$data['button']" class="pb-btn pb-btn-sm text-transparent bg-clip-text"><x-slot:after><span class="block transform rotate-180"><svg width="10" height="6" viewbox="0 0 10 6" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" d="M0.760632 5.43635C1.11188 5.78782 1.68138 5.78782 2.03263 5.43635L4.99438 2.47274L7.95614 5.43635C8.30739 5.78782 8.87688 5.78782 9.22813 5.43635C9.57938 5.08488 9.57938 4.51503 9.22813 4.16355L5.63038 0.563555C5.27913 0.212083 4.70964 0.212083 4.35838 0.563555L0.760632 4.16355C0.409379 4.51503 0.409379 5.08488 0.760632 5.43635Z" fill="currentColor"></path></svg></span></x-slot:after></x-pb::button>
          </li>
          @if ($elements['secondary_button'])
          <li>@include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-link inline-block'])</li>
          @endif
          @if ($elements['link'])
          <li>@include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'pb-link inline-block'])</li>
          @endif
          @if ($elements['link_2'])
          <li>@include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'pb-link inline-block'])</li>
          @endif
        </ul>
        @if ($elements['link_3'])
        <div class="hidden lg:block">@include('page-builder.partials.button', ['button' => $data['link_3'], 'class' => 'pb-btn-secondary pb-btn-sm'])</div>
        @endif
      @include('page-builder.partials.nav-toggle', ['menu' => $elements['menu'] ? $data['menu'] : null, 'button' => $data['button'] ?? null, 'class' => ''])
</div>
    </nav>
  </div>
</div>
