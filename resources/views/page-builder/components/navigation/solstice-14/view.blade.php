<div class="overflow-hidden overflow-x-clip">
  <div>
    <div class="container px-4 mx-auto">
      <div class="flex items-center justify-between py-6">
        @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
        <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-8 w-auto">
        @else
        <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
        @endif
        <ul class="hidden lg:flex items-center gap-8">
          <li>
            <x-pb::button :pb="$pb" :button="$data['button']" class="flex items-center flex-wrap gap-2 group"><x-slot:after><div class="text-(--b-background) transition duration-200"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewbox="0 0 16 16" fill="none"><path d="M13 5.5L8 10.5L3 5.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg></div></x-slot:after></x-pb::button>
          </li>
          @if ($elements['secondary_button'])
          <li class="text-(--b-button-text) transition duration-200">@include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => ''])</li>
          @endif
          @if ($elements['link'])
          <li class="text-(--b-button-text) transition duration-200">@include('page-builder.partials.button', ['button' => $data['link'], 'class' => ''])</li>
          @endif
          @if ($elements['link_2'])
          <li>
            <x-pb::button :pb="$pb" :button="$data['link_2']" class="flex items-center flex-wrap gap-2 group"><x-slot:after><div class="text-(--b-background) transition duration-200"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewbox="0 0 16 16" fill="none"><path d="M13 5.5L8 10.5L3 5.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg></div></x-slot:after></x-pb::button>
          </li>
          @endif
        </ul>
        <div class="hidden lg:flex gap-4">
          @if ($elements['link_3'])
          @include('page-builder.partials.button', ['button' => $data['link_3'], 'class' => 'pb-btn py-3 px-5 text-sm font-semibold'])
          @endif
          @if ($elements['link_4'])
          @include('page-builder.partials.button', ['button' => $data['link_4'], 'class' => 'pb-btn-secondary py-3 px-5 border shadow-sm text-sm font-semibold'])
          @endif</div>
        <div class="lg:hidden">
          <span>
            <svg class="navbar-burger text-(--b-button-text)" width="51" height="51" viewbox="0 0 56 56" fill="none" xmlns="http://www.w3.org/2000/svg">
              <rect width="56" height="56" rx="28" fill="currentColor"></rect>
              <path d="M37 32H19M37 24H19" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
          </span>
        </div>
      </div>
    </div>
  </div>
</div>
