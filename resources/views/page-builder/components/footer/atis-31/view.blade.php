<div class="overflow-x-clip">
  <div class="skew skew-top mr-for-radius">
    <svg class="h-8 md:h-12 lg:h-20 w-full text-(--b-background)" viewbox="0 0 10 10" preserveaspectratio="none">
      <polygon fill="currentColor" points="0 0 10 10 0 10"></polygon>
    </svg>
  </div>
  <div class="skew skew-top ml-for-radius">
    <svg class="h-8 md:h-12 lg:h-20 w-full text-(--b-background)" viewbox="0 0 10 10" preserveaspectratio="none">
      <polygon fill="currentColor" points="0 10 10 0 10 10"></polygon>
    </svg>
  </div>
  <div class="py-20 bg-(--b-surface) radius-for-skewed">
    <div class="container mx-auto px-4">
      <div class="pb-12 flex flex-wrap items-center justify-between border-b border-(--b-text)/20">
        <div class="w-full lg:w-1/5 mb-12 lg:mb-4">
          @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
          <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-12">
          @else
          <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
          @endif
        </div>
        <div class="w-full lg:w-auto">
          <ul class="flex flex-wrap lg:space-x-5 items-center">
            <li class="w-full md:w-auto mb-2 md:mb-0">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'lg:text-sm text-(--b-text) hover:text-(--b-text)'])</li>
            <li class="hidden md:block">
              <svg class="mx-4 w-4 h-4 text-(--b-text)" xmlns="http://www.w3.org/2000/svg" fill="none" viewbox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"></path>
              </svg>
            </li>
            @if ($elements['secondary_button'])
            <li class="w-full md:w-auto mb-2 md:mb-0">@include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'lg:text-sm text-(--b-text) hover:text-(--b-text)'])</li>
            @endif
            <li class="hidden md:block">
              <svg class="mx-4 w-4 h-4 text-(--b-text)" xmlns="http://www.w3.org/2000/svg" fill="none" viewbox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"></path>
              </svg>
            </li>
            @if ($elements['link'])
            <li class="w-full md:w-auto mb-2 md:mb-0">@include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'lg:text-sm text-(--b-text) hover:text-(--b-text)'])</li>
            @endif
            <li class="hidden md:block">
              <svg class="mx-4 w-4 h-4 text-(--b-text)" xmlns="http://www.w3.org/2000/svg" fill="none" viewbox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"></path>
              </svg>
            </li>
            @if ($elements['link_2'])
            <li class="w-full md:w-auto mb-2 md:mb-0">@include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'lg:text-sm text-(--b-text) hover:text-(--b-text)'])</li>
            @endif
            <li class="hidden md:block">
              <svg class="mx-4 w-4 h-4 text-(--b-text)" xmlns="http://www.w3.org/2000/svg" fill="none" viewbox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"></path>
              </svg>
            </li>
            @if ($elements['link_3'])
            <li>@include('page-builder.partials.button', ['button' => $data['link_3'], 'class' => 'lg:text-sm text-(--b-text) hover:text-(--b-text)'])</li>
            @endif
          </ul>
        </div>
      </div>
      <div class="mt-8 flex flex-wrap justify-between items-center">
        @if ($elements['copyright'] && filled($data['copyright']))
        <p class="order-last text-sm text-(--b-text)">{{ $data['copyright'] }}</p>
        @endif
        @if ($elements['avatars'] && filled($data['avatars']))
        <div class="mb-4 lg:mb-0 order-first lg:order-last">
          @foreach ($data['avatars'] as $item)
          <span class="inline-block mr-2 p-2 bg-(--b-surface) hover:bg-(--b-surface) rounded-sm">
            @include('page-builder.partials.image', ['image' => $item['avatar'], 'class' => '', 'placeholderClass' => 'size-10 rounded-full'])
          </span>
          @endforeach
          </div>
        @endif
      </div>
    </div>
  </div>
  <div class="skew skew-bottom mr-for-radius">
    <svg class="h-8 md:h-12 lg:h-20 w-full text-(--b-background)" viewbox="0 0 10 10" preserveaspectratio="none">
      <polygon fill="currentColor" points="0 0 10 0 0 10"></polygon>
    </svg>
  </div>
  <div class="skew skew-bottom ml-for-radius">
    <svg class="h-8 md:h-12 lg:h-20 w-full text-(--b-background)" viewbox="0 0 10 10" preserveaspectratio="none">
      <polygon fill="currentColor" points="0 0 10 0 10 10"></polygon>
    </svg>
  </div>
</div>
