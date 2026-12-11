<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap -mx-4 pb-24 mb-16 border-b border-(--b-text)/20">
      <div class="w-full lg:w-2/5 px-4 mb-16 lg:mb-0">
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <span class="text-lg text-(--b-accent) font-bold">{{ $data['subtitle'] }}</span>
        @endif
        @if ($elements['extra_text'] && filled($data['extra_text']))
        <h2 class="max-w-sm mt-8 mb-12 text-5xl text-(--b-heading) font-bold font-heading">{{ $data['extra_text'] }}</h2>
        @endif
        @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
        <p class="mb-16 text-(--b-text)">{{ $data['extra_text_2'] }}</p>
        @endif
        <div>@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-block mb-4 sm:mb-0 sm:mr-4 py-4 px-12 font-bold'])
          @if ($elements['secondary_button'])
          @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary inline-block px-12 py-4 font-bold border'])
          @endif
        </div>
      </div>
      <div class="w-full lg:w-3/5 px-4">
        <div class="flex flex-wrap -mx-4">
          @if ($elements['menu'])
          <div class="w-full md:w-1/2 lg:w-1/3 px-4 mb-16 lg:mb-0">
            <ul class="text-lg">
              @foreach ($pb->menu($data['menu']) as $link)
              <li class="mb-6"><a href="{{ $link['href'] ?? '#' }}" class="text-(--b-heading) hover:text-(--b-heading)" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
              @endforeach
              </ul>
          </div>
          @endif
          @if ($elements['menu_2'])
          <div class="w-full md:w-1/2 lg:w-1/3 px-4 mb-16 lg:mb-0">
            <ul class="text-lg">
              @foreach ($pb->menu($data['menu_2']) as $link)
              <li class="mb-6"><a href="{{ $link['href'] ?? '#' }}" class="text-(--b-heading) hover:text-(--b-heading)" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
              @endforeach
              </ul>
          </div>
          @endif
          @if ($elements['menu_3'])
          <div class="w-full lg:w-1/3 px-4">
            <ul class="text-lg">
              @foreach ($pb->menu($data['menu_3']) as $link)
              <li class="mb-6"><a href="{{ $link['href'] ?? '#' }}" class="text-(--b-heading) hover:text-(--b-heading)" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
              @endforeach
              </ul>
          </div>
          @endif
        </div>
      </div>
    </div>
    <div class="md:flex justify-between">
      @if ($elements['copyright'] && filled($data['copyright']))
      <p class="text-lg text-(--b-heading) mb-8 md:mb-0">{{ $data['copyright'] }}</p>
      @endif
      @if ($elements['logos'] && filled($data['logos']))
      <div class="flex items-center">
        @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
        <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-12">
        @else
        <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
        @endif
        @foreach ($data['logos'] as $item)
        <span class="inline-block mr-2">
          @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'h-12', 'placeholderClass' => 'h-12 h-8 w-28'])
        </span>
        @endforeach
        </div>
      @endif
    </div>
  </div>
</div>
