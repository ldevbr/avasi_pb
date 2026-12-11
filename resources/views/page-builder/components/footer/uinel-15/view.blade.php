<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap -mx-4 mb-16">
      <div class="w-full lg:w-3/6 px-4 mb-20 lg:mb-0">
        <div class="lg:flex mb-14 xl:mb-16">
          @if ($elements['image'])
          <div class="mr-16 mb-6">
            @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
          </div>
          @endif
          <div>
            <div class="max-w-max py-5 px-12 mb-3 bg-(--b-background) rounded-2xl shadow-2xl">
              @if ($elements['subtitle'] && filled($data['subtitle']))
              <h3 class="font-bold text-3xl leading-6 text-(--b-heading)">{{ $data['subtitle'] }}</h3>
              @endif
              @if ($elements['extra_text'] && filled($data['extra_text']))
              <p class="leading-6">{{ $data['extra_text'] }}</p>
              @endif
            </div>
            <div class="max-w-max flex pt-5 pb-4 px-8 ml-6 bg-(--b-background) rounded-2xl shadow-2xl">
              <div class="w-2 h-2 rounded-full bg-(--b-surface)"></div>
              <div class="mx-2 w-2 h-2 rounded-full bg-(--b-surface)"></div>
              <div class="relative -top-1 w-2 h-2 bg-(--b-accent) rounded-full"></div>
            </div>
          </div>
        </div>
        @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
        <h2 class="max-w-md text-6xl xl:text-8xl font-medium font-heading mb-8 leading-tighter text-(--b-heading)">{{ $data['extra_text_2'] }}</h2>
        @endif
        @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
        <p class="text-xl text-(--b-text) mb-14 xl:mb-16">{{ $data['extra_text_3'] }}</p>
        @endif
        @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-block py-5 px-10 text-xl leading-6 font-medium tracking-tighter font-heading'])
      </div>
      <div class="w-full lg:w-3/6 ml-auto px-4">
        @if ($elements['items'] && filled($data['items']))
        <div class="flex flex-wrap -mx-4 mb-16">
          @foreach ($data['items'] as $item)
          <div class="w-full md:w-auto px-4 mb-10 lg:mb-0">
            <h3 class="font-medium text-xl mb-10 text-(--b-heading)">{{ $item['text'] }}</h3>
            @if ($elements['menu'])
            <ul>
              @foreach ($pb->menu($data['menu']) as $link)
              <li class="mb-5"><a href="{{ $link['href'] ?? '#' }}" class="text-(--b-text) hover:text-(--b-text)" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
              @endforeach
              </ul>
            @endif
          </div>
          @endforeach
          </div>
        @endif
        <div class="flex justify-end">
          @if ($elements['secondary_button'])
          @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'mr-16 inline-block font-heading text-(--b-text) hover:text-(--b-text)'])
          @endif
          @if ($elements['link'])
          <x-pb::button :pb="$pb" :button="$data['link']" class="mr-16 inline-flex items-center font-heading text-(--b-text) hover:text-(--b-text)"><x-slot:after><svg width="8" height="5" viewbox="0 0 8 5" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6.97291 0.193232C7.20854 -0.0644107 7.58938 -0.0644107 7.82328 0.193232C8.05804 0.450875 8.05978 0.867141 7.82328 1.12478L4.42529 4.80677C4.19053 5.06441 3.81056 5.06441 3.57406 4.80677L0.176073 1.12478C-0.0586909 0.868102 -0.0586909 0.450875 0.176073 0.193232C0.411706 -0.0644107 0.792544 -0.0644107 1.02644 0.193232L4.00098 3.21284L6.97291 0.193232Z" fill="currentColor"></path></svg></x-slot:after></x-pb::button>
          @endif
          @if ($elements['link_2'])
          @include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'inline-block font-heading text-(--b-text) hover:text-(--b-text)'])
          @endif
        </div>
      </div>
    </div>
    <div class="relative text-center">
      @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
      <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-12">
      @else
      <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
      @endif
      @if ($elements['copyright'] && filled($data['copyright']))
      <p class="md:absolute top-0 right-0 mt-12 font-medium tracking-widest text-sm text-(--b-text)">{{ $data['copyright'] }}</p>
      @endif
    </div>
  </div>
</div>
