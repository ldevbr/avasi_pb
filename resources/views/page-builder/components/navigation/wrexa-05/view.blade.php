<div class="overflow-x-clip">
  <div>
    <nav class="mr-12 px-8 overflow-hidden">
      <div class="flex w-full items-center">
        @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
        <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-8 w-auto">
        @else
        <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
        @endif
        <ul class="hidden 3xl:flex mr-auto items-center">
          <li class="mr-14">
            <x-pb::button :pb="$pb" :button="$data['button']" class="inline-flex items-center text-sm text-(--b-heading) hover:text-(--b-text)"><x-slot:after><svg width="12" height="7" viewbox="0 0 12 7" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M10 2L6 6L2 2" stroke="currentColor" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="square" stroke-linejoin="round"></path></svg></x-slot:after></x-pb::button>
          </li>
          @if ($elements['secondary_button'])
          <li class="mr-14">@include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'inline-block text-sm text-(--b-heading) hover:text-(--b-text)'])</li>
          @endif
          @if ($elements['link'])
          <li>@include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'inline-block text-sm text-(--b-heading) hover:text-(--b-text)'])</li>
          @endif
        </ul>
        <div class="hidden 3xl:block relative pl-16 mr-32">
          <ul class="flex items-center">
            @if ($elements['link_2'])
            <li class="mr-14">
              <x-pb::button :pb="$pb" :button="$data['link_2']" class="inline-flex items-center text-sm text-(--b-heading) hover:text-(--b-text)"><x-slot:after><svg width="12" height="7" viewbox="0 0 12 7" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M10 2L6 6L2 2" stroke="currentColor" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="square" stroke-linejoin="round"></path></svg></x-slot:after></x-pb::button>
            </li>
            @endif
            @if ($elements['link_3'])
            <li>@include('page-builder.partials.button', ['button' => $data['link_3'], 'class' => 'inline-block text-sm text-(--b-heading) hover:text-(--b-text)'])</li>
            @endif
          </ul>
        </div>
        <span class="hidden 3xl:flex items-center py-3 px-8 bg-(--b-background) shadow-sm rounded-2xl">
          <div class="relative mr-4">
            @if ($elements['image'])
            @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'w-12 h-12 rounded-full', 'placeholderClass' => 'w-12 h-12 rounded-full'])
            @endif
            @if ($elements['note'] && filled($data['note']))
            <div class="absolute bottom-0 left-0 -ml-2 flex items-center justify-center w-6 h-6 bg-(--b-accent) rounded-full text-(--b-button-text) text-xs">{{ $data['note'] }}</div>
            @endif
          </div>
          <div class="pr-5 mr-auto">
            @if ($elements['extra_text'] && filled($data['extra_text']))
            <h4 class="text-xs text-(--b-text)">{{ $data['extra_text'] }}</h4>
            @endif
            @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
            <span>{{ $data['extra_text_2'] }}</span>
            @endif
          </div>
          <svg width="12" height="7" viewbox="0 0 12 7" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M10 2L6 6L2 2" stroke="black" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="square" stroke-linejoin="round"></path>
          </svg>
        </span>
      </div>
    </nav>
  </div>
</div>
