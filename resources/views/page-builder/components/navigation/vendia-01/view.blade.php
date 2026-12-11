<div class="overflow-x-clip">
  <nav class="relative px-6 lg:px-16">
    <div class="flex items-center">
      @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
      <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-6">
      @else
      <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
      @endif
      <div class="lg:hidden ml-auto">
        @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'flex items-center p-3 text-(--b-background) hover:text-(--b-accent)'])
      </div>
      <ul class="hidden lg:flex ml-16 lg:w-auto lg:space-x-12">
        <li class="relative group">
          @if ($elements['secondary_button'])
          <x-pb::button :pb="$pb" :button="$data['secondary_button']" class="pb-btn inline-flex items-center font-bold text-transparent bg-clip-text"><x-slot:after><span class="block transform rotate-180"><svg width="12" height="7" viewbox="0 0 12 7" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M10.6667 6L6.00001 1.33333L1.33334 6" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg></span></x-slot:after></x-pb::button>
          @endif
          <div class="hidden absolute top-full left-0 px-2 pt-10 bg-(--b-heading) min-w-max z-50 text-(--b-background)">
            @if ($elements['menu'])
            <div class="px-3 pb-2 border-b border-(--b-background)/20">
              @foreach ($pb->menu($data['menu']) as $link)
              @continue (! $link['show_desktop'])
              <a href="{{ $link['href'] ?? '#' }}" class="group relative flex p-5 hover:bg-(--b-heading) transition duration-200" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a>
              @endforeach
              </div>
            @endif
            <div class="px-8 py-5">
              @if ($elements['note'] && filled($data['note']))
              <span class="block mb-2 text-sm font-medium text-(--b-background)">{{ $data['note'] }}</span>
              @endif
              @if ($elements['link'])
              @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'pb-btn block mb-2 font-bold text-transparent bg-clip-text'])
              @endif
              @if ($elements['link_2'])
              @include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'pb-btn block font-bold text-transparent bg-clip-text'])
              @endif
            </div>
          </div>
        </li>
        @if ($elements['link_3'])
        <li>@include('page-builder.partials.button', ['button' => $data['link_3'], 'class' => 'inline-block text-(--b-background) hover:text-(--b-accent) font-medium'])</li>
        @endif
        @if ($elements['link_4'])
        <li>@include('page-builder.partials.button', ['button' => $data['link_4'], 'class' => 'inline-block text-(--b-background) hover:text-(--b-accent) font-medium'])</li>
        @endif
        @if ($elements['link_5'])
        <li>@include('page-builder.partials.button', ['button' => $data['link_5'], 'class' => 'inline-block text-(--b-background) hover:text-(--b-accent) font-medium'])</li>
        @endif
      </ul>
      <div class="hidden lg:inline-flex items-center ml-auto">
        <span class="inline-block mr-8 text-(--b-background) hover:text-(--b-accent)">
          <svg width="18" height="18" viewbox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M16.5 16.5L11.5 11.5M13.1667 7.33333C13.1667 10.555 10.555 13.1667 7.33333 13.1667C4.11167 13.1667 1.5 10.555 1.5 7.33333C1.5 4.11167 4.11167 1.5 7.33333 1.5C10.555 1.5 13.1667 4.11167 13.1667 7.33333Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
          </svg>
        </span>
        @if ($elements['link_6'])
        <x-pb::button :pb="$pb" :button="$data['link_6']" class="mr-8 group inline-flex items-center"><x-slot:before><span class="text-(--b-background) group-hover:text-(--b-accent)"><svg width="16" height="18" viewbox="0 0 16 18" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M11.3334 8.16667V4.83333C11.3334 2.99238 9.84099 1.5 8.00004 1.5C6.15909 1.5 4.66671 2.99238 4.66671 4.83333V8.16667M2.16671 6.5H13.8334L14.6667 16.5H1.33337L2.16671 6.5Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg></span></x-slot:before></x-pb::button>
        @endif
        @if ($elements['link_7'])
        <x-pb::button :pb="$pb" :button="$data['link_7']" class="inline-flex items-center font-medium text-(--b-background) hover:text-(--b-accent)"><x-slot:before><svg width="14" height="15" viewbox="0 0 14 15" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7 6C8.65685 6 10 4.65685 10 3C10 1.34315 8.65685 0 7 0C5.34315 0 4 1.34315 4 3C4 4.65685 5.34315 6 7 6Z" fill="currentColor"></path><path d="M0 15C0 11.134 3.13401 8 7 8C10.866 8 14 11.134 14 15H0Z" fill="currentColor"></path></svg></x-slot:before><x-slot:after><svg width="12" height="7" viewbox="0 0 12 7" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M10.6667 1L6.00004 5.66667L1.33337 1" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg></x-slot:after></x-pb::button>
        @endif
      </div>
    </div>
  </nav>
</div>
