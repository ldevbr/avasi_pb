<div class="overflow-x-clip">
  <nav class="relative px-6 sm:px-12">
    <div class="hidden 3xl:block absolute bottom-0 left-1/2 transform -translate-x-1/2">
      <ul class="flex items-end">
        <li class="mr-5">
          <x-pb::button :pb="$pb" :button="$data['button']" class="inline-flex items-center pr-8 pb-5 text-sm text-(--b-background) hover:text-(--b-background)"><x-slot:after><svg width="12" height="7" viewbox="0 0 12 7" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M10 2L6 6L2 2" stroke="white" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="square" stroke-linejoin="round"></path></svg></x-slot:after></x-pb::button>
          <div class="border-b-4 border-(--b-background)/20"></div>
        </li>
        @if ($elements['secondary_button'])
        <li class="pb-6 mr-20">@include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'inline-block text-sm text-(--b-background) hover:text-(--b-background)'])</li>
        @endif
        @if ($elements['link'])
        <li class="pb-6 mr-20">@include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'inline-block text-sm text-(--b-background) hover:text-(--b-background)'])</li>
        @endif
        @if ($elements['link_2'])
        <li class="pb-6 mr-20">@include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'inline-block text-sm text-(--b-background) hover:text-(--b-background)'])</li>
        @endif
        @if ($elements['link_3'])
        <li class="pb-6">@include('page-builder.partials.button', ['button' => $data['link_3'], 'class' => 'inline-block text-sm text-(--b-background) hover:text-(--b-background)'])</li>
        @endif
      </ul>
    </div>
    <div class="flex items-center 3xl:hidden">
      @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
      <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-8 w-auto">
      @else
      <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
      @endif
    </div>
    <div class="hidden 3xl:flex w-full justify-between items-end">
      @if ($elements['image'])
      <div class="w-auto">
        <span class="inline-block self-center">
          @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
        </span>
      </div>
      @endif
      @if ($elements['link_4'])
      <div class="w-auto">
        <div>@include('page-builder.partials.button', ['button' => $data['link_4'], 'class' => 'pb-btn-secondary inline-block w-full sm:w-auto px-7 py-4 text-center font-medium border'])</div>
      </div>
      @endif
    </div>
  </nav>
</div>
