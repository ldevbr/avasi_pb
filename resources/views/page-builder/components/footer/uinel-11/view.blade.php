<div class="overflow-x-clip">
  <div class="mb-16 py-5 border-b border-(--b-text)/10">
    <div class="container px-4 mx-auto">
      <div class="flex flex-wrap items-center justify-between -mx-4">
        <div class="w-full md:w-auto px-4 pt-6 md:pt-0 mb-4 md:mb-0">
          @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'mr-6 lg:mr-16 text-(--b-background) hover:text-(--b-background) font-heading'])
          @if ($elements['secondary_button'])
          <x-pb::button :pb="$pb" :button="$data['secondary_button']" class="mr-6 lg:mr-16 inline-flex items-center font-heading text-(--b-background) hover:text-(--b-background)"><x-slot:after><svg width="8" height="5" viewbox="0 0 8 5" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6.97291 0.193232C7.20854 -0.0644107 7.58938 -0.0644107 7.82328 0.193232C8.05804 0.450875 8.05978 0.867141 7.82328 1.12478L4.42529 4.80677C4.19053 5.06441 3.81056 5.06441 3.57406 4.80677L0.176073 1.12478C-0.0586909 0.868102 -0.0586909 0.450875 0.176073 0.193232C0.411706 -0.0644107 0.792544 -0.0644107 1.02644 0.193232L4.00098 3.21284L6.97291 0.193232Z" fill="currentColor"></path></svg></x-slot:after></x-pb::button>
          @endif
          @if ($elements['link'])
          @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'font-heading text-(--b-background) hover:text-(--b-background)'])
          @endif
        </div>
        <div class="w-full md:w-auto px-4">
          @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
          <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-10">
          @else
          <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
          @endif
        </div>
      </div>
    </div>
  </div>
  <div class="container px-4 mx-auto">
    @if ($elements['items'] && filled($data['items']))
    <div class="flex flex-wrap -mx-4 mb-20 lg:mb-40">
      @foreach ($data['items'] as $item)
      <div class="w-full sm:w-1/2 md:w-1/3 lg:w-1/5 px-4 mb-10 lg:mb-0">
        <h3 class="font-medium text-xl text-(--b-background) mb-10">{{ $item['text'] }}</h3>
        @if ($elements['menu'])
        <ul>
          @foreach ($pb->menu($data['menu']) as $link)
          <li class="mb-5"><a href="{{ $link['href'] ?? '#' }}" class="text-(--b-background) hover:text-(--b-text)" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
          @endforeach
          </ul>
        @endif
      </div>
      @endforeach
      </div>
    @endif
    <div class="flex flex-wrap items-center justify-between -mx-4">
      @if ($elements['copyright'] && filled($data['copyright']))
      <div class="w-full lg:w-auto px-4 mb-8 lg:mb-0">
        <p class="font-medium text-sm text-(--b-background) tracking-widest">{{ $data['copyright'] }}</p>
      </div>
      @endif
      @if ($elements['avatars'] && filled($data['avatars']))
      <div class="w-full lg:w-auto px-4">
        @foreach ($data['avatars'] as $item)
        <span class="inline-block mr-5">
          @include('page-builder.partials.image', ['image' => $item['avatar'], 'class' => '', 'placeholderClass' => 'size-10 rounded-full'])
        </span>
        @endforeach
        </div>
      @endif
    </div>
  </div>
</div>
