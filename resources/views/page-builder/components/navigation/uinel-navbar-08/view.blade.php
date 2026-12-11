<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap items-center justify-between -mx-4">
      <div class="w-full md:w-auto px-4 mb-14 md:mb-0">
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <h2 class="mb-4 text-7xl md:text-8xl font-heading font-bold leading-relaxed text-(--b-heading)">{{ $data['subtitle'] }}</h2>
        @endif
        <ul class="flex flex-wrap items-center">
          <li class="mr-6">
            <x-pb::button :pb="$pb" :button="$data['button']" class="flex items-center text-sm font-medium text-(--b-text) hover:text-(--b-text)"><x-slot:after><svg class="ml-6" width="4" height="7" viewbox="0 0 4 7" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.150291 0.898704C-0.0500975 0.692525 -0.0500975 0.359292 0.150291 0.154634C0.35068 -0.0507836 0.674443 -0.0523053 0.874831 0.154634L3.7386 3.12787C3.93899 3.33329 3.93899 3.66576 3.7386 3.8727L0.874832 6.84594C0.675191 7.05135 0.35068 7.05135 0.150292 6.84594C-0.0500972 6.63976 -0.0500972 6.30652 0.150292 6.10187L2.49888 3.49914L0.150291 0.898704Z" fill="currentColor"></path></svg></x-slot:after></x-pb::button>
          </li>
          @if ($elements['secondary_button'])
          <li class="mr-6">
            <x-pb::button :pb="$pb" :button="$data['secondary_button']" class="flex items-center text-sm font-medium text-(--b-text) hover:text-(--b-text)"><x-slot:after><svg class="ml-6" width="4" height="7" viewbox="0 0 4 7" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.150291 0.898704C-0.0500975 0.692525 -0.0500975 0.359292 0.150291 0.154634C0.35068 -0.0507836 0.674443 -0.0523053 0.874831 0.154634L3.7386 3.12787C3.93899 3.33329 3.93899 3.66576 3.7386 3.8727L0.874832 6.84594C0.675191 7.05135 0.35068 7.05135 0.150292 6.84594C-0.0500972 6.63976 -0.0500972 6.30652 0.150292 6.10187L2.49888 3.49914L0.150291 0.898704Z" fill="currentColor"></path></svg></x-slot:after></x-pb::button>
          </li>
          @endif
          @if ($elements['link'])
          <li>@include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'text-sm font-medium text-(--b-accent) hover:text-(--b-accent)'])</li>
          @endif
        </ul>
      </div>
      <div class="w-full md:w-auto px-4">
        <div class="flex items-center">
          @if ($elements['link_2'])
          @include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'pb-btn inline-block py-4 px-8 mr-4 text-lg leading-6 font-medium tracking-tighter font-heading text-center'])
          @endif
          @if ($elements['link_3'])
          @include('page-builder.partials.button', ['button' => $data['link_3'], 'class' => 'pb-btn inline-block py-4 px-8 text-lg leading-6 font-medium tracking-tighter font-heading text-center'])
          @endif</div>
      </div>
    </div>
  </div>
</div>
