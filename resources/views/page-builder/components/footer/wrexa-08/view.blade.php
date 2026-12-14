<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="pb-24">
      <div class="flex flex-wrap -mx-4 -mb-14">
        @if ($elements['items'] && filled($data['items']))
        @foreach ($data['items'] as $item)
        <div class="w-full sm:w-1/2 lg:w-1/4 px-4 mb-14">
          <h4 class="mb-12 text-(--b-heading)">{{ $item['text'] }}</h4>
          @if ($elements['menu'])
          <ul>
            @foreach ($pb->menu($data['menu']) as $link)
            <li class="mb-4"><a href="{{ $link['href'] ?? '#' }}" class="inline-block text-(--b-heading)" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
            @endforeach
            </ul>
          @endif
        </div>
        @endforeach
        @endif
        <div class="w-full sm:w-1/2 lg:w-1/4 px-4 mb-14">
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <h4 class="mb-12 text-(--b-heading)">{{ $data['subtitle'] }}</h4>
          @endif
          <ul class="mb-6">
            <li class="mb-4">
              <div class="inline-block text-(--b-heading) font-light relative">
                @if ($elements['extra_text'] && filled($data['extra_text']))
                <span>{{ $data['extra_text'] }}</span>
                @endif
                @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                <div class="pb-card absolute top-0 left-0 ml-18 -mt-1 min-w-max py-1 px-3 bg-(--b-accent)">{{ $data['extra_text_2'] }}</div>
                @endif
              </div>
            </li>
            <li class="mb-4">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-link inline-block'])</li>
            @if ($elements['secondary_button'])
            <li class="mb-4">@include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-link inline-block'])</li>
            @endif
            @if ($elements['link'])
            <li class="mb-4">@include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'pb-link inline-block'])</li>
            @endif
            @if ($elements['link_2'])
            <li>@include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'pb-link inline-block'])</li>
            @endif
          </ul>
          <div>
            @if ($elements['note'] && filled($data['note']))
            <span class="mr-4 text-(--b-text)">{{ $data['note'] }}</span>
            @endif
            @if ($elements['link_3'])
            <x-pb::button :pb="$pb" :button="$data['link_3']" class="pb-link inline-flex items-center"><x-slot:after><svg width="14" height="11" viewbox="0 0 14 11" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.89471 0L6.81484 0.972812L11.0771 4.8125L0 4.8125L0 6.1875L11.0771 6.1875L6.81484 10.0272L7.89471 11L14 5.5L7.89471 0Z" fill="currentColor"></path></svg></x-slot:after></x-pb::button>
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="py-12 bg-(--b-surface)">
    <div class="pb-container">
      <div class="sm:flex items-center mb-5">
        @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
        <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-10 w-auto max-w-44 object-contain">
        @else
        <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
        @endif
        @if ($elements['copyright'] && filled($data['copyright']))
        <span class="text-sm block">{{ $data['copyright'] }}</span>
        @endif
      </div>
      @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
      <p class="text-sm max-w-3xl text-(--b-text)">{{ $data['extra_text_3'] }}</p>
      @endif
    </div>
  </div>
</div>
