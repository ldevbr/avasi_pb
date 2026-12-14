<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="pb-card pb-container pt-12 md:pt-24 pb-8 mb-12 bg-(--b-background)/10 border-l border-b border-r border-(--b-text)/20">
      <div class="flex flex-wrap -mx-4 -mb-8">
        @if ($elements['items'] && filled($data['items']))
        @foreach ($data['items'] as $item)
        <div class="w-1/2 md:w-1/4 px-4 mb-8">
          <h5 class="text-(--b-heading) mb-6">{{ $item['text'] }}</h5>
          @if ($elements['menu'])
          <ul>
            @foreach ($pb->menu($data['menu']) as $link)
            <li class="mb-6"><a href="{{ $link['href'] ?? '#' }}" class="inline-block text-(--b-text) hover:text-(--b-background)" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
            @endforeach
            </ul>
          @endif
        </div>
        @endforeach
        @endif
        <div class="w-1/2 md:w-1/4 px-4 mb-8">
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <h5 class="text-(--b-heading) mb-6">{{ $data['subtitle'] }}</h5>
          @endif
          <ul>
            <li class="mb-6">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-link inline-block'])</li>
            @if ($elements['secondary_button'])
            <li class="mb-6">@include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-link inline-block'])</li>
            @endif
            <li class="flex items-center mb-6">
              @if ($elements['link'])
              @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'pb-link inline-block mr-2'])
              @endif
              <span class="inline-flex h-6 px-2 items-center text-(--b-button-text) bg-(--b-accent) rounded-full">
                <svg width="8" height="8" viewbox="0 0 8 8" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="4" cy="4" r="3" fill="white"></circle></svg>
                @if ($elements['note'] && filled($data['note']))
                <span class="text-sm ml-1 text-(--b-button-text)">{{ $data['note'] }}</span>
                @endif
              </span>
            </li>
            @if ($elements['link_2'])
            <li>@include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'pb-link inline-block'])</li>
            @endif
          </ul>
        </div>
        </div>
      <div class="mt-24">
        <div class="flex flex-col sm:flex-row items-center justify-between">
          @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
          <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="block h-8 mb-6 sm:mb-0 w-auto max-w-44 object-contain">
          @else
          <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
          @endif
          <div class="flex flex-col sm:flex-row items-center">
            @if ($elements['link_3'])
            @include('page-builder.partials.button', ['button' => $data['link_3'], 'class' => 'pb-link inline-block'])
            @endif
            <span class="block my-4 sm:my-0 mx-6">
              <svg width="8" height="8" viewbox="0 0 8 8" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="4" cy="4" r="3" fill="currentColor"></circle></svg>
            </span>
            @if ($elements['link_4'])
            @include('page-builder.partials.button', ['button' => $data['link_4'], 'class' => 'pb-link inline-block'])
            @endif
          </div>
        </div>
      </div>
    </div>
    @if ($elements['copyright'] && filled($data['copyright']))
    <div class="text-center">
      <p class="text-(--b-heading)">{{ $data['copyright'] }}</p>
    </div>
    @endif
  </div>
</div>
