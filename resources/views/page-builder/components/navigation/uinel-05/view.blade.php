<div class="text-(--b-text) font-heading font-medium relative overflow-x-clip">
  <nav class="flex justify-between px-6 lg:px-12">
    <div class="flex w-full items-center">
      @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
      <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-12 w-auto max-w-44 object-contain">
      @else
      <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
      @endif
      <ul class="hidden xl:flex px-4 ml-32">
        <li class="mr-16">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-link'])</li>
        @if ($elements['secondary_button'])
        <li class="mr-16">
          <x-pb::button :pb="$pb" :button="$data['secondary_button']" class="pb-link flex items-center"><x-slot:after><svg width="8" height="5" viewbox="0 0 8 5" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6.97291 0.193232C7.20854 -0.0644107 7.58938 -0.0644107 7.82328 0.193232C8.05804 0.450875 8.05978 0.867141 7.82328 1.12478L4.42529 4.80677C4.19053 5.06441 3.81056 5.06441 3.57406 4.80677L0.176073 1.12478C-0.0586909 0.868102 -0.0586909 0.450875 0.176073 0.193232C0.411706 -0.0644107 0.792544 -0.0644107 1.02644 0.193232L4.00098 3.21284L6.97291 0.193232Z" fill="currentColor"></path></svg></x-slot:after></x-pb::button>
        </li>
        @endif
        @if ($elements['link'])
        <li>@include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'pb-link'])</li>
        @endif
      </ul>
      <div class="hidden xl:flex items-center ml-auto">
        <span class="text-(--b-text) hover:text-(--b-text)">
          <svg width="20" height="23" viewbox="0 0 20 23" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M17.5219 18.016H2.70312V8.5933C2.70313 6.719 3.48375 4.92147 4.87328 3.59614C6.2628 2.27081 8.1474 1.52625 10.1125 1.52625C12.0776 1.52625 13.9622 2.27081 15.3517 3.59614C16.7412 4.92147 17.5219 6.719 17.5219 8.5933V18.016Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
            <path d="M1 18.0121H19" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
            <path d="M8.87891 22H10.8789" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
          </svg>
        </span>
        <div class="w-px h-8 bg-(--b-surface)/50 ml-9 mr-11"></div>
        @if ($elements['link_2'])
        @include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'pb-link flex items-center mr-12'])
        @endif
        @if ($elements['link_3'])
        @include('page-builder.partials.button', ['button' => $data['link_3'], 'class' => 'pb-btn-secondary pb-btn-sm'])
        @endif
      </div>
    </div>
    @include('page-builder.partials.nav-toggle', ['menu' => $elements['menu'] ? $data['menu'] : null, 'button' => $data['button'] ?? null, 'class' => ''])
</nav>
</div>
