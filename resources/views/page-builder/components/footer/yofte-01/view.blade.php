<div class="overflow-x-clip">
  <div class="flex flex-wrap">
    <div class="w-full md:w-5/12 lg:w-3/12 py-20 px-6 bg-(--b-background)">
      <div class="max-w-xs mx-auto">
        @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
        <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-9">
        @else
        <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
        @endif
        @if ($elements['items'] && filled($data['items']))
        <div class="mb-12 font-semibold font-heading">
          @foreach ($data['items'] as $item)
          <p>{{ $item['text'] }}</p>
          @endforeach
          </div>
        @endif
        <div class="flex mb-16 md:mb-40">
          <span class="inline-flex items-center justify-center w-12 h-12 mr-2 bg-(--b-accent) rounded-full">
          </span>
          <span class="inline-flex items-center justify-center w-12 h-12 mr-2 bg-(--b-accent)/30 rounded-full">
          </span>
          <span class="inline-flex items-center justify-center w-12 h-12 bg-(--b-accent)/30 rounded-full">
          </span>
        </div>
        @if ($elements['logos'] && filled($data['logos']))
        <div class="flex flex-wrap">
          @foreach ($data['logos'] as $item)
          <div class="w-1/3 px-1 mb-2 lg:mb-0">
            @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'w-full', 'placeholderClass' => 'w-full h-8 w-28'])
          </div>
          @endforeach
          </div>
        @endif
      </div>
    </div>
    <div class="w-full md:w-7/12 lg:w-9/12 py-20 px-6 lg:pl-40">
      <ul class="flex flex-wrap -mx-3 -mb-3">
        <li class="w-1/2 md:w-1/2 lg:w-1/3 xl:w-auto px-3 mb-3">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary inline-block w-32 py-2 text-center'])</li>
        @if ($elements['secondary_button'])
        <li class="w-1/2 lg:w-1/3 xl:w-auto px-3 mb-3">@include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary inline-block w-32 py-2 text-center'])</li>
        @endif
        @if ($elements['link'])
        <li class="w-1/2 lg:w-1/3 xl:w-auto px-3 mb-3">@include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'pb-btn-secondary inline-block w-32 py-2 text-center'])</li>
        @endif
        @if ($elements['link_2'])
        <li class="w-1/2 lg:w-1/3 xl:w-auto px-3 mb-3">@include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'pb-btn-secondary inline-block w-32 py-2 text-center'])</li>
        @endif
        @if ($elements['link_3'])
        <li class="w-1/2 lg:w-1/3 xl:w-auto px-3 mb-3">@include('page-builder.partials.button', ['button' => $data['link_3'], 'class' => 'pb-btn-secondary inline-block w-32 py-2 text-center'])</li>
        @endif
        @if ($elements['link_4'])
        <li class="w-1/2 lg:w-1/3 xl:w-auto px-3 mb-3">@include('page-builder.partials.button', ['button' => $data['link_4'], 'class' => 'pb-btn-secondary inline-block w-32 py-2 text-center'])</li>
        @endif
      </ul>
      <div class="flex flex-wrap mt-16 -mx-4 pb-20 border-b">
        @if ($elements['items_2'] && filled($data['items_2']))
        @foreach ($data['items_2'] as $item)
        <div class="w-full md:w-1/2 lg:w-1/3 px-4 mb-10 lg:mb-0">
          <h3 class="mb-8 text-xl font-bold font-heading text-(--b-heading)">{{ $item['text'] }}</h3>
          @if ($elements['menu'])
          <ul>
            @foreach ($pb->menu($data['menu']) as $link)
            <li class="mb-6"><a href="{{ $link['href'] ?? '#' }}" class="hover:underline" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
            @endforeach
            </ul>
          @endif
        </div>
        @endforeach
        @endif
        <div class="w-full md:w-1/2 lg:w-1/3 xl:w-1/4 px-4">
          @if ($elements['note'] && filled($data['note']))
          <h3 class="mb-8 text-xl font-bold font-heading text-(--b-heading)">{{ $data['note'] }}</h3>
          @endif
          @if ($elements['items_3'] && filled($data['items_3']))
          <ul>
            @foreach ($data['items_3'] as $item)
            <li class="mb-6">
              <h4 class="mb-2 text-(--b-heading)">{{ $item['text'] }}</h4>
              @include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'text-(--b-accent) hover:underline'])
            </li>
            @endforeach
            </ul>
          @endif
        </div>
      </div>
      @if ($elements['copyright'] && filled($data['copyright']))
      <div class="relative mt-8 pb-32 lg:pb-0">
        <p class="font-semibold font-heading">{{ $data['copyright'] }}</p>
      </div>
      @endif
    </div>
  </div>
</div>
