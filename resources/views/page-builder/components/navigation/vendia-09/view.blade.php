<div class="overflow-x-clip">
  <div class="relative px-6 lg:px-16">
    <nav class="relative py-8 bg-(--b-heading) z-10 text-(--b-background)">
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
          @if ($elements['secondary_button'])
          <li>
            @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn relative inline-block font-bold text-transparent bg-clip-text'])
          </li>
          @endif
          @if ($elements['link'])
          <li>
            @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'relative group inline-block text-(--b-background) hover:text-(--b-accent) font-medium'])
          </li>
          @endif
          @if ($elements['link_2'])
          <li>
            @include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'relative group inline-block text-(--b-background) hover:text-(--b-accent) font-medium'])
          </li>
          @endif
          @if ($elements['link_3'])
          <li>
            @include('page-builder.partials.button', ['button' => $data['link_3'], 'class' => 'relative group inline-block text-(--b-background) hover:text-(--b-accent) font-medium'])
          </li>
          @endif
        </ul>
        <div class="hidden lg:inline-flex items-center ml-auto">
          <span class="inline-block mr-6 text-(--b-background) hover:text-(--b-accent)">
            <svg width="19" height="19" viewbox="0 0 19 19" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M17.375 17.375L12.125 12.125M13.875 7.75C13.875 11.1327 11.1327 13.875 7.75 13.875C4.36726 13.875 1.625 11.1327 1.625 7.75C1.625 4.36726 4.36726 1.625 7.75 1.625C11.1327 1.625 13.875 4.36726 13.875 7.75Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
          </span>
          @if ($elements['note'] && filled($data['note']))
          <span class="relative group inline-flex items-center w-full h-12 px-10 py-3 text-center font-bold text-(--b-background)/50 transition duration-200 overflow-hidden">
            <div class="relative flex items-center justify-center">{{ $data['note'] }}</div>
          </span>
          @endif
        </div>
      </div>
    </nav>
    <div class="hidden absolute top-0 left-0 right-0 mt-20 pt-10 pb-10 px-6 lg:px-16 bg-(--b-heading) z-50 text-(--b-background)">
      <div class="pt-10 border-t border-(--b-background)/20">
        <div class="flex flex-wrap -mx-4 justify-between">
          <div class="w-2/5 px-4">
            <div class="flex flex-wrap -mx-4">
              @if ($elements['items'] && filled($data['items']))
              @foreach ($data['items'] as $item)
              <div class="w-1/3 px-4">
                <div>
                  <span class="block font-medium text-(--b-background) mb-8">{{ $item['text'] }}</span>
                  <ul>
                    <li class="mb-4">@include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn inline-block font-bold text-transparent bg-clip-text'])</li>
                    <li class="mb-4">@include('page-builder.partials.button', ['button' => $item['button_2'], 'class' => 'inline-block font-bold text-(--b-background)'])</li>
                    <li>@include('page-builder.partials.button', ['button' => $item['button_3'], 'class' => 'inline-block font-bold text-(--b-background)'])</li>
                  </ul>
                </div>
              </div>
              @endforeach
              @endif
              <div class="w-1/3 px-4">
                <div>
                  @if ($elements['extra_text'] && filled($data['extra_text']))
                  <span class="block font-medium text-(--b-background) mb-8">{{ $data['extra_text'] }}</span>
                  @endif
                  @if ($elements['menu'])
                  <ul>
                    @foreach ($pb->menu($data['menu']) as $link)
                    @continue (! $link['show_desktop'])
                    <li class="mb-4"><a href="{{ $link['href'] ?? '#' }}" class="inline-block font-bold text-(--b-background) hover:text-(--b-accent)" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
                    @endforeach
                    </ul>
                  @endif
                </div>
              </div>
              </div>
          </div>
          @if ($elements['items_2'] && filled($data['items_2']))
          <div class="w-3/5 xl:w-auto px-4">
            <div class="flex flex-wrap -mx-4">
              @foreach ($data['items_2'] as $item)
              <div class="w-1/2 px-4">
                <div class="block max-w-xs">
                  @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'img-fluid block w-full mb-6', 'placeholderClass' => 'img-fluid block w-full mb-6 aspect-[4/3]'])
                  <p class="text-(--b-background) mb-3">{{ $item['text'] }}</p>
                  <x-pb::button :pb="$pb" :button="$item['button']" class="pb-btn inline-flex items-center font-bold text-transparent bg-clip-text"><x-slot:after><span class="text-(--b-accent)"><svg width="14" height="12" viewbox="0 0 14 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M8.33333 1.33333L13 6M13 6L8.33333 10.6667M13 6L1 5.99999" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg></span></x-slot:after></x-pb::button>
                </div>
              </div>
              @endforeach
              </div>
          </div>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
