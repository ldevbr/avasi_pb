<div class="overflow-x-clip">
  <nav class="relative px-6 sm:px-12">
    <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 z-10">
      @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
      <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-8 w-auto">
      @else
      <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
      @endif
    </div>
    <div class="3xl:hidden pb-4">
    </div>
    <div class="hidden 3xl:block">
      @if ($elements['menu'])
      <div class="pb-2">@foreach ($pb->menu($data['menu']) as $link)
@continue (! $link['show_desktop'])
<a href="{{ $link['href'] ?? '#' }}" class="inline-block mr-6 text-xs text-(--b-text) hover:text-(--b-text)" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a>
@endforeach</div>
      @endif
      <div>
        <div class="flex relative">
          <div class="w-5/12 mr-auto">
            <div class="pt-5 pr-24 border-t border-(--b-background)/20">
              <ul class="flex items-center justify-end">
                <li class="mr-6">
                  <x-pb::button :pb="$pb" :button="$data['button']" class="inline-flex items-center pb-5 pr-8 text-sm text-(--b-background) hover:text-(--b-background)"><x-slot:after><svg width="12" height="7" viewbox="0 0 12 7" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M10 2L6 6L2 2" stroke="white" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="square" stroke-linejoin="round"></path></svg></x-slot:after></x-pb::button>
                  <div class="border-b-4 border-(--b-background)/20"></div>
                </li>
                @if ($elements['secondary_button'])
                <li class="pb-6 mr-20">@include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'inline-block text-sm text-(--b-background) hover:text-(--b-background)'])</li>
                @endif
                @if ($elements['link'])
                <li class="pb-6">@include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'inline-block text-sm text-(--b-background) hover:text-(--b-background)'])</li>
                @endif
              </ul>
            </div>
          </div>
          <div class="w-auto 3xl:w-3/12 mr-4 3xl:mr-12">
            <div class="pt-5 2xl:pl-10 3xl:pl-24 border-t border-(--b-background)/20">
              <div></div>
              <ul class="flex items-center">
                @if ($elements['link_2'])
                <li class="pb-6 mr-12">
                  <x-pb::button :pb="$pb" :button="$data['link_2']" class="inline-flex items-center text-sm text-(--b-background) hover:text-(--b-background)"><x-slot:after><svg width="12" height="7" viewbox="0 0 12 7" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M10 2L6 6L2 2" stroke="white" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="square" stroke-linejoin="round"></path></svg></x-slot:after></x-pb::button>
                </li>
                @endif
                @if ($elements['link_3'])
                <li class="pb-6">@include('page-builder.partials.button', ['button' => $data['link_3'], 'class' => 'inline-block text-sm text-(--b-background) hover:text-(--b-background)'])</li>
                @endif
              </ul>
            </div>
          </div>
          <div class="w-auto shrink-0">
            <div class="flex -mt-4 items-center">
              @if ($elements['link_4'])
              @include('page-builder.partials.button', ['button' => $data['link_4'], 'class' => 'pb-btn-secondary inline-block w-full sm:w-auto px-7 py-4 mr-12 text-center font-medium border'])
              @endif
              <span class="flex items-center justify-center w-14 h-14 rounded-full bg-(--b-background) hover:bg-(--b-surface)">
                <svg width="20" height="9" viewbox="0 0 20 9" fill="none" xmlns="http://www.w3.org/2000/svg"><line x1="0.75" y1="1.25" x2="19.25" y2="1.25" stroke="black" stroke-width="1.5" stroke-linecap="round"></line><line x1="0.75" y1="8.25" x2="13.25" y2="8.25" stroke="black" stroke-width="1.5" stroke-linecap="round"></line></svg>
              </span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </nav>
</div>
